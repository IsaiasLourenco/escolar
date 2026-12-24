<?php
    return [
        // banco de dados
        'db_host'    => 'localhost',
        'db_name'    => 'escolar',
        'db_user'    => 'root',
        'db_pass'    => '',

        // true  = localhost/testes: o email NÃO sai, cai na caixa local (emails.php)
        // false = servidor real: envia de verdade pelo SMTP configurado abaixo
        'modo_teste' => true,

        // SMTP do servidor real — preencher SÓ quando subir o projeto.
        // Hoje pode deixar vazio que nada quebra.
        'smtp_host'  => '',   // ex.: smtp.seudominio.com.br
        'smtp_user'  => '',   // ex.: nao-responda@seudominio.com.br
        'smtp_pass'  => '',   // senha desse email no painel da hospedagem
        'mail_from'  => '',   // remetente exibido (geralmente igual ao smtp_user)
    ];
?>
