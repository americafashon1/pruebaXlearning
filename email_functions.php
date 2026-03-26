<?php
/**
 * Enviar email de verificación
 */
function enviarEmailVerificacion($email, $nombre, $token) {
    $verification_link = "https://" . $_SERVER['HTTP_HOST'] . "/verificar_email.php?token=" . $token;
    
    $asunto = "Verifica tu correo - X-Learning Online";
    
    $mensaje = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: 'Montserrat', Arial, sans-serif; line-height: 1.6; color: #0d1b2a; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #59d2ec, #d4f2f9); padding: 30px; text-align: center; border-radius: 12px 12px 0 0; }
            .content { background: #ffffff; padding: 30px; border: 1px solid #d4f2f9; }
            .button { display: inline-block; padding: 15px 40px; background: linear-gradient(135deg, #59d2ec, #1a3a5f); color: white; text-decoration: none; border-radius: 30px; margin: 20px 0; font-weight: 600; }
            .footer { background: #0d1b2a; color: #8fe1f2; padding: 20px; text-align: center; border-radius: 0 0 12px 12px; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1 style='margin: 0; color: #1a3a5f;'>¡Bienvenido a X-Learning Online!</h1>
            </div>
            <div class='content'>
                <p>Hola {$nombre},</p>
                <p>Gracias por registrarte en X-Learning Online. Para completar tu registro, por favor verifica tu correo electrónico haciendo clic en el siguiente botón:</p>
                <p style='text-align: center;'>
                    <a href='{$verification_link}' class='button'>Verificar Correo Electrónico</a>
                </p>
                <p>O copia y pega este enlace en tu navegador:</p>
                <p style='word-break: break-all; color: #59d2ec;'>{$verification_link}</p>
                <p>Este enlace expirará en 24 horas.</p>
                <p>Si no solicitaste este registro, puedes ignorar este correo.</p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " X-Learning Online. Todos los derechos reservados.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: X-Learning Online <noreply@xlearning.com>" . "\r\n";
    
    // En producción, usa PHPMailer o similar
    return mail($email, $asunto, $mensaje, $headers);
}

/**
 * Enviar email de recuperación
 */
function enviarEmailRecuperacion($email, $token) {
    $reset_link = "https://" . $_SERVER['HTTP_HOST'] . "/reset_password.php?token=" . $token;
    
    $asunto = "Recuperación de contraseña - X-Learning Online";
    
    $mensaje = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: 'Montserrat', Arial, sans-serif; line-height: 1.6; color: #0d1b2a; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #59d2ec, #d4f2f9); padding: 30px; text-align: center; border-radius: 12px 12px 0 0; }
            .content { background: #ffffff; padding: 30px; border: 1px solid #d4f2f9; }
            .button { display: inline-block; padding: 15px 40px; background: linear-gradient(135deg, #59d2ec, #1a3a5f); color: white; text-decoration: none; border-radius: 30px; margin: 20px 0; font-weight: 600; }
            .warning { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; }
            .footer { background: #0d1b2a; color: #8fe1f2; padding: 20px; text-align: center; border-radius: 0 0 12px 12px; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1 style='margin: 0; color: #1a3a5f;'>Recuperación de Contraseña</h1>
            </div>
            <div class='content'>
                <p>Hemos recibido una solicitud para restablecer tu contraseña.</p>
                <p style='text-align: center;'>
                    <a href='{$reset_link}' class='button'>Restablecer Contraseña</a>
                </p>
                <p>O copia y pega este enlace en tu navegador:</p>
                <p style='word-break: break-all; color: #59d2ec;'>{$reset_link}</p>
                <div class='warning'>
                    <strong>⚠️ Importante:</strong> Este enlace expirará en 1 hora por seguridad.
                </div>
                <p>Si no solicitaste este cambio, puedes ignorar este correo. Tu contraseña permanecerá sin cambios.</p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " X-Learning Online. Todos los derechos reservados.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: X-Learning Online <noreply@xlearning.com>" . "\r\n";
    
    return mail($email, $asunto, $mensaje, $headers);
}
?>