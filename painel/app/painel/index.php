<?php
require_once("../conexao.php");
@session_start();
$pag_inicial = 'home';
$data_page = 'index';

$id_usuario = @$_SESSION['id'];

if (@$_SESSION['aut_token_Z3ksP'] != 'xfWTSTIKYZ3ksP') {
  echo "<script>localStorage.setItem('id_usu', '')</script>";
  unset($_SESSION['id'], $_SESSION['nome'], $_SESSION['nivel']);
  $_SESSION['msg'] = "";
  echo '<script>window.location="../"</script>';
  exit();
}

if (@$_SESSION['nivel'] != 'Administrador') {
  require_once("verificar_permissoes.php");
}




$buscar = @$_POST['buscar'];

$dataInicial = @$_POST['dataInicial'];
$dataFinal = @$_POST['dataFinal'];
$pago = @$_POST['pago'];

$data_hoje = date('Y-m-d');
$data_atual = date('Y-m-d');
$mes_atual = Date('m');
$ano_atual = Date('Y');
$data_inicio_mes = $ano_atual . "-" . $mes_atual . "-01";
$data_inicio_ano = $ano_atual . "-01-01";

$data_ontem = date('Y-m-d', strtotime("-1 days", strtotime($data_atual)));
$data_amanha = date('Y-m-d', strtotime("+1 days", strtotime($data_atual)));


if ($mes_atual == '04' || $mes_atual == '06' || $mes_atual == '09' || $mes_atual == '11') {
  $data_final_mes = $ano_atual . '-' . $mes_atual . '-30';
} else if ($mes_atual == '02') {
  $bissexto = date('L', @mktime(0, 0, 0, 1, 1, $ano_atual));
  if ($bissexto == 1) {
    $data_final_mes = $ano_atual . '-' . $mes_atual . '-29';
  } else {
    $data_final_mes = $ano_atual . '-' . $mes_atual . '-28';
  }

} else {
  $data_final_mes = $ano_atual . '-' . $mes_atual . '-31';
}


if (@$_GET['pagina'] != "") {
  $pagina = @$_GET['pagina'];


} else {
  $pagina = $pag_inicial;
}



