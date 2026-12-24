<?php
require_once("cabecalho.php");
require_once("rodape.php");


$pag = 'pagar';
$itens_pag = 10;

if (@$pagar == 'ocultar') {
  echo "<script>window.location='index'</script>";
  exit();
}

// pegar a pagina atual
if (@$_POST['pagina'] == "") {
  @$_POST['pagina'] = 0;
}
$pagina = intval(@$_POST['pagina']);
$limite = $pagina * $itens_pag;

$numero_pagina = $pagina + 1;

if ($pagina > 0) {
  $pag_anterior = $pagina - 1;
  $pag_inativa_ant = '';
} else {
  $pag_anterior = $pagina;
  $pag_inativa_ant = 'desabilitar_botao';
}

$pag_proxima = $pagina + 1;

$checked_vencidas = '';
$checked_pagas = '';
$checked_pendentes = '';
$checked_todas = '';
if (@$_POST['pago'] == "Vencidas") {
  $checked_vencidas = 'true';
} else if (@$_POST['pago'] == "Sim") {
  $checked_pagas = 'true';
} else if (@$_POST['pago'] == "Não") {
  $checked_pendentes = 'true';
} else {
  $checked_todas = 'true';
}

if ($dataInicial == "") {
  $dataInicial = $data_inicio_mes;
}

if ($dataFinal == "") {
  $dataFinal = $data_final_mes;
}

$total_pago = 0;
$total_pendentes = 0;

$total_pagoF = 0;
$total_pendentesF = 0;

//totalizar páginas
if ($pago == 'Vencidas') {
  $query2 = $pdo->query("SELECT * from $pag where vencimento < curDate() and pago != 'Sim' order by id desc");
} else {
  $query2 = $pdo->query("SELECT * from $pag where vencimento >= '$dataInicial' and vencimento <= '$dataFinal' and pago LIKE '%$pago%' order by id desc");
}

$res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
$linhas2 = @count($res2);

$num_paginas = ceil($linhas2 / $itens_pag);
if ($pag_proxima == $num_paginas) {
  $pag_inativa_prox = 'desabilitar_botao';
  $pag_proxima = $pagina;
} else {
  $pag_inativa_prox = '';

}


?>

