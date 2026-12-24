<?php
require_once("conexao.php");

if (isset($_GET['limpar'])) {
    @unlink(__DIR__ . '/emails_local.json');
    header('Location: emails.php');
    exit;
}

$arquivo = __DIR__ . '/emails_local.json';
$emails  = file_exists($arquivo) ? json_decode(file_get_contents($arquivo), true) : [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Caixa de Entrada Local</title>
<style>
  body { font-family: Arial, sans-serif; background:#f4f6f8; margin:0; padding:24px; }
  .mail { background:#fff; border:1px solid #ddd; border-radius:8px; padding:16px; margin-bottom:12px; }
  .mail small { color:#777; }
  a { color:#0d6efd; }
  .vazio { color:#777; }
</style>
</head>
<body>
<h1>📬 Caixa de Entrada Local (testes)</h1>
<p><a href="emails.php?limpar=1">Esvaziar caixa</a></p>
<?php if (!$emails): ?>
  <p class="vazio">Nenhum email por aqui ainda.</p>
<?php else: foreach ($emails as $e): ?>
  <div class="mail">
    <small><?= htmlspecialchars($e['data']) ?> — para: <?= htmlspecialchars($e['para']) ?></small><br>
    <strong><?= htmlspecialchars($e['assunto']) ?></strong><br>
    <a href="<?= htmlspecialchars($e['link']) ?>">Clique aqui para redefinir a senha</a>
  </div>
<?php endforeach; endif; ?>
</body>
</html>