$query = $pdo->query("SELECT * from usuarios where id = '$id_usuario'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$linhas = @count($res);
if ($linhas > 0) {
  $nome_usuario = $res[0]['nome'];
  $email_usuario = $res[0]['email'];
  $telefone_usuario = $res[0]['telefone'];
  $senha_usuario = $res[0]['senha'];
  $nivel_usuario = $res[0]['nivel'];
  $foto_usuario = $res[0]['foto'];
  $endereco_usuario = $res[0]['endereco'];
  $data_nasc_usuario = $res[0]['data_nasc'];
  $numero_usuario = $res[0]['numero'];
  $bairro_usuario = $res[0]['bairro'];
  $cidade_usuario = $res[0]['cidade'];
  $estado_usuario = $res[0]['estado'];
  $cep_usuario = $res[0]['cep'];
} else {
  echo '<script>window.location="../"</script>';
  exit();
}

require_once("cabecalho.php");
require_once("rodape.php");
require_once("alertas.php");

echo "<script>localStorage.setItem('pagina', '$pagina')</script>";
require_once("paginas/" . $pagina . ".php");

?>







<!-- MODAL CONFIGURAÇÕES-->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:98%" id="menu-config">
  <div class="content mb-0">

    <div class="d-flex pb-2">
      <div class="align-self-center text-uppercase">
        <span style="margin-left: 130px !important" class="font-14 color-highlight font-700 ">CONFIGURAÇÕES</span>
      </div>
      <div class="align-self-center ms-auto">

        <button style="border: none; background: transparent; margin-right: 12px" data-bs-dismiss="offcanvas"
          id="btn-fechar-config" aria-label="Close" data-bs-dismiss="modal" type="button"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i>
        </button>
      </div>
    </div><br>


    <form id="form-config" class="demo-animation m-0" novalidate>



      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-person-circle font-14"></i>
        <input type="text" name="nome_sistema" class="form-control rounded-xs" placeholder="Nome da Empresa"
          value="<?php echo $nome_sistema ?>" required />
        <label class="color-theme form-label-always-active font-10 opacity-50">Nome do Sistema</label>
        <div class="valid-feedback">Excellent!<!-- text for field valid--></div>
        <div class="invalid-feedback">Nome ausente ou inválido</div>
      </div>


      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-at font-16"></i>
        <input type="email" class="form-control rounded-xs" name="email_sistema" placeholder="name@example.com"
          value="<?php echo $email_sistema ?>" />
        <label class="color-theme form-label-always-active font-10 opacity-50">E-mail do Sistema</label>
      </div>


      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-currency-dollar font-12"></i>
        <input type="text" class="form-control rounded-xs" name="dados_pagamento" placeholder="Dados Pagamento"
          value="<?php echo $dados_pagamento ?>" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Dados Pagamento</label>
      </div>

      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-telephone-fill font-12"></i>
            <input type="text" class="form-control rounded-xs" name="telefone_sistema" placeholder="(00) 00000-0000"
              value="<?php echo $telefone_sistema ?>" required />
            <label class="color-theme form-label-always-active font-10 opacity-50">Telefone da Empresa</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label  mb-3">
            <input type="text" class="form-control rounded-xs" name="cnpj_sistema" placeholder="00.000.000/0000-00"
              value="<?php echo $cnpj_sistema ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">CNPJ da Empresa</label>
          </div>
        </div>
      </div>


      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-geo-alt font-12"></i>
        <input type="text" class="form-control rounded-xs" name="endereco_sistema" placeholder="Endereço da Enpresa"
          value="<?php echo $endereco_sistema ?>" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Endereço da Empresa</label>
      </div>

      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-instagram font-12"></i>
        <input type="text" class="form-control rounded-xs" name="instagram_sistema" placeholder="Instagram da Enpresa"
          value="<?php echo $instagram_sistema ?>" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Instagram da Empresa</label>

      </div>


      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-12"></i>
            <input type="text" class="form-control rounded-xs" name="multa_atraso" placeholder="Multa Atraso Conta"
              value="<?php echo $multa_atraso ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Multa Atraso Conta</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-12"></i>
            <input type="text" class="form-control rounded-xs" name="juros_atraso" placeholder="Júros Atraso Dia"
              value="<?php echo $juros_atraso ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Júros Atraso Dia</label>
          </div>
        </div>
      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-12"></i>
            <input type="text" class="form-control rounded-xs" name="dias_bloqueio" placeholder="Dias Bloqueio"
              value="<?php echo $dias_bloqueio ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Dias Bloqueio</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <select name="entrar_automatico" class="form-select rounded-xs" aria-label="Floating label select example">
              <option value="Sim" <?php if ($entrar_automatico == 'Sim') { ?> selected <?php } ?>>Sim</option>
              <option value="Não" <?php if ($entrar_automatico == 'Não') { ?> selected <?php } ?>>Não</option>
            </select>
            <label class="color-theme form-label-always-active font-10 opacity-50">Entrar Automático</label>
          </div>
        </div>
      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <select name="marca_dagua" class="form-select rounded-xs" aria-label="Floating label select example">
              <option value="Sim" <?php if ($marca_dagua == 'Sim') { ?> selected <?php } ?>>Sim</option>
              <option value="Não" <?php if ($marca_dagua == 'Não') { ?> selected <?php } ?>>Não</option>
            </select>
            <label class="color-theme form-label-always-active font-10 opacity-50">Marca D'agua </label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <select name="assinatura_recibo" class="form-select rounded-xs" aria-label="Floating label select example">
              <option value="Sim" <?php if ($assinatura_recibo == 'Sim') { ?> selected <?php } ?>>Sim</option>
              <option value="Não" <?php if ($assinatura_recibo == 'Não') { ?> selected <?php } ?>>Não</option>
            </select>
            <label class="color-theme form-label-always-active font-10 opacity-50">Assinatura Recibo</label>
          </div>
        </div>
      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <select name="alterar_acessos" class="form-select rounded-xs" aria-label="Floating label select example">
              <option value="Sim" <?php if ($alterar_acessos == 'Sim') { ?> selected <?php } ?>>Sim</option>
              <option value="Não" <?php if ($alterar_acessos == 'Não') { ?> selected <?php } ?>>Não</option>
            </select>
            <label class="color-theme form-label-always-active font-10 opacity-50">Alterar Acessos</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <select name="impressao_automatica" class="form-select rounded-xs"
              aria-label="Floating label select example">
              <option value="Sim" <?php if ($impressao_automatica == 'Sim') { ?> selected <?php } ?>>Sim</option>
              <option value="Não" <?php if ($impressao_automatica == 'Não') { ?> selected <?php } ?>>Não</option>
            </select>
            <label class="color-theme form-label-always-active font-10 opacity-50">Impressão Automática</label>
          </div>
        </div>
      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <select name="bloqueio_automatico" class="form-select rounded-xs"
              aria-label="Floating label select example">
              <option value="Sim" <?php if (@$bloqueio_automatico == 'Sim') { ?> selected <?php } ?>>Sim</option>
              <option value="Não" <?php if (@$bloqueio_automatico == 'Não') { ?> selected <?php } ?>>Não</option>
            </select>
            <label class="color-theme form-label-always-active font-10 opacity-50">Bloqueio Automático</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <select name="mensagem_auto" class="form-select rounded-xs" aria-label="Floating label select example">
              <option <?php if (@$mensagem_auto == 'Sim') { ?> selected <?php } ?> value="Sim">Sim</option>
              <option <?php if (@$mensagem_auto == 'Não') { ?> selected <?php } ?> value="Não">Não</option>
            </select>
            <label class="color-theme form-label-always-active font-10 opacity-50">Mensagem Automática</label>
          </div>
        </div>
      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-12"></i>
            <input type="number" class="form-control rounded-xs" name="dias_cobranca" placeholder="Dias Cobrança"
              value="<?php echo $dias_cobranca ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Dias Cobrança</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <select name="mostrar_acessos" class="form-select rounded-xs" aria-label="Floating label select example">
              <option value="Não" <?php if ($mostrar_acessos == 'Não') { ?> selected <?php } ?>>Não</option>
              <option value="Sim" <?php if ($mostrar_acessos == 'Sim') { ?> selected <?php } ?>>Sim</option>
            </select>
            <label class="color-theme form-label-always-active font-10 opacity-50">Mostrar Acessos</label>
          </div>
        </div>
      </div>

      <div class="form-custom form-label mb-3">
        <select name="dias_criar_parcelas" class="form-select rounded-xs" aria-label="Floating label select example">
          <option value="Final de Semana" <?php if (@$dias_criar_parcelas == 'Final de Semana') { ?> selected <?php } ?>>
            Sábados
            e Domingos</option>
          <option value="Domingos" <?php if (@$dias_criar_parcelas == 'Domingos') { ?> selected <?php } ?>>Somente
            Domingos</option>
          <option value="" <?php if (@$dias_criar_parcelas == '') { ?> selected <?php } ?>>Criar Todos os Dias
          </option>
        </select>
        <label class="color-theme form-label-always-active font-10 opacity-50">Não Criar Parcelas</label>
      </div>




      <div class="form-custom form-label mb-3">
        <select name="api_whatsapp" class="form-select rounded-xs" aria-label="Floating label select example
          <option value=" Não" <?php if ($api_whatsapp == 'Não') { ?> selected <?php } ?>>Não</option>
          <option value="menuia" <?php if ($api_whatsapp == 'menuia') { ?> selected <?php } ?>>Menuia</option>
          <option value="wm" <?php if ($api_whatsapp == 'wm') { ?> selected <?php } ?>>WordMensagens</option>
          <option value="newtek" <?php if ($api_whatsapp == 'newtek') { ?> selected <?php } ?>>NewTek</option>
        </select>
        <label class="color-theme form-label-always-active font-10 opacity-50">Api Whatsapp</label>
      </div>


      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-key font-12"></i>
        <input type="text" class="form-control rounded-xs" name="token_whatsapp" placeholder="Token Whatsapp (appkey)"
          value="<?php echo $token_whatsapp ?>" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Token Whatsapp (appkey)</label>
      </div>

      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-key font-12"></i>
        <input type="text" class="form-control rounded-xs" name="instancia_whatsapp"
          placeholder="Instância Whatsapp (authKey)" value="<?php echo $instancia_whatsapp ?>" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Instância Whatsapp
          (authKey)</label>
      </div>


      <div class="row">
        <div class="col-6">
          <label class="labels_form">Logo Painel<small><small>(PNG)</small></small></label>
          <div class="form_row" onclick="foto_logo.click()">
            <img src="../img/logo.png" width="150px" id="target-logo"><br>
            <img src="../images/icone-arquivo.png" width="150px" height="30" style="margin-top: -12px">
          </div>
          <input onChange="carregarImgLogo();" type="file" name="foto-logo" id="foto_logo" hidden="hidden">
        </div>


        <div class="col-6">
          <label class="labels_form">Logo Painel<small><small>(Clara PNG)</small></small></label>
          <div class="form_row" onclick="foto_painel.click()">
            <img src="../img/foto-painel.png" width="150px" id="target-painel"><br>
            <img src="../images/icone-arquivo.png" width="150px" height="30" style="margin-top: -12px">
          </div>
          <input onChange="carregarImgPainel();" type="file" name="foto-painel" id="foto_painel" hidden="hidden">
        </div>
      </div>

      <div class="col-6">
        <label class="labels_form">Assinatura<small><small>(*Jpg)</small></small></label>
        <div class="form_row" onclick="assinatura_rel.click()">
          <img src="../img/assinatura.jpg" width="150px" id="target-assinatura"><br>
          <img src="../images/icone-arquivo.png" width="150px" height="30" style="margin-top: -12px">
        </div>
        <input onChange="carregarImgAssinatura();" type="file" name="assinatura_rel" id="assinatura_rel"
          hidden="hidden">
      </div>



      <button name="btn_salvar" id="btn_salvar_config"
        class="btn btn-full gradient-green rounded-xs text-uppercase font-700 w-100 btn-s mt-4 mb-3"
        type="submit">SALVAR
      </button>
    </form>

  </div>
</div>





<!-- MODAL PERFIL-->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:98%" id="menu-perfil">
  <div class="content mb-0">

    <div class="d-flex pb-2">
      <div class="align-self-center text-uppercase">
        <span style="margin-left: 150px !important" class="font-14 color-highlight font-700 ">EDITAR PERFIL</span>
      </div>
      <div class="align-self-center ms-auto">

        <button style="border: none; background: transparent; margin-right: 12px" data-bs-dismiss="offcanvas"
          id="btn-fechar-perfil" aria-label="Close" data-bs-dismiss="modal" type="button"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i>
        </button>
      </div>
    </div><br>

    <form id="form-perfil" method="post">
      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-person-circle font-14"></i>
        <input type="text" class="form-control rounded-xs" name="nome" placeholder="Seu Nome" required
          value="<?php echo $nome_usuario ?>" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Seu Nome</label>
        <div class="valid-feedback">Exelente!!!<!-- text for field valid--></div>
        <div class="invalid-feedback">Nome ausente ou inválido</div>
      </div>
      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-at font-16"></i>
        <input type="email" class="form-control rounded-xs" name="email" placeholder="name@example.com" required
          value="<?php echo $email_usuario ?>" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Seu Email</label>
        <div class="valid-feedback">Exelente!!!</div>
        <div class="invalid-feedback">O e-mail errado ou inválido.</div>
      </div>


      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-telephone-fill font-12"></i>
            <input type="text" class="form-control rounded-xs" name="telefone" placeholder="(00) 00000-0000" required
              value="<?php echo $telefone_usuario ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Telefone</label>
            <div class="valid-feedback">Excellent!</div>
            <div class="invalid-feedback">Telefone Incorreto.</div>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <input type="date" name="data_nasc" value="<?php echo $data_nasc_usuario ?>" class=" rounded-xs"
              style="width: 170px !important; background: #fff" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Nascimento</label>
            <div class="valid-feedback">Excellent!</div>
          </div>
        </div>
      </div>


      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-lock font-12"></i>
            <input type="password" class="form-control rounded-xs" name="senha" placeholder="Senha" required
              value="<?php echo @$senha_usuario ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Senha</label>
            <div class="valid-feedback">Excellent!</div>
            <div class="invalid-feedback">Senha Incorrta.</div>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-lock font-12"></i>
            <input type="password" class="form-control rounded-xs" name="conf_senha" placeholder="Confirmar Senha"
              required />
            <label class="color-theme form-label-always-active font-10 opacity-50">Confirmar Senha</label>
            <div class="valid-feedback">Excellent!</div>
            <div class="invalid-feedback">Senha Incorrta.</div>
          </div>
        </div>
      </div>


      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-geo-alt font-16"></i>
        <input type="text" name="cep" class="form-control rounded-xs" placeholder="00000-000"
          value="<?php echo @$cep_usuario ?>" onblur="pesquisacepperfil(this.value)" />
        <label class="color-theme form-label-always-active font-10 opacity-50">CEP</label>
      </div>




      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-geo-alt font-16"></i>
        <input type="text" name="endereco" class="form-control rounded-xs" placeholder="Rua X..."
          value="<?php echo @$endereco_usuario ?>" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Rua</label>
      </div>



      <div class="row">
        <div class="col-4">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="numero" class="form-control rounded-xs" placeholder="1154"
              value="<?php echo @$numero_usuario ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Número</label>
          </div>
        </div>

        <div class="col-8">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="bairro" class="form-control rounded-xs" placeholder="Bairro X"
              value="<?php echo @$bairro_usuario ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Bairro</label>
          </div>
        </div>

      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="cidade" class="form-control rounded-xs" placeholder="Salvador"
              value="<?php echo @$cidade_usuario ?>" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Cidade</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-check-circle font-13"></i>
            <select name="estado" class="form-select rounded-xs" aria-label="Floating label select example"
              value="<?php echo @$estado_usuario ?>">
              <option value="0">Selecionar Estado</option>
              <option value="AC" <?php if ($estado_usuario == 'AC') { ?> selected <?php } ?>>Acre</option>
              <option value="AL" <?php if ($estado_usuario == 'AL') { ?> selected <?php } ?>>Alagoas</option>
              <option value="AP" <?php if ($estado_usuario == 'AP') { ?> selected <?php } ?>>Amapá</option>
              <option value="AM" <?php if ($estado_usuario == 'AM') { ?> selected <?php } ?>>Amazonas</option>
              <option value="BA" <?php if ($estado_usuario == 'BA') { ?> selected <?php } ?>>Bahia</option>
              <option value="CE" <?php if ($estado_usuario == 'CE') { ?> selected <?php } ?>>Ceará</option>
              <option value="DF" <?php if ($estado_usuario == 'DF') { ?> selected <?php } ?>>Distrito Federal</option>
              <option value="ES" <?php if ($estado_usuario == 'ES') { ?> selected <?php } ?>>Espírito Santo</option>
              <option value="GO" <?php if ($estado_usuario == 'MA') { ?> selected <?php } ?>>Goiás</option>
              <option value="MA" <?php if ($estado_usuario == 'AL') { ?> selected <?php } ?>>Maranhão</option>
              <option value="MT" <?php if ($estado_usuario == 'MT') { ?> selected <?php } ?>>Mato Grosso</option>
              <option value="MS" <?php if ($estado_usuario == 'MS') { ?> selected <?php } ?>>Mato Grosso do Sul</option>
              <option value="MG" <?php if ($estado_usuario == 'MG') { ?> selected <?php } ?>>Minas Gerais</option>
              <option value="PA" <?php if ($estado_usuario == 'PA') { ?> selected <?php } ?>>Pará</option>
              <option value="PB" <?php if ($estado_usuario == 'PB') { ?> selected <?php } ?>>Paraíba</option>
              <option value="PR" <?php if ($estado_usuario == 'PR') { ?> selected <?php } ?>>Paraná</option>
              <option value="PE" <?php if ($estado_usuario == 'PE') { ?> selected <?php } ?>>Pernambuco</option>
              <option value="PI" <?php if ($estado_usuario == 'PI') { ?> selected <?php } ?>>Piauí</option>
              <option value="RJ" <?php if ($estado_usuario == 'RJ') { ?> selected <?php } ?>>Rio de Janeiro</option>
              <option value="RN" <?php if ($estado_usuario == 'RN') { ?> selected <?php } ?>>Rio Grande do Norte
              </option>
              <option value="RS" <?php if ($estado_usuario == 'RS') { ?> selected <?php } ?>>Rio Grande do Sul</option>
              <option value="RO" <?php if ($estado_usuario == 'RO') { ?> selected <?php } ?>>Rondônia</option>
              <option value="RR" <?php if ($estado_usuario == 'RR') { ?> selected <?php } ?>>Roraima</option>
              <option value="SC" <?php if ($estado_usuario == 'SC') { ?> selected <?php } ?>>Santa Catarina</option>
              <option value="SP" <?php if ($estado_usuario == 'SP') { ?> selected <?php } ?>>São Paulo</option>
              <option value="SE" <?php if ($estado_usuario == 'SE') { ?> selected <?php } ?>>Sergipe</option>
              <option value="TO" <?php if ($estado_usuario == 'TO') { ?> selected <?php } ?>>Tocantins</option>
              <option value="EX" <?php if ($estado_usuario == 'EX') { ?> selected <?php } ?>>Estrangeiro</option>
            </select>
            <label class="olor-theme form-label-always-active font-10 opacity-50">Estado</label>
          </div>
        </div>

      </div>




      <div class="form_row" align="center" onclick="foto_perfil.click()">
        <img src="../painel/images/perfil/<?php echo $foto_usuario ?>" width="100px" id="target_perfil"><br>
        <img src="../images/icone-arquivo.png" width="100px" style="margin-top: -12px">
      </div>
      <input onChange="carregarImgPerfil();" type="file" name="foto" id="foto_perfil" style="display:none">




      <button name="btn_salvar" id="btn_salvar_perfil"
        class="btn btn-full gradient-green rounded-xs text-uppercase font-700 w-100 btn-s mt-4 mb-3"
        type="submit">SALVAR</button>

      <input type="hidden" name="id_usuario" value="<?php echo $id_usuario ?>">

    </form>


  </div>
</div>



<!--FIM DA PAGINA-->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/jquery.validate.min.js"></script>
<script src="js/swiper.min.js"></script>
<script src="js/ajax.js"></script>

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>



<!-- Mascaras JS -->
<script type="text/javascript" src="js/mascaras.js"></script>

<!-- Ajax para funcionar Mascaras JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</body>

<script type="text/javascript">
	$(document).ready(function () {
            $('.sel_nulo').select2({
            });

            $('.sel2').select2({
              dropdownParent: $('#popupForm')
            });
            $('.sel3').select2({
              dropdownParent: $('#popupForm')
            });
            $('.sel4').select2({
              dropdownParent: $('#popupForm')
            });
            $('.sel5').select2({
              dropdownParent: $('#popupForm')
            });
	});
</script>

<script>
  function navigateToPage(event, page) {
    event.preventDefault(); // Impede o comportamento padrão do link
    window.location.href = page; // Redireciona para a página especificada

    // Após um pequeno atraso, redireciona para a página correspondente
    setTimeout(function () {
      location.reload(); // Atualiza a página atual
    }, 100); // 100 milissegundos de atraso
  }
</script>


<style type="text/css">
  .select2-selection__rendered {
    line-height: 40px !important;
    font-size: 12px !important;
    color: #666666 !important;
    margin-top: 3px !important;
  }

  .select2-selection {
    height: 50px !important;
    font-size: 10px !important;
    color: #666666 !important;
    border-radius: 10px !important;
    border: 2px solid #e8e8e8 !important;
  }
</style>


<script>
  $("#form-perfil").submit(function () {
    event.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      url: "../painel/editar-perfil.php",
      type: 'POST',
      data: formData,
      success: function (mensagem) {
        //$('#msg-perfil').text('');
        //$('#msg-perfil').removeClass()
        if (mensagem.trim() == "Editado com Sucesso") {
          //toast(mensagem, 'verde')
          $('#btn-fechar-perfil').click();
          //location.reload();
          setTimeout(function () {
            location.reload();
          }, 1000); // 2000 milissegundos = 2 segundos
          $('#not_salvar').click();
        } else {
          //$('#msg-perfil').addClass('text-danger')
          toast(mensagem, 'vermelha')
        }
      },

      cache: false,
      contentType: false,
      processData: false,
    });
  });


  // FORM CONFIG ==================================
  $("#form-config").submit(function () {
    $('#btn_salvar_config').hide();
    event.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      url: "../painel/editar-config.php",
      type: 'POST',
      data: formData,
      success: function (mensagem) {
        //$('#msg-config').text('');
        //$('#msg-config').removeClass()
        if (mensagem.trim() == "Editado com Sucesso") {
          //toast(mensagem, 'verde')
          $('#btn-fechar-config').click();
          setTimeout(function () {
            location.reload();
          }, 1000); // 2000 milissegundos = 2 segundos
          $('#not_salvar').click();
        } else {
          //$('#msg-config').addClass('text-danger')
          toast(mensagem, 'vermelha')
        }
      },
      cache: false,
      contentType: false,
      processData: false,
    });
  });