<div class="page-content header-clear-medium">


  <!-- BARRA DE PESQUISA-->
  <form method="post">
    <div style="margin-top: -15px; margin-bottom: 40px; padding: 15px">
      <input type="date" name="dataInicial" id="dataInicial" class="round-small form-control rounded-xs"
        value="<?php echo $dataInicial ?>" onchange="buscar('')" style="width:42%; float:left; padding: 10px" />
      <img src="images/icons/black/icone_datas4.png" style="float:left; width:13%">
      <input type="date" name="dataFinal" id="dataFinal" class="round-small form-control rounded-xs"
        value="<?php echo $dataFinal ?>" onchange="buscar('')" style="width:42%; float:right; padding: 10px" />
    </div>

    <div class="">
      <div class="content">
        <div class="tabs tabs-pill" id="tab-group-2">
          <div class="tab-controls rounded-m p-1">
            <a class="font-12 rounded-m tabradio" data-bs-toggle="collapse" href="#tab-4"
              aria-expanded="<?php echo $checked_todas ?>" name="tabs" id="tabone" onclick="buscar('')">Todas</a>
            <a class="font-12 rounded-m tabradio" data-bs-toggle="collapse" href="#tab-5"
              aria-expanded="<?php echo $checked_pagas ?>" name="tabs" id="tabtwo" onclick="buscar('Sim')">Pagas</a>
            <a class="font-12 rounded-m tabradio" data-bs-toggle="collapse" href="#tab-x"
              aria-expanded="<?php echo $checked_pendentes ?>" name="tabs" id="tabthree"
              onclick="buscar('Não')">Pedentes</a>
            <a class="font-12 rounded-m tabradio" data-bs-toggle="collapse" href="#tab-6"
              aria-expanded="<?php echo $checked_vencidas ?>" name="tabs" id="tab4"
              onclick="buscar('Vencidas')">Vencidas</a>
          </div>
          <div class="mt-3"></div>
          <div class="collapse show tab ocultar" id="tab-4" data-bs-parent="#tab-group-2">
            <p>1</p>
          </div>
          <div class="collapse tab ocultar" id="tab-5" data-bs-parent="#tab-group-2">
            <p>2</p>
          </div>
          <div class="collapse tab ocultar" id="tab-x" data-bs-parent="#tab-group-2">
            <p>3</p>
          </div>
          <div class="collapse tab ocultar" id="tab-6" data-bs-parent="#tab-group-2">
            <p>4</p>
          </div>
        </div>
      </div>
    </div>

    <input type="hidden" name="pago" id="pago">
    <button id="btn_filtrar" class="limpar_botao ocultar" type="submit"></button>
  </form>




  <div class="card card-style">
    <div class="content">
      <?php
      if ($pago == 'Vencidas') {
        $query = $pdo->query("SELECT * from $pag where vencimento < curDate() and pago != 'Sim' order by id desc");
      } else {
        $query = $pdo->query("SELECT * from $pag where vencimento >= '$dataInicial' and vencimento <= '$dataFinal' and pago LIKE '%$pago%' order by id desc LIMIT $limite, $itens_pag");
      }

      $res = $query->fetchAll(PDO::FETCH_ASSOC);
      $linhas = @count($res);
      if ($linhas > 0) {
        for ($i = 0; $i < $linhas; $i++) {

          $id = $res[$i]['id'];
          $descricao = $res[$i]['descricao'];
          $fornecedor = $res[$i]['fornecedor'];
          $funcionario = $res[$i]['funcionario'];
          $valor = $res[$i]['valor'];
          $vencimento = $res[$i]['vencimento'];
          $data_pgto = $res[$i]['data_pgto'];
          $data_lanc = $res[$i]['data_lanc'];
          $forma_pgto = $res[$i]['forma_pgto'];
          $frequencia = $res[$i]['frequencia'];
          $obs = $res[$i]['obs'];
          $arquivo = $res[$i]['arquivo'];
          $referencia = $res[$i]['referencia'];
          $id_ref = $res[$i]['id_ref'];
          $multa = $res[$i]['multa'];
          $juros = $res[$i]['juros'];
          $desconto = $res[$i]['desconto'];
          $taxa = $res[$i]['taxa'];
          $subtotal = $res[$i]['subtotal'];
          $usuario_lanc = $res[$i]['usuario_lanc'];
          $usuario_pgto = $res[$i]['usuario_pgto'];
          $pago = $res[$i]['pago'];

          $vencimentoF = implode('/', array_reverse(@explode('-', $vencimento)));
          $data_pgtoF = implode('/', array_reverse(@explode('-', $data_pgto)));
          $data_lancF = implode('/', array_reverse(@explode('-', $data_lanc)));



          $valorF = @number_format($valor, 2, ',', '.');
          $multaF = @number_format($multa, 2, ',', '.');
          $jurosF = @number_format($juros, 2, ',', '.');
          $descontoF = @number_format($desconto, 2, ',', '.');
          $taxaF = @number_format($taxa, 2, ',', '.');
          $subtotalF = @number_format($subtotal, 2, ',', '.');

          if ($pago == "Sim") {
            $valor_finalF = @number_format($subtotal, 2, ',', '.');
          } else {
            $valor_finalF = @number_format($valor, 2, ',', '.');
          }



          //extensão do arquivo
          $ext = pathinfo($arquivo, PATHINFO_EXTENSION);
          if ($ext == 'pdf' || $ext == 'PDF') {
            $tumb_arquivo = 'pdf.png';
          } else if ($ext == 'rar' || $ext == 'zip' || $ext == 'RAR' || $ext == 'ZIP') {
            $tumb_arquivo = 'rar.png';
          } else if ($ext == 'doc' || $ext == 'docx' || $ext == 'DOC' || $ext == 'DOCX') {
            $tumb_arquivo = 'word.png';
          } else if ($ext == 'xlsx' || $ext == 'xlsm' || $ext == 'xls') {
            $tumb_arquivo = 'excel.png';
          } else if ($ext == 'xml') {
            $tumb_arquivo = 'xml.png';
          } else {
            $tumb_arquivo = $arquivo;
          }



          $query2 = $pdo->query("SELECT * FROM usuarios where id = '$usuario_lanc'");
          $res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
          if (@count($res2) > 0) {
            $nome_usu_lanc = $res2[0]['nome'];
          } else {
            $nome_usu_lanc = 'Sem Usuário';
          }


          $query2 = $pdo->query("SELECT * FROM usuarios where id = '$usuario_pgto'");
          $res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
          if (@count($res2) > 0) {
            $nome_usu_pgto = $res2[0]['nome'];
          } else {
            $nome_usu_pgto = 'Sem Usuário';
          }


          $query2 = $pdo->query("SELECT * FROM frequencias where dias = '$frequencia'");
          $res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
          if (@count($res2) > 0) {
            $nome_frequencia = $res2[0]['frequencia'];
          } else {
            $nome_frequencia = 'Sem Registro';
          }

          $query2 = $pdo->query("SELECT * FROM formas_pgto where id = '$forma_pgto'");
          $res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
          if (@count($res2) > 0) {
            $nome_pgto = $res2[0]['nome'];
            $taxa_pgto = $res2[0]['taxa'];
          } else {
            $nome_pgto = 'Sem Registro';
            $taxa_pgto = 0;
          }



          if ($pago == 'Sim') {
            $classe_pago = 'verde.jpg';
            $ocultar = 'ocultar';
            $total_pago += $subtotal;
            $ocultar_pendentes = '';
            $txt_venc = 'Pago';
            $cor_venc = 'gradient-green';
          } else if(strtotime($vencimento) == strtotime($data_hoje) and $pago != 'Sim'){
            $classe_pago = 'amarelo.jpg';
            $txt_venc = 'Venc. Hoje';
            $cor_venc = 'gradient-yellow';
            $ocultar = '';
            $ocultar_pendentes = '';
          }else if($pago != 'Sim' and strtotime($vencimento) > strtotime($data_hoje)){
            $txt_venc = 'No prazo';
            $cor_venc = 'gradient-blue';
            $classe_pago = 'azul.jpg';
            $ocultar = '';
            $ocultar_pendentes = '';
          }else {
            $classe_pago = 'vermelho.jpg';
            $ocultar = '';
            $total_pendentes += $valor;
            $ocultar_pendentes = 'ocultar';
            $txt_venc = 'Atrasada';
            $cor_venc = 'gradient-red';
          }



          $valor_multa = 0;
          $valor_juros = 0;
          $classe_venc = '';
          if (strtotime($vencimento) < strtotime($data_hoje)) {
            $classe_venc = 'red';
            $valor_multa = $multa_atraso;

            //pegar a quantidade de dias que o pagamento está atrasado
            $dif = strtotime($data_hoje) - strtotime($vencimento);
            $dias_vencidos = floor($dif / (60 * 60 * 24));

            $valor_juros = ($valor * $juros_atraso / 100) * $dias_vencidos;
          }

          $total_pendentesF = @number_format($total_pendentes, 2, ',', '.');
          $total_pagoF = @number_format($total_pago, 2, ',', '.');

          $taxa_conta = $taxa_pgto * $valor / 100;

          if (strtotime($vencimento) < strtotime($data_hoje) and $pago != 'Sim') {
            $vencida = 'color-red-dark';
          } else {
            $vencida = 'color-green-dark';
          }


          //PEGAR RESIDUOS DA CONTA
          $total_resid = 0;
          $valor_com_residuos = 0;
          $query2 = $pdo->query("SELECT * FROM $pag WHERE id_ref = '$id' and residuo = 'Sim'");
          $res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
          if (@count($res2) > 0) {

            $descricao = '(Resíduo) - ' . $descricao;

            for ($i2 = 0; $i2 < @count($res2); $i2++) {
              foreach ($res2[$i2] as $key => $value) {
              }
              $id_res = $res2[$i2]['id'];
              $valor_resid = $res2[$i2]['valor'];
              $total_resid += $valor_resid - $res2[$i2]['desconto'];
            }


            $valor_com_residuos = $valor + $total_resid;
          }
          if ($valor_com_residuos > 0) {
            $vlr_antigo_conta = '(' . $valor_com_residuos . ')';
            $descricao_link = '';
            $descricao_texto = 'd-none';
            $classe_residuo = '';
          } else {
            $vlr_antigo_conta = '';
            $descricao_link = 'd-none';
            $descricao_texto = '';
            $classe_residuo = 'ocultar';
          }

          $ocultar_cliente = 'ocultar';
          $nome_pessoa = '';
          $telefone_pessoa = '';
          $pix_pessoa = '';
          $tipo_pessoa = 'Pessoa';
          if ($fornecedor != 0 || $funcionario != 0) {
            if ($fornecedor != 0) {
              $tab = 'fornecedores';
              $id_pessoa = $fornecedor;
              $tipo_pessoa = 'Fornecedor';
            }

            if ($funcionario != 0) {
              $tab = 'usuarios';
              $id_pessoa = $funcionario;
              $tipo_pessoa = 'Funcionário';
            }


            //nome pessoa
            $query2 = $pdo->query("SELECT * FROM $tab where id = '$id_pessoa'");
            $res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
            $total_reg2 = @count($res2);
            if ($total_reg2 > 0) {
              $nome_pessoa = $res2[0]['nome'];
              $telefone_pessoa = $res2[0]['telefone'];
              $pix_pessoa = $res2[0]['pix'];
              $ocultar_cliente = '';

            } else {
              $nome_pessoa = '';
              $telefone_pessoa = '';
              $pix_pessoa = '';
            }


          }
          echo <<<HTML

          <!-- CARD 01-->


<div data-splide='{"autoplay":false}' class="splide single-slider slider-no-arrows slider-no-dots" id="user-slider-{$id}">
  <div class="splide__track">
    <div class="splide__list">
      <div class="splide__slide mx-3">
        <div class="d-flex">

          <div><img src="../../painel/images/contas/{$tumb_arquivo}" class="me-3 rounded-circle shadow-l" width="50">
          </div>
          <div
            onclick="mostrar('{$descricao}','{$valorF}','{$nome_pessoa}','{$vencimentoF}','{$data_pgtoF}','{$nome_pgto}','{$nome_frequencia}','{$obs}','{$tumb_arquivo}','{$multaF}','{$jurosF}','{$descontoF}','{$taxaF}','{$subtotalF}','{$nome_usu_lanc}','{$nome_usu_pgto}', '{$pago}', '{$arquivo}', '{$telefone_pessoa}', '{$pix_pessoa}', '{$tipo_pessoa}')">

            <h5 class="mt-0 mb-1"><img src="images/{$classe_pago}" width="12px" style="float:left; margin-right: 2px; margin-top: 3px">{$descricao}</h5>
            <p class="font-10 mt-n2 {$vencida} mb-0">R$ {$valor_finalF} <small><span style="color:red;">{$vlr_antigo_conta}</span></small> </p>
            <p class="font-10 mt-n2 mb-n2">Venc: {$vencimentoF}</p>

                  
          </div>
          <div class="ms-auto"><span class="slider-next "><span class="badge px-2 py-1 {$cor_venc} shadow-bg shadow-bg-s">{$txt_venc}</span></span>
          </div>
        </div>
      </div>
      <div class="splide__slide mx-3">
        <div class="d-flex">
          <div
            onclick="mostrar('{$descricao}','{$valorF}','{$nome_pessoa}','{$vencimentoF}','{$data_pgtoF}','{$nome_pgto}','{$nome_frequencia}','{$obs}','{$tumb_arquivo}','{$multaF}','{$jurosF}','{$descontoF}','{$taxaF}','{$subtotalF}','{$nome_usu_lanc}','{$nome_usu_pgto}', '{$pago}', '{$arquivo}', '{$telefone_pessoa}', '{$pix_pessoa}', '{$tipo_pessoa}')">
           
          </div>
          <div class="ms-auto">
            <a onclick="editar('{$id}','{$descricao}','{$valor}','{$fornecedor}','{$funcionario}','{$vencimento}','{$data_pgto}','{$forma_pgto}','{$frequencia}','{$obs}','{$tumb_arquivo}')"
              href="#" class="icon icon-xs rounded-circle shadow-l bg-twitter"><i class="fa fa-edit text-white"></i></a>
           
            <a onclick="baixar('{$id}', '{$valor}', '{$descricao}', '{$forma_pgto}', '{$taxa_conta}', '{$valor_multa}', '{$valor_juros}')" href="#" class="{$ocultar} icon icon-xs rounded-circle shadow-l bg-whatsapp"><big><i class="bi bi-check2-circle text-white"></i></big></a>

           <a onclick="parcelar('{$id}', '{$valor}', '{$descricao}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-cinza {$ocultar}"><i class="bi bi-calendar-event-fill text-white"></i></a> 

           <a onclick="mostrarResiduos('{$id}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-google {$classe_residuo}"><i class="fa-solid fa-hand-holding-dollar text-white"></i></a>

            <a onclick="arquivo('{$id}', '{$descricao}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-dark"><i class="fa fa-file text-white"></i></a>

            <a onclick="excluir_reg('{$id}', '{$descricao}')" href="#"
              class="icon icon-xs rounded-circle shadow-l bg-google"><i class="bi bi-trash-fill text-white"></i></a>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>


      <div class="divider mt-3 mb-3 "></div>

HTML;

        }

      } else {
        echo 'Nenhum Registro Encontrado!';
      }
      ?>




      <div align="right" style="font-size:13px; margin-top: 10px">
        <span style="margin-right: 10px">Total Pendentes <span style="color:red">R$ <?php echo $total_pendentesF ?>
          </span></span>
        <span>Total Pago <span style="color:green">R$ <?php echo $total_pagoF ?> </span></span>
      </div>



      <form method="post" style="display:none">
        <input type="text" name="pagina" id="input_pagina">
        <input type="text" name="buscar" id="input_buscar">
        <input type="text" name="dataInicial" id="dataInicialPag">
        <input type="text" name="dataFinal" id="dataFinalPag">
        <input type="text" name="pago" value="<?php echo $pago ?>">
        <button type="submit" id="paginacao"></button>
      </form>

    </div>




  </div>


  <!-- PAGINAÇÃO -->
  <nav aria-label="pagination-demo">
    <ul class="pagination pagination- justify-content-center">
      <li class="page-item">
        <a onclick="paginar('<?php echo $pag_anterior ?>', '<?php echo $buscar ?>')"
          class="page-link py-2 rounded-xs color-black bg-transparent bg-theme shadow-xl border-0 <?php echo $pag_inativa_ant ?>"
          href="#" tabindex="-1" aria-disabled="true"><i class="bi bi-chevron-left"></i></a>
      </li>

      <li class="page-item"><a class="page-link py-2 rounded-xs shadow-l border-0 color-dark"
          href="#"><?php echo @$numero_pagina ?> /
          <?php echo @$num_paginas ?></span></a>
      </li>

      <li class="page-item">
        <a onclick="paginar('<?php echo $pag_proxima ?>', '<?php echo $buscar ?>')"
          class="page-link py-2 rounded-xs color-black bg-transparent bg-theme shadow-l border-0 <?php echo $pag_inativa_prox ?>"
          href="#"><i class="bi bi-chevron-right"></i>
        </a>
      </li>
    </ul>
  </nav>



