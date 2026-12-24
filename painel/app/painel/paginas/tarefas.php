<?php
require_once("cabecalho.php");
require_once("rodape.php");
@session_start();
$id_usuario = @$_SESSION['id'];


$pag = 'tarefas';
$itens_pag = 10;

if (@$tarefas == 'ocultar') {
  echo "<script>window.location='index'</script>";
  exit();
}

$checked_atrasadas = '';
$checked_agendadas = '';
$checked_hoje = '';

if (@$_POST['pago'] == "Atrasadas") {
  $checked_atrasadas = 'true';
} else if (@$_POST['pago'] == "Agendada") {
  $checked_agendadas = 'true';
} else if (@$_POST['pago'] == "Hoje") {
  $checked_hoje = 'true';
}

$filtro_tarefas = @$_POST['pago'];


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


if ($dataInicial == "") {
  $dataInicial = $data_hoje;
}

if ($dataFinal == "") {
  $dataFinal = $data_hoje;
}

$usuario = @$_POST['usuario'];
if ($usuario == "") {
  $usuario = $id_usuario;
}

$query = $pdo->query("SELECT * from $pag where usuario = '$usuario' and status = 'Agendada' and data <= curDate() and hora < curTime() order by id desc");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$tarefas_atrasadas = @count($res);

$query = $pdo->query("SELECT * from $pag where usuario = '$usuario' and status = 'Agendada' order by id desc");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_tarefas = @count($res);


$query = $pdo->query("SELECT * from $pag where usuario = '$usuario' and status = 'Agendada' and data = '$data_hoje' order by id desc");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$agendadas_hoje = @count($res);