</script>



<script type="text/javascript">
  function carregarImgPerfil() {
    var target = document.getElementById('target_perfil');
    var file = document.querySelector("#foto_perfil").files[0];

    var reader = new FileReader();

    reader.onloadend = function () {
      target.src = reader.result;
    };

    if (file) {
      reader.readAsDataURL(file);

    } else {
      target.src = "";
    }
  }
</script>



<script type="text/javascript">
  function carregarImgLogo() {
    var target = document.getElementById('target-logo');
    var file = document.querySelector("#foto-logo").files[0];

    var reader = new FileReader();

    reader.onloadend = function () {
      target.src = reader.result;
    };

    if (file) {
      reader.readAsDataURL(file);

    } else {
      target.src = "";
    }
  }
</script>




<script type="text/javascript">
  function carregarImgPainel() {
    var target = document.getElementById('target-painel');
    var file = document.querySelector("#foto-painel").files[0];

    var reader = new FileReader();

    reader.onloadend = function () {
      target.src = reader.result;
    };

    if (file) {
      reader.readAsDataURL(file);

    } else {
      target.src = "";
    }
  }
</script>

<script type="text/javascript">
  function carregarImgAssinatura() {
    var target = document.getElementById('target-assinatura');
    var file = document.querySelector("#assinatura_rel").files[0];

    var reader = new FileReader();

    reader.onloadend = function () {
      target.src = reader.result;
    };

    if (file) {
      reader.readAsDataURL(file);

    } else {
      target.src = "";
    }
  }