</div>


<div class="fab" style="z-index: 100 !important; margin-bottom: 60px">
  <button id="btn_novo" class="main open-popup bg-highlight" data-bs-toggle="offcanvas" data-bs-target="#popupForm">
    +
  </button>
</div>



<div hidden="hidden" class="fab" style="z-index: 100 !important; margin-bottom: 60px">
  <button id="btn_novo_editar" class="main open-popup bg-highlight" data-bs-toggle="offcanvas"
    data-bs-target="#popupForm">

  </button>
</div>




<!-- MODAL CADASTRO-->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:98%" id="popupForm">
  <div class="content mb-0">

    <div class="d-flex pb-2">
      <div class="align-self-center">
        <h2 align="center" class="mb-n1 font-12 color-highlight font-700 text-uppercase pt-1" id="titulo_inserir">
          INSERIR DADOS</h2>
      </div>
      <div class="align-self-center ms-auto">
        <a onclick="limparCampos()" href="#" data-bs-dismiss="offcanvas" class="icon icon-m"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i></a>
      </div>
    </div>

    <form id="form" method="post" class="demo-animation  m-0" novalidate>

      <div class="form-custom form-label form-icon mb-3">
        <i class="fa-solid fa-pen font-14"></i>
        <input type="text" name="descricao" id="descricao" value="" class="form-control rounded-xs"
          placeholder="Digite a Descrição" required />
        <label class="color-theme form-label-always-active font-10 opacity-50">Descrição</label>
      </div>

      <div class="form-label form-icon mb-3">
        
        <select name="fornecedor" id="fornecedor" value="" class="form-select rounded-xs sel2" aria-label="Floating label select example">
          <option value="0">Selecionar Fornecedor</option>
          <?php
          $query = $pdo->query("SELECT * from fornecedores order by id asc");
          $res = $query->fetchAll(PDO::FETCH_ASSOC);
          $linhas = @count($res);
          if ($linhas > 0) {
            for ($i = 0; $i < $linhas; $i++) {
              echo '<option value="' . $res[$i]['id'] . '">' . $res[$i]['nome'] . '</option>';
            }
          }
          ?>
        </select>
        <label class="olor-theme form-label-always-active font-10 opacity-50" style="margin-top: 120px">Fornecedor</label>
      </div>


      <div class=" form-label mb-3">
        <select name="funcionario" id="funcionario" value="" class="form-select rounded-xs sel3" aria-label="Floating label select example">
          <option value="0">Selecionar Funcionário</option>
          <?php
          $query = $pdo->query("SELECT * from usuarios where nivel != 'Administrador' and nivel != 'Cliente' order by id asc");
          $res = $query->fetchAll(PDO::FETCH_ASSOC);
          $linhas = @count($res);
          if ($linhas > 0) {
            for ($i = 0; $i < $linhas; $i++) {
              echo '<option value="' . $res[$i]['id'] . '">' . $res[$i]['nome'] . '</option>';
            }
          }
          ?>
        </select>
        <label class="olor-theme form-label-always-active font-10 opacity-50" style="margin-top: 192px; margin-left: -2px !important">Funcionário</label>
      </div>




      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-14"></i>
            <input type="text" name="valor" id="valor" value="" class="form-control rounded-xs" placeholder="R$ 0,00" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Valor</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-13"></i>
            <select name="forma_pgto" id="forma_pgto" value="" class="form-select rounded-xs"
              aria-label="Floating label select example">
              <?php
              $query = $pdo->query("SELECT * from formas_pgto order by id asc");
              $res = $query->fetchAll(PDO::FETCH_ASSOC);
              $linhas = @count($res);
              if ($linhas > 0) {
                for ($i = 0; $i < $linhas; $i++) {
                  echo '<option value="' . $res[$i]['id'] . '">' . $res[$i]['nome'] . '</option>';
                }
              } else {
                echo '<option value="0">Cadastre uma Forma de Pagamento</option>';
              }
              ?>
            </select>
            <label class="olor-theme form-label-always-active font-10 opacity-50">Forma PGTO</label>
          </div>
        </div>

      </div>




      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <input type="date" name="vencimento" id="vencimento" value="<?php echo $data_hoje ?>" class=" rounded-xs"
              style="width: 170px !important; background: #fff" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Vencimento</label>
          </div>

        </div>

        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <input type="date" name="data_pgto" id="data_pgto" value="" class=" rounded-xs"
              style="width: 170px !important; background: #fff" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Pago em</label>
          </div>
        </div>
      </div>





      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-blockquote-left font-13"></i>
        <select name="frequencia" id="frequencia" value="" class="form-select rounded-xs"
          aria-label="Floating label select example">
          <?php
          $query = $pdo->query("SELECT * from frequencias order by id asc");
          $res = $query->fetchAll(PDO::FETCH_ASSOC);
          $linhas = @count($res);
          if ($linhas > 0) {
            for ($i = 0; $i < $linhas; $i++) {
              echo '<option value="' . $res[$i]['dias'] . '">' . $res[$i]['frequencia'] . '</option>';
            }
          } else {
            echo '<option value="0">Cadastre uma Forma de Pagamento</option>';
          }
          ?>
        </select>
        <label class="olor-theme form-label-always-active font-10 opacity-50">Frequência</label>
      </div>





      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-card-list font-16"></i>
        <input type="text" name="obs" id="obs" value="" class="form-control rounded-xs" placeholder="Observação" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Observações</label>
      </div>


      <div class="form_row" align="center" onclick="foto.click()">
        <img src="images/sem-foto.png" width="100px" id="target"><br>
        <img src="images/icone-arquivo.png" width="100px" style="margin-top: -12px">
      </div>
      <input onchange="carregarImg()" type="file" name="foto" id="foto" hidden="hidden">




      <button name="btn_salvar" id="btn_salvar"
        class="btn btn-full gradient-green rounded-xs text-uppercase font-700 w-100 btn-s mt-4 mb-3"
        type="submit">Salvar</button>

      <div align="center" style="display:none" id="img_loader"><img src="images/loader.gif"></div>

      <input type="hidden" name="id" id="id">
    </form>

  </div>
