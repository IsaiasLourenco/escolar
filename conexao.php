<?php

//definir fuso horário
date_default_timezone_set('America/Sao_Paulo');

$config_local_path = __DIR__ . '/config_local.php';
if (!is_file($config_local_path)) {
	error_log("Arquivo de configuração local não encontrado: $config_local_path");
	http_response_code(500);
	echo "Erro de configuração do sistema! Contate o administrador.";
	exit;
}
$config_local = require $config_local_path;

$modo_teste = $config_local['modo_teste'] ?? 'Não';
$servidor = $config_local['db_host'] ?? '';
$banco = $config_local['db_name'] ?? '';
$usuario = $config_local['db_user'] ?? '';
$senha_banco = $config_local['db_pass'] ?? '';

try {
	$pdo = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8mb4", $usuario, $senha_banco);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
	error_log('Erro de conexão como banco!<br>' . $e->getMessage());
	http_response_code(500);
	echo "Erro ao conectar ao banco de dados! Tente novamente em instantes.";
	exit;
}


// REMOVER SENHA DO BANCO DA MEMÓRIA
unset($senha_banco, $config_local['db_pass']);


// ============================================================================
// CARREGA CONFIGURAÇÕES DO BANCO + DEFINE VALORES PADRÃO
// A tabela real do projeto é `config` (colunas: nome, email, telefone, ...)
// ============================================================================

// 1️⃣ Busca do banco (tabela correta: config)
$config = [];
try {
	$check = $pdo->query("SHOW TABLES LIKE 'config'")->fetch();
	if ($check) {
		$config = $pdo->query("SELECT * FROM config LIMIT 1")->fetch(PDO::FETCH_ASSOC);
	}
} catch (Exception $e) {
	error_log("Erro ao buscar config: " . $e->getMessage());
}
if (!is_array($config)) {
	$config = [];
}

// 2️⃣ Mapeia as colunas REAIS da tabela `config` para as variáveis do sistema
$nome_sistema = $config['nome'] ?? 'Meu Sistema';
$email_sistema = $config['email'] ?? 'contato@hugocursos.com.br';
$cnpj_sistema = $config['cnpj'] ?? '';
$telefone_sistema = $config['telefone'] ?? '';
$instagram_sistema = $config['instagram'] ?? '';
$ativo_sistema = $config['ativo'] ?? 'Sim';
$logotipo = $config['logo'] ?? 'logo.png';
$icone = $config['icone'] ?? 'icone.png';
$logo_rel = $config['logo_rel'] ?? 'logo.png';
$marca_dagua = $config['marca_dagua'] ?? 'Não';
$ocultar_mobile = $config['ocultar_mobile'] ?? 'Não';
$alterar_acessos = $config['alterar_acessos'] ?? 'Não';
$entrar_automatico = $config['entrar_automatico'] ?? 'Não';
$mostrar_preloader = $config['mostrar_preloader'] ?? 'Sim';
$abertura_caixa = $config['abertura_caixa'] ?? 'Não';
$assinatura_recibo = $config['assinatura_recibo'] ?? 'Não';
$impressao_automatica = $config['impressao_automatica'] ?? 'Não';
$dados_pagamento = $config['dados_pagamento'] ?? '';
$multa_atraso = $config['multa_atraso'] ?? '0.00';
$juros_atraso = $config['juros_atraso'] ?? '0.00';

// ✅ API WhatsApp
$api_whatsapp = $config['api_whatsapp'] ?? 'menuia';
$token_whatsapp = $config['token_whatsapp'] ?? '';
$instancia_whatsapp = $config['instancia_whatsapp'] ?? '';
$horas_confirmacao = $config['horas_confirmacao'] ?? '24';

// 3️⃣ Variáveis que NÃO existem na tabela `config` (padrões do projeto)
$telefone_fixo = '(19) 97111-0538';
$cep_sistema = '13843-184';
$rua_sistema = 'Mocóca';
$numero_sistema = '880';
$bairro_sistema = 'Loteamento Parque Itacolomy';
$cidade_sistema = 'Mogi Guaçu';
$estado_sistema = 'SP';
$tipo_relatorio = 'PDF';
$contatoZap = 'Sim';
$desenvolvedor = 'Vetor256.';
$site_dev = 'https://vetor256.com/';
$url_sistema = 'http://localhost/escolar/';
$chave_pix = '45057703000194';
$tipo_chave = 'CNPJ';
$multa_padrao = '0,00';
$juros_padrao = '0,00';

// 4️⃣ Endereço formatado (a tabela guarda o endereço pronto na coluna `endereco`)
$endereco_sistema = $config['endereco'] ?? trim(
	$rua_sistema . ', ' .
	$numero_sistema . ' - ' .
	$bairro_sistema . ' - ' .
	$cidade_sistema . '/' .
	$estado_sistema
);

$tel_whats = '55' . preg_replace('/[ ()-]+/', '', $telefone_sistema);

// 5️⃣ Multa/juros no formato brasileiro (15.00 -> 15,00)
$multa_atrasoF = str_replace('.', ',', (string) $multa_atraso);
$juros_atrasoF = str_replace('.', ',', (string) $juros_atraso);

if ($ativo_sistema != 'Sim' and $ativo_sistema != '') { ?>
	<style type="text/css">
		@media only screen and (max-width: 700px) {
			.imgsistema_mobile {
				width: 300px;
			}

		}
	</style>
	<div style="text-align: center; margin-top: 100px">
		<img src="<?php echo $url_sistema ?>img/bloqueio.png" class="imgsistema_mobile">
	</div>
	<?php
	exit();
}

?>

