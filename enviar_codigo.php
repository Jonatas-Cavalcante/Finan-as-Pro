<?php
// Ative a exibição de erros para testes locais
ini_set('display_errors', 1);
error_reporting(E_ALL);

function enviarEmailConfirmacao($emailUsuario, $nomeUsuario, $codigoVerificacao) {
    
    // 1. Destinatário e Assunto
    $para = $emailUsuario;
    $assunto = "=?UTF-8?B?" . base64_encode("Seu código de verificação: $codigoVerificacao") . "?=";

    // 2. O Design do E-mail em HTML (Tema Escuro Combinando com o App)
    $mensagemHtml = "
    <!DOCTYPE html>
    <html lang='pt-BR'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { margin: 0; padding: 0; background-color: #0f172a; font-family: 'Segoe UI', Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased; }
            .wrapper { width: 100%; table-layout: fixed; background-color: #0f172a; padding: 40px 0; }
            .container { max-width: 600px; margin: 0 auto; background-color: #1e293b; border-radius: 12px; border: 1px solid #334155; padding: 40px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
            .logo { font-size: 26px; font-weight: bold; color: #38bdf8; text-align: center; margin-bottom: 30px; }
            h1 { font-size: 20px; color: #f8fafc; margin-bottom: 16px; font-weight: 600; text-align: center; }
            p { font-size: 15px; color: #94a3b8; line-height: 1.6; margin-bottom: 24px; text-align: center; }
            .box-codigo { background-color: #0f172a; border: 2px dashed #334155; border-radius: 8px; padding: 20px; text-align: center; margin: 30px 0; }
            .codigo { font-size: 36px; font-weight: bold; color: #10b981; letter-spacing: 6px; font-family: 'Courier New', Courier, monospace; }
            .alerta { font-size: 12px; color: #64748b; border-top: 1px solid #334155; padding-top: 20px; text-align: center; margin-top: 30px; }
        </style>
    </head>
    <body>
        <div class='wrapper'>
            <div class='container'>
                <div class='logo'>💰 Finanças Pro</div>
                <h1>Olá, " . htmlspecialchars($nomeUsuario) . "!</h1>
                <p>Obrigado por se cadastrar no Finanças Pro. Para garantir a segurança da sua conta e concluir o seu acesso, utilize o código de verificação abaixo:</p>
                
                <div class='box-codigo'>
                    <div class='codigo'>$codigoVerificacao</div>
                </div>
                
                <p>Este código é válido por 15 minutos. Se você não solicitou este cadastro, basta ignorar este e-mail de forma segura.</p>
                
                <div class='alerta'>
                    Este é um e-mail automático enviado pelo Sistema Finanças Pro.<br>
                    Por favor, não responda a esta mensagem.
                </div>
            </div>
        </div>
    </body>
    </html>
    ";

    // 3. Configuração dos Headers para e-mails HTML corporativos
    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    
    // Define quem está enviando (Substitua pelo e-mail do seu domínio se tiver um)
    $headers .= "From: Finanças Pro <nao-responda@seudominio.com>" . "\r\n";
    $headers .= "Reply-To: nao-responda@seudominio.com" . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // 4. Executa o disparo do e-mail
    if (mail($para, $assunto, $mensagemHtml, $headers)) {
        return true;
    } else {
        return false;
    }
}

// ==========================================================================
// EXEMPLO DE USO PRÁTICO (Para você testar)
// ==========================================================================
/*
$codigoGerado = rand(100000, 999999); // Gera código aleatório de 6 dígitos
$emailDoCliente = "cliente@email.com";
$nomeDoCliente = "Jônatas";

if (enviarEmailConfirmacao($emailDoCliente, $nomeDoCliente, $codigoGerado)) {
    echo "E-mail enviado com sucesso!";
} else {
    echo "Falha no envio do e-mail.";
}
*/
?>