</div>





<!--BOTÃO PARA CHAMAR A MODAL MOSTRAR -->
<a style="display:none" href="#" data-bs-toggle="offcanvas" data-bs-target="#menu-share-mostrar" class="list-group-item"
  id="btn_mostrar">
</a>

<!-- MODAL MOSTRAR -->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:98%" id="menu-share-mostrar">
  <div class="content ">
    <div class="d-flex pb-2">

      <div class="align-self-center">
        <h1 class="font-14 color-highlight font-700 text-uppercase" id="titulo_dados"></h1>
      </div>

      <div class="align-self-center ms-auto">
        <a href="#" data-bs-dismiss="offcanvas" class="icon icon-m"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i></a>
      </div>
    </div>

    <div class="card overflow-visible">
      <div class="content mb-1">

        <div class="table-responsive">


          <table class="table color-theme mb-4">

            <tbody>
              <tr class="border-fade-blue">
                <td class="color-highlight">Valor:</td>
                <td id="valor_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Pessoa:</td>
                <td id="cliente_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Vencimento:</td>
                <td id="vencimento_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Data PGTO:</td>
                <td id="data_pgto_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Tipo PGTO:</td>
                <td id="nome_pgto_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Frequência:</td>
                <td id="frequencia_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Multa:</td>
                <td id="multa_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Júros:</td>
                <td id="juros_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Desconto:</td>
                <td id="desconto_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Taxa:</td>
                <td id="taxa_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Total:</td>
                <td id="total_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Lançador Por:</td>
                <td id="usu_lanc_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Pago Por:</td>
                <td id="usu_pgto_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Pago:</td>
                <td id="pago_dados"></td>
              </tr>




            </tbody>

          </table>
          <div class="splide__slide">
            <div align="center">
              <img src="images/sem-foto-perfil.jpg" class="me-3 rounded-circle" width="100px" id="target_link_dados">
            </div>
          </div>



        </div>

      </div>
    </div>
  </div>
