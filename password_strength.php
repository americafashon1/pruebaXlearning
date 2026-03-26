<?php
/**
 * Validar fortaleza de contraseña
 * Requisitos:
 * - Mínimo 8 caracteres
 * - Al menos una mayúscula
 * - Al menos una minúscula
 * - Al menos un número
 * - Al menos un carácter especial
 */
function validarFortalezaContrasena($password) {
    $errores = [];
    
    if (strlen($password) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errores[] = "La contraseña debe contener al menos una letra mayúscula";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errores[] = "La contraseña debe contener al menos una letra minúscula";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errores[] = "La contraseña debe contener al menos un número";
    }
    
    if (!preg_match('/[@$!%*?&#]/', $password)) {
        $errores[] = "La contraseña debe contener al menos un carácter especial (@$!%*?&#)";
    }
    
    return [
        'valida' => empty($errores),
        'errores' => $errores,
        'fortaleza' => calcularFortaleza($password)
    ];
}

function calcularFortaleza($password) {
    $fortaleza = 0;
    
    if (strlen($password) >= 8) $fortaleza += 20;
    if (strlen($password) >= 12) $fortaleza += 10;
    if (preg_match('/[A-Z]/', $password)) $fortaleza += 20;
    if (preg_match('/[a-z]/', $password)) $fortaleza += 20;
    if (preg_match('/[0-9]/', $password)) $fortaleza += 15;
    if (preg_match('/[@$!%*?&#]/', $password)) $fortaleza += 15;
    
    if ($fortaleza < 40) return 'débil';
    if ($fortaleza < 70) return 'media';
    return 'fuerte';
}

function generarContrasenaSegura($longitud = 12) {
    $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@$!%*?&#';
    $contrasena = '';
    $max = strlen($caracteres) - 1;
    
    for ($i = 0; $i < $longitud; $i++) {
        $contrasena .= $caracteres[random_int(0, $max)];
    }
    
    return $contrasena;
}
?>