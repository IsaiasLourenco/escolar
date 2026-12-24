<?php
require_once("conexao.php");

// garante que $config_local existe (se o conexao.php já carregou, não recarrega)
if (!isset($config_local)) {
    $config_local = require(__DIR__ . '/config_local.php');
}

$modo_teste = filter_var($config_local['modo_teste'] ?? true, FILTER_VALIDATE_BOOLEAN);

$email = trim($_POST['email'] ?? '');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Email inválido!';
    exit;
}

$query = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
$query->bindValue(":email", $email);
$query->execute();
$res = $query->fetchAll(PDO::FETCH_ASSOC);

if (count($res) == 0) {
    echo 'Esse email não está Cadastrado!';
    exit;
}

// token imprevisível
$token = bin2hex(random_bytes(32));
$q = $pdo->prepare("UPDATE usuarios SET token = ? WHERE email = ?");
$q->execute([$token, $email]);

$reset_link = $url_sistema . 'resetar-senha.php?email=' . urlencode($email) . '&token=' . $token;
$assunto    = $nome_sistema . ' - Recuperação de Senha';

// ---------- MODO TESTE (localhost): grava na caixa de entrada local ----------
if ($modo_teste) {
    $arquivo = __DIR__ . '/emails_local.json';
    $emails  = file_exists($arquivo) ? json_decode(file_get_contents($arquivo), true) : [];
    array_unshift($emails, [
        'data'    => date('d/m/Y H:i:s'),
        'para'    => $email,
        'assunto' => $assunto,
        'link'    => $reset_link,
    ]);
    file_put_contents($arquivo, json_encode($emails, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo 'Recuperado com Sucesso';
    exit;
}

// ---------- SERVIDOR REAL: envio de verdade via SMTP ----------
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = $config_local['smtp_host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config_local['smtp_user'];
    $mail->Password   = $config_local['smtp_pass'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';
    $mail->setFrom($config_local['mail_from'], $nome_sistema);
    $mail->addAddress($email);
    $mail->Subject = $assunto;
    $mail->Body    = "Clique no link para cadastrar uma nova senha:\r\n" . $reset_link;
    $mail->send();
    echo 'Recuperado com Sucesso';
} catch (\Exception $e) {
    echo 'Erro ao enviar o email. Contate o administrador.';
}
?>