</div>






<!-- MODAL EXCLUIR-->

<a hidden="hidden" href="#" data-bs-toggle="offcanvas" data-bs-target="#menu-excluir" class="list-group-item"
  id="btn_excluir"></a>

<div class="offcanvas offcanvas-modal rounded-m offcanvas-detached bg-theme gradient-red" style="width:340px"
  id="menu-excluir">
  <div class="gradient-red px-3 py-3">
    <div class="d-flex mt-1">
      <div class="align-self-center">
        <i class="bi bi-x-circle-fill font-22 pe-2 scale-box color-white"></i>
      </div>
      <div class="align-self-center">
        <h1 class="font-800 color-white mb-0">ATENÇÃO!!!</h1>
      </div>
    </div>
    <p class="color-white opacity-60 pt-2">
      Esta ação é irreversível. Deseja realmente excluir permanentemente este item?
    </p>
    <div class="row">
      <div class="col-6">
        <a href="#" type="button" data-bs-dismiss="offcanvas"
          class="default-link btn btn-full btn-s gradient-white color-black">Não</a>
      </div>
      <div class="col-6">
        <a href="#" type="button" data-bs-dismiss="offcanvas"
          class="default-link btn btn-full btn-s gradient-green color-black" onclick="excluir()">Sim</a>
      </div>
    </div>
    <input type="hidden" id="id_excluir">

  </div>
</div>




<!--BOTÃO PARA CHAMAR A MODAL ARQUIVOS -->
<a style="display:none" href="#" data-bs-toggle="offcanvas" data-bs-target="#menu-share-arquivos"
  class="list-group-item" id="btn_arquivos" data-bs-target="#staticBackdrop">
</a>