//totalizar páginas
if ($filtro_tarefas == 'Atrasadas') {
  $query2 = $pdo->query("SELECT * from $pag where usuario = '$usuario' and status = 'Agendada' and data <= curDate() and hora < curTime() order by id desc");
} else if ($filtro_tarefas == 'Agendada') {
  $query2 = $pdo->query("SELECT * from $pag where usuario = '$usuario' and status = 'Agendada' order by id desc");
} else if ($filtro_tarefas == 'Hoje') {
  $query2 = $pdo->query("SELECT * from $pag where usuario = '$usuario' and status = 'Agendada' and data = '$data_hoje' order by id desc");
} else {
  $query2 = $pdo->query("SELECT * from $pag where data >= '$dataInicial' and data <= '$dataFinal' and usuario = '$usuario' order by id desc");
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

  <div class="loginform" style="margin-top: 10px">
    <!-- BARRA DE PESQUISA-->
    <form method="post">
      <div style="margin-top: -15px; margin-bottom: 40px; padding: 15px">
        <input type="date" name="dataInicial" id="dataInicial" class="round-small form-control rounded-xs"
          value="<?php echo $dataInicial ?>" onchange="buscar('')" style="width:42%; float:left; padding: 10px" />
        <img src="images/icons/black/icone_datas4.png" style="float:left; width:13%">
        <input type="date" name="dataFinal" id="dataFinal" class="round-small form-control rounded-xs"
          value="<?php echo $dataFinal ?>" onchange="buscar('')" style="width:42%; float:right; padding: 10px" />
      </div>

      <div class="content" id="pages_maincontent">
        <div class="form-label mb-3 <?php echo @$lancar_tarefas ?>">
          <select name="usuario" id="usuario" value="" class="form-select rounded-xs sel_nulo"
            aria-label="Floating label select example">
            <option value="0">Selecionar Usuário</option>
            <?php
            if ($nivel_usuario == 'Administrador' || $lancar_tarefas == '') {
              $query = $pdo->query("SELECT * FROM usuarios where nivel != 'Cliente' order by nome asc");
            } else {
              $query = $pdo->query("SELECT * FROM usuarios where id = '$id_usuario' ");
            }

            $res = $query->fetchAll(PDO::FETCH_ASSOC);
            for ($i = 0; $i < @count($res); $i++) {
              foreach ($res[$i] as $key => $value) {
              }
              ?>

              <option value="<?php echo $res[$i]['id'] ?>" <?php if ($res[$i]['id'] == $usuario) { ?> selected <?php } ?>>
                <?php echo $res[$i]['nome'] ?>
              </option>



            <?php } ?>
          </select>
        </div>
      </div>

      <div class="">
        <div class="content">
          <div class="tabs tabs-pill" id="tab-group-2">
            <div class="tab-controls rounded-m p-1">
              <a class="font-12 rounded-m tabradio" data-bs-toggle="collapse" href="#tab-4"
                aria-expanded="<?php echo $checked_atrasadas ?>" name="tabs" id="tabone"
                onclick="buscar('Atrasadas')">Atrasadas <span
                  style="color:red">(<?php echo $tarefas_atrasadas ?>)</span></label>
              </a>
              <a class="font-12 rounded-m tabradio" data-bs-toggle="collapse" href="#tab-5"
                aria-expanded="<?php echo $checked_agendadas ?>" name="tabs" id="tabtwo"
                onclick="buscar('Agendada')">Pendentes <span
                  style="color:#7a0c0c">(<?php echo $total_tarefas ?>)</span></label>
              </a>
              <a class="font-12 rounded-m tabradio" data-bs-toggle="collapse" href="#tab-x"
                aria-expanded="<?php echo $checked_hoje ?>" name="tabs" id="tabthree" onclick="buscar('Hoje')">Pendentes
                Hoje <span style="color:blue">(<?php echo $agendadas_hoje ?>)</span></label>
              </a>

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
  </div>




  <div class="card card-style">
    <div class="content">
      <?php
      if ($filtro_tarefas == 'Atrasadas') {
        $query = $pdo->query("SELECT * from tarefas where usuario = '$usuario' and status = 'Agendada' and data <= curDate() and hora < curTime() order by id desc LIMIT $limite, $itens_pag");
      } else if ($filtro_tarefas == 'Agendada') {
        $query = $pdo->query("SELECT * from tarefas where usuario = '$usuario' and status = 'Agendada' order by id desc LIMIT $limite, $itens_pag");
      } else if ($filtro_tarefas == 'Hoje') {
        $query = $pdo->query("SELECT * from tarefas where usuario = '$usuario' and status = 'Agendada' and data = '$data_hoje' order by id desc LIMIT $limite, $itens_pag");
      } else {
        $query = $pdo->query("SELECT * from tarefas where data >= '$dataInicial' and data <= '$dataFinal' and usuario = '$usuario' order by id desc LIMIT $limite, $itens_pag");
      }



      $res = $query->fetchAll(PDO::FETCH_ASSOC);
      $linhas = @count($res);
      if ($linhas > 0) {
        for ($i = 0; $i < $linhas; $i++) {

          $id = $res[$i]['id'];
          $usuario = $res[$i]['usuario'];
          $usuario_lanc = $res[$i]['usuario_lanc'];
          $data = $res[$i]['data'];
          $hora = $res[$i]['hora'];
          $descricao = $res[$i]['descricao'];
          $status = $res[$i]['status'];
          $hora_mensagem = $res[$i]['hora_mensagem'];
          $prioridade = $res[$i]['prioridade'];

          if ($status == 'Agendada') {
            $bg_card = 'bg-red';
            $ocultar_itens = '';
            $img = 'vermelho.jpg';
            $class_span = 'red';
          } else {
            $bg_card = 'bg-success';
            $ocultar_itens = 'ocultar';
            $img = 'verde.jpg';
            $class_span = 'green';
          }

          if ($prioridade == 'Baixa') {
            $classe_pri = 'gradient-green';
          } else if ($prioridade == 'Média') {
            $classe_pri = 'gradient-blue';
          } else {
            $classe_pri = 'gradient-red';
          }


          $dataF = implode('/', array_reverse(@explode('-', $data)));
          $horaF = date("H:i", @strtotime($hora));

          $descricaoF = mb_strimwidth($descricao, 0, 70, "...");
          echo <<<HTML

          <!-- CARD 01-->


<div data-splide='{"autoplay":false}' class="splide single-slider slider-no-arrows slider-no-dots" id="user-slider-{$id}">
  <div class="splide__track">
    <div class="splide__list">
      <div class="splide__slide mx-3">
        <div class="d-flex">

          <div>
                  <h5 class="mt-0 mb-1">{$descricaoF}</h5>
                  <p class="font-12 mt-n2 color-blue-dark mb-0"> {$dataF} / {$horaF}</p>
                  <span class="badge px-2 py-1 {$classe_pri} shadow-bg shadow-bg-s">{$prioridade}</span> <span style="color:{$class_span}">({$status})</span>
                </div>
          <div class="ms-auto"><span class="slider-next badge bg-blue-dark mt-4 p-2 font-8">EDITAR</span>
          </div>
        </div>
      </div>
      <div class="splide__slide mx-3">
        <div class="d-flex">
          <div>
              <h5 class="mt-0 mb-1">{$descricaoF}</h5>
                  <p class="font-12 mt-n2 color-blue-dark mb-0"> {$dataF} / {$horaF}</p>
                  <span class="badge px-2 py-1 {$classe_pri} shadow-bg shadow-bg-s">{$prioridade} </span> <span style="color:{$class_span}">({$status})</span>
          </div>
          <div class="ms-auto mt-2">
            <a onclick="editar('{$id}','{$usuario}','{$data}','{$hora}','{$hora_mensagem}','{$descricao}','{$prioridade}')"
              href="#" class="icon icon-xs rounded-circle shadow-l bg-twitter"><i class="fa fa-edit text-white"></i></a>
           
            <a onclick="concluir_reg('{$id}', '{$descricaoF}')" href="#" class="{$ocultar_itens} icon icon-xs rounded-circle shadow-l bg-whatsapp"><big><i class="bi bi-check2-circle text-white"></i></big></a>



            <a onclick="excluir_reg('{$id}', '{$descricaoF}')" href="#"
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


  <form method="post" style="display:none">
    <input type="text" name="pagina" id="input_pagina">
    <input type="text" name="buscar" id="input_buscar">
    <input type="text" name="dataInicial" id="dataInicialPag">
    <input type="text" name="dataFinal" id="dataFinalPag">
    <input type="text" name="pago" value="<?php echo $pago ?>">
    <input type="text" name="usuario" id="usuario_pagina">
    <button type="submit" id="paginacao"></button>
  </form>



</div>


<div class="fab" style="z-index: 100 !important; margin-bottom: 60px">
  <button onclick="limparCampos()" id="btn_novo" class="main open-popup bg-highlight" data-bs-toggle="offcanvas"
    data-bs-target="#popupForm">
    +
  </button>
</div>



<div hidden="hidden" class="fab" style="z-index: 100 !important; margin-bottom: 60px">
  <button id="btn_novo_editar" class="main open-popup bg-highlight" data-bs-toggle="offcanvas"
    data-bs-target="#popupForm">

  </button>
</div>




<!-- MODAL CADASTRO-->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:45%" id="popupForm">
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

      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-14"></i>
            <input type="time" id="hora" name="hora" value="" class="form-control rounded-xs" required />
            <label class="color-theme form-label-always-active font-10 opacity-50">Hora</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-14"></i>
            <input type="time" id="hora_alerta" name="hora_alerta" value="" class="form-control rounded-xs" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Hora Alerta</label>
          </div>
        </div>

      </div>




      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <input type="date" id="data_tarefa" name="data" value="<?php echo $data_atual ?>" class=" rounded-xs"
              style="width: 170px !important; background: #fff" required />
            <label class="color-theme form-label-always-active font-10 opacity-50">Data</label>
          </div>

        </div>

        <div class="col-6">

          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-blockquote-left font-13"></i>
            <select id="prioridade" name="prioridade" value="" class="form-select rounded-xs"
              aria-label="Floating label select example">
              <option value="Baixa">Baixa</option>
              <option value="Média">Média</option>
              <option value="Alta">Alta</option>
            </select>
            <label class="olor-theme form-label-always-active font-10 opacity-50">Prioridade</label>
          </div>
        </div>
      </div>




      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-card-list font-16"></i>
        <input type="text" name="descricao" id="descricao" value="" class="form-control rounded-xs"
          placeholder="Descrição da Tarefa" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Descrição</label>
      </div>




      <button name="btn_salvar" id="btn_salvar"
        class="btn btn-full gradient-green rounded-xs text-uppercase font-700 w-100 btn-s mt-4 mb-3"
        type="submit">Salvar</button>

      <div align="center" style="display:none" id="img_loader"><img src="images/loader.gif"></div>

      <input type="hidden" name="id" id="id">
      <input type="hidden" id="usuario_tarefa" name="usuario_tarefa" value="<?php echo $usuario ?>">
    </form>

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





<!-- MODAL CONCLUIR-->
<a hidden="hidden" href="#" data-bs-toggle="offcanvas" data-bs-target="#menu-share-baixar" class="list-group-item"
  id="btn_concluir"></a>

<div class="offcanvas offcanvas-modal rounded-m offcanvas-detached bg-theme gradient-red" style="width:340px"
  id="menu-share-baixar">
  <div class="gradient-blue px-3 py-3">
    <div class="d-flex mt-1">
      <div class="align-self-center">
        <i class="bi bi-check-circle-fill font-22 pe-2 scale-box color-white"></i>
      </div>
      <div class="align-self-center">
        <h5 class="font-600 color-white mb-0" id="nome_concluir"></h5>
      </div>
    </div>
    <p class="color-white opacity-60 pt-2">
      Deseja Concluir esta Tarefa?
    </p>
    <div class="row">
      <div class="col-6">
        <a href="#" type="button" data-bs-dismiss="offcanvas"
          class="default-link btn btn-full btn-s gradient-white color-black">Cancelar</a>
      </div>
      <div class="col-6">
        <a href="#" type="button" data-bs-dismiss="offcanvas"
          class="default-link btn btn-full btn-s gradient-green color-black" onclick="concluir()"><i
            class="bi bi-check-circle-fill pe-3 ms-n1"> </i>Concluir</a>



      </div>
    </div>
    <input type="hidden" id="id_concluir">

  </div>
</div>




<script type="text/javascript">var pag = "<?= $pag ?>"</script>




<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/jquery.validate.min.js"></script>
<script src="js/swiper.min.js"></script>
<script src="js/jquery.custom.js"></script>
<script src="js/ajax.js"></script>




<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



<script type="text/javascript">
  function editar(id, usuario, data, hora, hora_mensagem, descricao, prioridade) {

    $('#titulo_inserir').text('Editar Registro');

    $('#id').val(id);
    $('#data').val(data);
    $('#hora').val(hora);
    $('#hora_alerta').val(hora_mensagem);
    $('#descricao').val(descricao);
    $('#usuario_tarefa').val(usuario);
    $('#prioridade').val(prioridade).change();

    $('#btn_novo_editar').click();
  }




  function limparCampos() {
    $('#id').val('');
    $('#hora_alerta').val('');
    $('#hora').val('');
    $('#descricao').val('');

    $('#target').attr("src", "images/contas/sem-foto.png");
  }




  function paginar(pag, busca) {
    $('#dataInicialPag').val($('#dataInicial').val());
    $('#dataFinalPag').val($('#dataFinal').val());

    $('#usuario_pagina').val($('#usuario').val());

    $('#input_pagina').val(pag);
    $('#input_buscar').val(busca);
    $('#paginacao').click();
  }


  function buscar(filtro) {
    $('#pago').val(filtro);
    $('#btn_filtrar').click();
  }



  function concluir_reg(id, nome) {
    $('#id_concluir').val(id);
    $('#nome_concluir').text(nome.toUpperCase());

    const botao = document.getElementById('btn_concluir');
    botao.click();
  }

  function concluir() {
    var id = $('#id_concluir').val();
    $('#mensagem-concluir').text('Concluindo...')

    $.ajax({
      url: '../../painel/paginas/' + pag + "/concluir.php",
      method: 'POST',
      data: { id },
      dataType: "html",

      success: function (mensagem) {
        if (mensagem.trim() == "Concluído com Sucesso") {
          toast(mensagem, 'verde');
          location.reload();
        } else {
          toast(mensagem, 'vermelha');
        }
      }
    });
  }



</script>