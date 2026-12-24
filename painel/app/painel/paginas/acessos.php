<?php
require_once("cabecalho.php");
require_once("rodape.php");

$pag = 'acessos';
$itens_pag = 10;

if (@$acessos == 'ocultar') {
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


//totalizar páginas
$query2 = $pdo->query("SELECT * from $pag where nome like '%$buscar%' order by id desc");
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
  <div class="content m-2 p-1">
    <div class="loginform">
      <form method="post">
        <div class="search-box search-color bg-theme rounded-xl">
          <input type="text" name="buscar" id="buscar" value="<?php echo $buscar ?>" class="form_input required p-1"
            placeholder="Buscar Acessos"
            style="background: transparent !important; width:86%; float:left; border: none !important" />
          <button id="btn_filtrar" class="limpar_botao" type="submit"><img src="images/icons/black/search.png"
              width="20px" style="float:left; margin-top: 5px"></button>

        </div>
      </form>
    </div>
  </div>


  <div class="card card-style" id="listar">
    <div class="content">

      <?php
      $query = $pdo->query("SELECT * from $pag where nome like '%$buscar%'  order by id desc LIMIT $limite, $itens_pag");
      $res = $query->fetchAll(PDO::FETCH_ASSOC);
      $linhas = @count($res);
      if ($linhas > 0) {
        for ($i = 0; $i < $linhas; $i++) {
          $id = $res[$i]['id'];
          $nome = $res[$i]['nome'];
          $grupo = $res[$i]['grupo'];
          $chave = $res[$i]['chave'];
          $pg = $res[$i]['pagina'];

          $query2 = $pdo->query("SELECT * from grupo_acessos where id = '$grupo' ");
          $res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
          if (@count($res2) > 0) {
            $nome_grupo = $res2[0]['nome'];
          } else {
            $nome_grupo = 'Sem Grupo';
          }



echo <<<HTML


      <div data-splide='{"autoplay":false}' class="splide single-slider slider-no-arrows slider-no-dots"
        id="user-slider-{$id}">
        <div class="splide__track">
          <div class="splide__list">
            <div class="splide__slide mx-3">
              <div class="d-flex">
    
                <div>
                  <h5 class="mt-1 mb-1">{$nome}</h5>
                  <p class="font-10 mt-n2 color-blue-dark mb-0">Grupo: {$nome_grupo}</p>
                  <p class="font-10 mt-n2 color-blue-dark mb-n2">Chave: {$chave}</p>
                </div>
                <div class="ms-auto"><span class="slider-next badge bg-blue-dark mt-2 p-2 font-8">EDITAR</span></div>
              </div>
            </div>
            <div class="splide__slide mx-3">
              <div class="d-flex">
                <div>
                  <h5 class="mt-1 mb-0">{$nome}</h5>
                  <p class="font-10 mt-n2 color-blue-dark mb-0">Grupo: {$nome_grupo}</p>
                  <p class="font-10 mt-n2 color-blue-dark mb-n2">Chave: {$chave}</p>
                </div>
                <div class="ms-auto">
                  <a onclick="editar('{$id}','{$nome}','{$chave}','{$grupo}','{$pg}')"  href="#" class="icon icon-xs rounded-circle shadow-l bg-twitter"><i
                      class="fa fa-edit text-white"></i></a>


                  <a onclick="excluir_reg('{$id}', '{$nome}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-google"><i
                      class="bi bi-trash-fill text-white"></i></a>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="divider mt-3 mb-3"></div>

HTML;

        }

      } else {
        echo 'Nenhum Registro Encontrado!';
      }
      ?>


      <form method="post" style="display:none">
        <input type="text" name="pagina" id="input_pagina">
        <input type="text" name="buscar" id="input_buscar">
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
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:380px" id="popupForm">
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

      <div class="form-custom form-label  mb-3">
        <input type="text" name="nome" id="nome" value="" class="form-control rounded-xs" placeholder="Digite a Nome"
          required />
        <label class="color-theme form-label-always-active font-10 opacity-50">Nome</label>
        <span>(Obrigatório)</span>
      </div>

      <div class="form-custom form-label form-icon mb-3">
        <i class="fa-regular fa-address-card font-16"></i>
        <input type="text" name="chave" id="chave" class="form-control rounded-xs" placeholder="Chave Acesso" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Chave</label>
      </div>

      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-check-circle font-13"></i>
            <select name="grupo" id="grupo" class="form-select rounded-xs" aria-label="Floating label select example">
              <option value="" disabled selected>Selecionar Grupo</option>
              <?php
              $query = $pdo->query("SELECT * from grupo_acessos order by id asc");
              $res = $query->fetchAll(PDO::FETCH_ASSOC);
              $linhas = @count($res);
              if ($linhas > 0) {
                for ($i = 0; $i < $linhas; $i++) { ?>
                  <option value="<?php echo $res[$i]['id'] ?>"><?php echo $res[$i]['nome'] ?></option>
                <?php }
              } ?>
            </select>
            </select>
            <label class="olor-theme form-label-always-active font-10 opacity-50">Grupo</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-check-circle font-13"></i>
            <select name="pagina" id="pagina" class="form-select rounded-xs" aria-label="Floating label select example">
              <option value="Sim">Sim</option>
              <option value="Não">Não</option>
            </select>
            <label class="olor-theme form-label-always-active font-10 opacity-50">Pago</label>
          </div>
        </div>

      </div>



      <button name="btn_salvar" id="btn_salvar"
        class="btn btn-full gradient-green rounded-xs text-uppercase font-700 w-100 btn-s mt-4 mb-3"
        type="submit">Salvar</button>

      <div align="center" style="display:none" id="img_loader"><img src="images/loader.gif"></div>

      <input type="hidden" name="id" id="id">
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


<script type="text/javascript">var pag = "<?= $pag ?>"</script>


<script>
  function editar(id, nome, chave, grupo, pagina) {
    $('#mensagem').text('');
    $('#titulo_inserir').text('EDITAR REGISTRO');


    $('#id').val(id);
		$('#nome').val(nome);
		$('#chave').val(chave);
		$('#grupo').val(grupo).change();
		$('#pagina').val(pagina).change();


    $('#btn_novo_editar').click();
  }

</script>



<script type="text/javascript">

  function limparCampos() {
    $('#id').val('');
		$('#nome').val('');
		$('#chave').val('');
		$('#grupo').val('').change();
  }


  function paginar(pag, busca) {
    $('#input_pagina').val(pag);
    $('#input_buscar').val(busca);
    $('#paginacao').click();
  }


</script>