<!-- MODAL ARQUIVOS -->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:50%;" id="menu-share-arquivos">
  <div class="content ">
    <div class="d-flex pb-0">
      <div class="align-self-center">
        <h1 class="font-14 color-highlight font-700 text-uppercase" id="titulo_arquivo"></h1>
      </div>
      <div class="align-self-center ms-auto">
        <a href="#" data-bs-dismiss="offcanvas" class="icon icon-m"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i></a>
      </div>
    </div>

    <div class="card overflow-visible rounded-xs">
      <div class="content mb-1">
        <div class="table-responsive">
          <table class="table color-theme mb-4">

            <form id="form_arquivos" method="post" style="padding-bottom: 17px; border:1px solid #bdbbbb">

              <div align="center" onclick="arquivo_conta.click()" style="padding-top: 10px; padding-bottom: 10px">
                <img src="images/sem-foto.png" width="85px" id="target-arquivos"><br>
                <img src="images/icone-arquivo.png" width="85px" style="margin-top: -12px">
              </div>
              <input onchange="carregarImgArquivos()" type="file" name="arquivo_conta" id="arquivo_conta"
                hidden="hidden">


              <div class="form-custom form-label form-icon mb-3">
                <i class="bi bi-file-earmark-arrow-up-fill font-14"></i>
                <input type="text" name="nome-arq" id="nome-arq" class="form-control rounded-xs"
                  placeholder="Nome Arquivo" required />
              </div>

              <button name="btn_salvar_arquivo" id="btn_salvar_arquivo"
                class="btn btn-full gradient-green rounded-xs text-uppercase w-100 btn-s mt-2"
                type="submit">Salva</button>

              <input type="hidden" name="id-arquivo" id="id-arquivo">


            </form>

            <div id="listar-arquivos"></div>
          </table>
        </div>
      </div>
    </div>



  </div>
</div>





<!-- MODAL EXCLUIR ARQUIVOS -->

<a hidden="hidden" href="#" data-bs-toggle="offcanvas" data-bs-target="#menu-excluir-arquivo" class="list-group-item"
  id="btn_excluir_arquivo"></a>

<div class="offcanvas offcanvas-modal rounded-m offcanvas-detached bg-theme gradient-red" style="width:340px"
  id="menu-excluir-arquivo">
  <div class="gradient-red px-3 py-3">
    <div class="align-self-center">
      <h2 class="font-800 color-white mb-0" id="nome_excluir_arquivo"></h2>
    </div>
    <div class="d-flex mt-1">
      <div class="align-self-center">
        <i class="bi bi-x-circle-fill font-22 pe-2 scale-box color-white"></i>
      </div>
      <div class="align-self-center">
        <h1 class="font-800 color-white mb-0">ATENÇÃO!!!</h1>
      </div>
    </div>
    <p class="color-white opacity-60 pt-2">
      Esta ação é irreversível. Deseja realmente excluir permanentemente este item?
    </p>
    <div class="row">
      <div class="col-6">
        <a href="#" type="button" data-bs-dismiss="offcanvas"
          class="default-link btn btn-full btn-s gradient-white color-black">Não</a>
      </div>
      <div class="col-6">
        <a href="#" type="button" data-bs-dismiss="offcanvas"
          class="default-link btn btn-full btn-s gradient-green color-black" onclick="exclArquivo()">Sim</a>
      </div>
    </div>
    <input type="hidden" id="id_excluir_arquivo">

  </div>
</div>



<!--BOTÃO PARA CHAMAR A MODAL PARCELAR -->
<a style="display:none" href="#" data-bs-toggle="offcanvas" data-bs-target="#menu-share-parcelar"
  class="list-group-item" id="btn_parcelar" data-bs-target="#staticBackdrop">
</a>

<!-- MODAL PARCELAR -->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:45%;" id="menu-share-parcelar">
  <div class="content ">
    <div class="d-flex pb-0">
      <div class="align-self-center">
        <h1 class="font-14 color-highlight font-700 text-uppercase" id="titulo_parcelar"></h1>
      </div>
      <div class="align-self-center ms-auto">
        <a href="#" data-bs-dismiss="offcanvas" class="icon icon-m"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i></a>
      </div>
    </div>

    <div class="card overflow-visible rounded-xs">
      <div class="content mb-1">
        <div class="table-responsive">
          <table class="table color-theme mb-4">

            <form id="form_parcelar" method="post" style="padding-bottom: 17px; border:1px solid #bdbbbb">



              <div class="row mt-2">
                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="valor-parcelar" id="valor-parcelar" value=""
                      class="form-control rounded-xs" required />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Valor</label>
                  </div>

                </div>

                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="qtd-parcelar" id="qtd-parcelar" value="" class="form-control rounded-xs" />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Parcelas</label>
                  </div>
                </div>
              </div>


              <div class="form-custom form-label form-icon mb-3">
                <i class="bi bi-blockquote-left font-13"></i>
                <select name="frequencia" id="frequencia-parcelar" value="" class="form-select rounded-xs"
                  aria-label="Floating label select example">
                  <?php
                  $query = $pdo->query("SELECT * from frequencias order by id asc");
                  $res = $query->fetchAll(PDO::FETCH_ASSOC);
                  $linhas = @count($res);
                  if ($linhas > 0) {
                    for ($i = 0; $i < $linhas; $i++) {
                      echo '<option value="' . $res[$i]['dias'] . '">' . $res[$i]['frequencia'] . '</option>';
                    }
                  } else {
                    echo '<option value="0">Cadastre uma Forma de Pagamento</option>';
                  }
                  ?>
                </select>
                <label class="olor-theme form-label-always-active font-10 opacity-50">Frequência</label>
              </div>



              <button name="btn_salvar_parcelar" id="btn_salvar_parcelar"
                class="btn btn-full gradient-green rounded-xs text-uppercase font-700 w-100 btn-s mt-4 mb-3"
                type="submit">Parcelar</button>

              <input type="hidden" name="id-parcelar" id="id-parcelar">
              <input type="hidden" name="nome-parcelar" id="nome-input-parcelar">


            </form>

          </table>
        </div>
      </div>
    </div>

  </div>
</div>


<!--BOTÃO PARA CHAMAR A MODAL BAIXAR -->
<a style="display:none" href="#" data-bs-toggle="offcanvas" data-bs-target="#menu-share-baixar" class="list-group-item"
  id="btn_baixar" data-bs-target="#staticBackdrop">
</a>