</script>








<script>

  function limpa_formulário_cep() {
    //Limpa valores do formulário de cep.
    document.getElementById('endereco').value = ("");
    document.getElementById('bairro').value = ("");
    document.getElementById('cidade').value = ("");
    document.getElementById('estado').value = ("");
    //document.getElementById('ibge').value=("");
  }

  function meu_callback(conteudo) {
    if (!("erro" in conteudo)) {
      //Atualiza os campos com os valores.
      document.getElementById('endereco').value = (conteudo.logradouro);
      document.getElementById('bairro').value = (conteudo.bairro);
      document.getElementById('cidade').value = (conteudo.localidade);
      document.getElementById('estado').value = (conteudo.uf);
      //document.getElementById('ibge').value=(conteudo.ibge);
    } //end if.
    else {
      //CEP não Encontrado.
      limpa_formulário_cep();
      alert("CEP não encontrado.");
    }
  }

  function pesquisacep(valor) {

    //Nova variável "cep" somente com dígitos.
    var cep = valor.replace(/\D/g, '');

    //Verifica se campo cep possui valor informado.
    if (cep != "") {

      //Expressão regular para validar o CEP.
      var validacep = /^[0-9]{8}$/;

      //Valida o formato do CEP.
      if (validacep.test(cep)) {

        //Preenche os campos com "..." enquanto consulta webservice.
        document.getElementById('endereco').value = "...";
        document.getElementById('bairro').value = "...";
        document.getElementById('cidade').value = "...";
        document.getElementById('estado').value = "...";
        //document.getElementById('ibge').value="...";

        //Cria um elemento javascript.
        var script = document.createElement('script');

        //Sincroniza com o callback.
        script.src = 'https://viacep.com.br/ws/' + cep + '/json/?callback=meu_callback';

        //Insere script no documento e carrega o conteúdo.
        document.body.appendChild(script);

      } //end if.
      else {
        //cep é inválido.
        limpa_formulário_cep();
        alert("Formato de CEP inválido.");
      }
    } //end if.
    else {
      //cep sem valor, limpa formulário.
      limpa_formulário_cep();
    }
  };


</script>