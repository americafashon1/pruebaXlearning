<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/password_strength.php';

/**
 * Registrar nuevo usuario
 */
function registrarUsuario($datos) {
    global $pdo;
    
    // Validar fortaleza de contraseña
    $validacion = validarFortalezaContrasena($datos['password']);
    if (!$validacion['valida']) {
        return ['success' => false, 'errors' => $validacion['errores']];
    }
    
    // Verificar si el email ya existe
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$datos['email']]);
    if ($stmt->fetch()) {
        return ['success' => false, 'errors' => ['El correo electrónico ya está registrado']];
    }
    
    // Generar token de verificación
    $token = bin2hex(random_bytes(32));
    $token_expiracion = date('Y-m-d H:i:s', strtotime('+24 hours'));
    
    // Hash de contraseña
    $password_hash = password_hash($datos['password'], PASSWORD_DEFAULT);
    
    try {
        $sql = "INSERT INTO usuarios (
            email, password, nombre, apellido_paterno, apellido_materno,
            fecha_nacimiento, sexo, rango_edad, ultimo_estudio, lugar_nacimiento,
            telefono, como_se_entero, fue_estudiante_anterior, token_verificacion,
            token_expiracion, rol
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'estudiante')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $datos['email'],
            $password_hash,
            $datos['nombre'],
            $datos['apellido_paterno'],
            $datos['apellido_materno'],
            $datos['fecha_nacimiento'],
            $datos['sexo'],
            $datos['rango_edad'],
            $datos['ultimo_estudio'],
            $datos['lugar_nacimiento'],
            $datos['telefono'],
            $datos['como_se_entero'],
            $datos['fue_estudiante_anterior'],
            $token,
            $token_expiracion
        ]);
        
        $usuario_id = $pdo->lastInsertId();
        
        // Enviar email de verificación
        require_once __DIR__ . '/email_functions.php';
        enviarEmailVerificacion($datos['email'], $datos['nombre'], $token);
        
        return [
            'success' => true,
            'message' => 'Registro exitoso. Por favor verifica tu correo electrónico.',
            'usuario_id' => $usuario_id
        ];
        
    } catch (PDOException $e) {
        error_log("Error en registro: " . $e->getMessage());
        return ['success' => false, 'errors' => ['Error al registrar. Intente más tarde.']];
    }
}

/**
 * Iniciar sesión
 */
function iniciarSesion($email, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    
    if (!$usuario) {
        registrarAcceso(null, $ip, $user_agent, 0);
        return ['success' => false, 'errors' => ['Credenciales incorrectas']];
    }
    
    // Verificar contraseña
    if (!password_verify($password, $usuario['password'])) {
        registrarAcceso($usuario['id'], $ip, $user_agent, 0);
        return ['success' => false, 'errors' => ['Credenciales incorrectas']];
    }
    
    // Verificar si el email está verificado
    if ($usuario['email_verificado'] == 0) {
        return ['success' => false, 'errors' => ['Por favor verifica tu correo electrónico antes de iniciar sesión']];
    }
    
    // Verificar estado de la cuenta
    if ($usuario['estado'] !== 'activo') {
        return ['success' => false, 'errors' => ['Tu cuenta está inactiva o suspendida']];
    }
    
    // Actualizar último acceso
    $stmt = $pdo->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
    $stmt->execute([$usuario['id']]);
    
    // Registrar acceso exitoso
    registrarAcceso($usuario['id'], $ip, $user_agent, 1);
    
    // Guardar datos en sesión
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_email'] = $usuario['email'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];
    $_SESSION['usuario_rol'] = $usuario['rol'];
    $_SESSION['login_time'] = time();
    
    return [
        'success' => true,
        'message' => 'Bienvenido ' . $usuario['nombre'],
        'rol' => $usuario['rol']
    ];
}

/**
 * Registrar acceso en logs
 */
function registrarAcceso($usuario_id, $ip, $user_agent, $exito) {
    global $pdo;
    
    $stmt = $pdo->prepare("INSERT INTO accesos (usuario_id, ip_address, user_agent, exito) VALUES (?, ?, ?, ?)");
    $stmt->execute([$usuario_id, $ip, $user_agent, $exito]);
}

/**
 * Verificar si el usuario está logueado
 */
function estaLogueado() {
    return isset($_SESSION['usuario_id']) && isset($_SESSION['login_time']);
}

/**
 * Verificar si el usuario es admin
 */
function esAdmin() {
    return estaLogueado() && $_SESSION['usuario_rol'] === 'admin';
}

/**
 * Cerrar sesión
 */
function cerrarSesion() {
    session_destroy();
    session_start();
}

/**
 * Generar token de recuperación
 */
function generarTokenRecuperacion($email) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        return ['success' => false, 'errors' => ['No existe una cuenta con ese correo']];
    }
    
    $token = bin2hex(random_bytes(32));
    $token_expiracion = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    $stmt = $pdo->prepare("UPDATE usuarios SET token_recuperacion = ?, token_expiracion = ? WHERE id = ?");
    $stmt->execute([$token, $token_expiracion, $usuario['id']]);
    
    // Enviar email
    require_once __DIR__ . '/email_functions.php';
    enviarEmailRecuperacion($email, $token);
    
    return ['success' => true, 'message' => 'Se ha enviado un enlace de recuperación a tu correo'];
}

/**
 * Resetear contraseña
 */
function resetearContrasena($token, $nueva_contrasena) {
    global $pdo;
    
    // Validar fortaleza
    $validacion = validarFortalezaContrasena($nueva_contrasena);
    if (!$validacion['valida']) {
        return ['success' => false, 'errors' => $validacion['errores']];
    }
    
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE token_recuperacion = ? AND token_expiracion > NOW()");
    $stmt->execute([$token]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        return ['success' => false, 'errors' => ['Token inválido o expirado']];
    }
    
    $password_hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("UPDATE usuarios SET password = ?, token_recuperacion = NULL, token_expiracion = NULL WHERE id = ?");
    $stmt->execute([$password_hash, $usuario['id']]);
    
    return ['success' => true, 'message' => 'Contraseña actualizada correctamente'];
}

/**
 * Verificar email
 */
function verificarEmail($token) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE token_verificacion = ? AND token_expiracion > NOW()");
    $stmt->execute([$token]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        return ['success' => false, 'errors' => ['Token inválido o expirado']];
    }
    
    $stmt = $pdo->prepare("UPDATE usuarios SET email_verificado = 1, token_verificacion = NULL WHERE id = ?");
    $stmt->execute([$usuario['id']]);
    
    return ['success' => true, 'message' => 'Correo verificado correctamente. Ya puedes iniciar sesión'];
}
?>