<!-- MODAL BAIXAR -->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:66%;" id="menu-share-baixar">
  <div class="content ">
    <div class="d-flex pb-0">
      <div class="align-self-center">
        <h1 class="font-14 color-highlight font-700 text-uppercase" id="titulo_baixar"></h1>
      </div>
      <div class="align-self-center ms-auto">
        <a href="#" data-bs-dismiss="offcanvas" class="icon icon-m"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i></a>
      </div>
    </div>

    <div class="card overflow-visible rounded-xs">
      <div class="content mb-1">
        <div class="table-responsive">
          <table class="table color-theme mb-4">

            <form id="form_baixar" method="post" style="padding-bottom: 17px; border:1px solid #bdbbbb">



              <div class="row mt-2">
                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="valor-baixar" id="valor-baixar" value="" class="form-control rounded-xs"
                      onkeyup="totalizar()" required />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Valor</label>
                  </div>

                </div>
                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-blockquote-left font-13"></i>
                    <select name="saida-baixar" id="saida-baixar" value="" class="form-select rounded-xs" required
                      onchange="calcularTaxa()" aria-label="Floating label select example">
                      <?php
                      $query = $pdo->query("SELECT * FROM formas_pgto order by id asc");
                      $res = $query->fetchAll(PDO::FETCH_ASSOC);
                      for ($i = 0; $i < @count($res); $i++) {
                        foreach ($res[$i] as $key => $value) {
                        }

                        ?>
                        <option value="<?php echo $res[$i]['id'] ?>"><?php echo $res[$i]['nome'] ?></option>

                      <?php } ?>
                    </select>
                    <label class="olor-theme form-label-always-active font-10 opacity-50">Frequência</label>
                  </div>
                </div>
              </div>



              <div class="row mt-2">
                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="valor-multa" id="valor-multa" class="form-control rounded-xs"
                      onkeyup="totalizar()" placeholder="Ex 15.00" value="0" />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Multa</label>
                  </div>

                </div>
                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="valor-juros" id="valor-juros" class="form-control rounded-xs"
                      onkeyup="totalizar()" placeholder="Ex 0.15" value="0" />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Júros</label>
                  </div>
                </div>
              </div>


              <div class="row mt-2">
                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="valor-desconto" id="valor-desconto" onkeyup="totalizar()"
                      placeholder="Ex 15.00" value="0" class="form-control rounded-xs" />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Desconto</label>
                  </div>

                </div>
                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="valor-taxa" id="valor-taxa" onkeyup="totalizar()" placeholder="" value=""
                      class="form-control rounded-xs" />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Taxa PGTO</label>
                  </div>
                </div>
              </div>


              <div class="row mt-2">
                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input onkeyup="totalizar()" type="date" name="data-baixar" id="data-baixar"
                      value="<?php echo $data_atual ?>" class="form-control rounded-xs" />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Data Baixa</label>
                  </div>

                </div>
                <div class="col-6">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input onkeyup="totalizar()" type="text" name="subtotal" id="subtotal"
                      class="form-control rounded-xs" readonly />
                    <label class="color-theme form-label-always-active font-10 opacity-50">SubTotal</label>
                  </div>
                </div>
              </div>





              <button name="btn_salvar_baixar" id="btn_salvar_baixar"
                class="btn btn-full gradient-green rounded-xs text-uppercase font-700 w-100 btn-s mt-4 mb-3"
                type="submit">Baixar</button>

              <input type="hidden" name="id-baixar" id="id-baixar">


            </form>

          </table>
        </div>
      </div>
    </div>



  </div>
</div>







<!--BOTÃO PARA CHAMAR A MODAL PARCELAR -->
<a style="display:none" href="#" data-bs-toggle="offcanvas" data-bs-target="#menu-share-residuos"
  class="list-group-item" id="btn_residuos" data-bs-target="#staticBackdrop">
</a>

<!-- MODAL PARCELAR -->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:35%;" id="menu-share-residuos">
  <div class="content ">
    <div class="d-flex pb-0">
      <div class="align-self-center">
        <h1 class="font-14 color-highlight font-700 text-uppercase" id="">Resíduos da Conta</h1>
      </div>
      <div class="align-self-center ms-auto">
        <a href="#" data-bs-dismiss="offcanvas" class="icon icon-m"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i></a>
      </div>
    </div>

    <div class="card overflow-visible rounded-xs">
      <div class="content mb-1">
        <div class="table-responsive">
          <table class="table color-theme mb-4">

            <div method="post"
              style="background:#fff !important; padding-bottom: 17px; padding:10px; border:1px solid #bdbbbb"
              id="listar-residuos">


            </div>

          </table>
        </div>
      </div>
    </div>

  </div>
</div>




<script type="text/javascript">var pag = "<?= $pag ?>"</script>




<script type="text/javascript">
  function carregarImg() {
    var target = document.getElementById('target');
    var file = document.querySelector("#foto").files[0];

    var arquivo = file['name'];
    resultado = arquivo.split(".", 2);

    if (resultado[1] === 'pdf') {
      $('#target').attr('src', "images/pdf.png");
      return;
    }

    if (resultado[1] === 'rar' || resultado[1] === 'zip') {
      $('#target').attr('src', "images/rar.png");
      return;
    }

    if (resultado[1] === 'doc' || resultado[1] === 'docx' || resultado[1] === 'txt') {
      $('#target').attr('src', "images/word.png");
      return;
    }


    if (resultado[1] === 'xlsx' || resultado[1] === 'xlsm' || resultado[1] === 'xls') {
      $('#target').attr('src', "images/excel.png");
      return;
    }


    if (resultado[1] === 'xml') {
      $('#target').attr('src', "images/xml.png");
      return;
    }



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
  function editar(id, descricao, valor, fornecedor, funcionario, vencimento, data_pgto, forma_pgto, frequencia, obs, arquivo) {
    $('#mensagem').text('');
    $('#titulo_inserir').text('EDITAR REGISTRO');

    $('#id').val(id);
    $('#descricao').val(descricao);
    $('#valor').val(valor);
    $('#fornecedor').val(fornecedor).change();
    $('#funcionario').val(funcionario).change();
    $('#vencimento').val(vencimento);
    $('#data_pgto').val(data_pgto);
    $('#forma_pgto').val(forma_pgto).change();
    $('#frequencia').val(frequencia).change();
    $('#obs').val(obs);

    $('#foto').val('');
    $('#target').attr('src', '../../painel/images/contas/' + arquivo);


    $('#btn_novo_editar').click();
  }



</script>



<script type="text/javascript">



  function mostrar(descricao, valor, pessoa, vencimento, data_pgto, nome_pgto, frequencia, obs, arquivo, multa, juros, desconto, taxa, total, usu_lanc, usu_pgto, pago, arq, telefone, pix, tipo_pessoa) {

    const botao = document.getElementById('btn_mostrar');


    if (data_pgto == "") {
      data_pgto = 'Pendente';
    }

    if (pessoa == "") {
      pessoa = "Sem Registro";
      $('#dados_pessoa').hide();
    } else {
      $('#dados_pessoa').show();
    }

    if (telefone == "") {
      telefone = "Sem Registro";
    }

    if (pix == "") {
      pix = "Sem Registro";
    }

    $('#titulo_dados').text(descricao);
    $('#valor_dados').text(valor);
    $('#cliente_dados').text(pessoa);
    $('#vencimento_dados').text(vencimento);
    $('#data_pgto_dados').text(data_pgto);
    $('#nome_pgto_dados').text(nome_pgto);
    $('#frequencia_dados').text(frequencia);
    $('#obs_dados').text(obs);

    $('#multa_dados').text(multa);
    $('#juros_dados').text(juros);
    $('#desconto_dados').text(desconto);
    $('#taxa_dados').text(taxa);
    $('#total_dados').text(total);
    $('#usu_lanc_dados').text(usu_lanc);
    $('#usu_pgto_dados').text(usu_pgto);
    $('#telefone_dados').text(telefone);
    $('#pix_dados').text(pix);
    $('#tipo_pessoa').text(tipo_pessoa);

    $('#pago_dados').text(pago);
    $('#target_dados').attr("src", "../../painel/iimages/contas/" + arquivo);
    $('#target_link_dados').attr("href", "../../painel/iimages/contas/" + arq);


    botao.click();
  }


  function limparCampos() {
    $('#descricao').val('');
    $('#valor').val('');
    $('#vencimento').val("<?= $data_atual ?>");
    $('#data_pgto').val('');
    $('#obs').val('');
    $('#arquivo').val('');
    $('#fornecedor').val(0).change();
    $('#funcionario').val(0).change();
    $('#foto').val('');

    $('#target').attr("src", "images/contas/sem-foto.png");
  }





  function paginar(pag, busca) {
    $('#dataInicialPag').val($('#dataInicial').val());
    $('#dataFinalPag').val($('#dataFinal').val());

    $('#input_pagina').val(pag);
    $('#input_buscar').val(busca);
    $('#paginacao').click();
  }




  function buscar(filtro) {
    $('#pago').val(filtro);
    $('#btn_filtrar').click();
  }



  function parcelar(id, valor, nome) {

    const botao = document.getElementById('btn_parcelar');

    $('#id-parcelar').val(id);
    $('#valor-parcelar').val(valor);
    $('#qtd-parcelar').val('');
    $('#titulo_parcelar').text(nome);
    $('#nome-input-parcelar').val(nome);

    botao.click();

  }


  function totalizar() {
    valor = $('#valor-baixar').val();
    desconto = $('#valor-desconto').val();
    juros = $('#valor-juros').val();
    multa = $('#valor-multa').val();
    taxa = $('#valor-taxa').val();

    valor = valor.replace(",", ".");
    desconto = desconto.replace(",", ".");
    juros = juros.replace(",", ".");
    multa = multa.replace(",", ".");
    taxa = taxa.replace(",", ".");

    if (valor == "") {
      valor = 0;
    }

    if (desconto == "") {
      desconto = 0;
    }

    if (juros == "") {
      juros = 0;
    }

    if (multa == "") {
      multa = 0;
    }

    if (taxa == "") {
      taxa = 0;
    }

    subtotal = parseFloat(valor) + parseFloat(juros) + parseFloat(taxa) + parseFloat(multa) - parseFloat(desconto);


    console.log(subtotal)

    $('#subtotal').val(subtotal);

  }

  function calcularTaxa() {
    pgto = $('#saida-baixar').val();
    valor = $('#valor-baixar').val();
    $.ajax({
      url: 'paginas/' + pag + "/calcular_taxa.php",
      method: 'POST',
      data: { valor, pgto },
      dataType: "html",

      success: function (result) {
        $('#valor-taxa').val(result);
        totalizar();
      }
    });


  }


  function valorBaixar() {
    var ids = $('#ids').val();

    $.ajax({
      url: 'paginas/' + pag + "/valor_baixar.php",
      method: 'POST',
      data: { ids },
      dataType: "html",

      success: function (result) {
        $("#total_contas").html(result);

      }
    });
  }

</script>






<script type="text/javascript">
  function baixar(id, valor, descricao, pgto, taxa, multa, juros) {

    const botao = document.getElementById('btn_baixar');

    $('#id-baixar').val(id);
    $('#titulo_baixar').text(descricao);
    $('#valor-baixar').val(valor);
    $('#saida-baixar').val(pgto).change();
    $('#subtotal').val(valor);


    $('#valor-juros').val(juros);
    $('#valor-desconto').val('');
    $('#valor-multa').val(multa);
    $('#valor-taxa').val(taxa);

    totalizar()

    botao.click();

  }


  function mostrarResiduos(id) {



    $.ajax({
      url: 'paginas/' + pag + "/listar-residuos.php",
      method: 'POST',
      data: { id },
      dataType: "html",

      success: function (result) {
        $("#listar-residuos").html(result);
      }
    });

    const botao = document.getElementById('btn_residuos');
    botao.click();



  }


</script>