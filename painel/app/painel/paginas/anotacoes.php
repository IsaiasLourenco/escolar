<?php
require_once("cabecalho.php");
require_once("rodape.php");


$pag = 'anotacoes';
$itens_pag = 10;

if (@$anotacoes == 'ocultar') {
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
$query2 = $pdo->query("SELECT * from $pag where titulo like '%$buscar%' or usuario like '%$buscar%' or id like '%$buscar%' or msg like '%$buscar%' or data like '%$buscar%' order by id desc");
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
            placeholder="Buscar Anotações"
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
      $query = $pdo->query("SELECT * from $pag where titulo like '%$buscar%' or usuario like '%$buscar%' or id like '%$buscar%' or msg like '%$buscar%' or data like '%$buscar%' order by id desc LIMIT $limite, $itens_pag");
      $res = $query->fetchAll(PDO::FETCH_ASSOC);
      $linhas = @count($res);
      if ($linhas > 0) {
        for ($i = 0; $i < $linhas; $i++) {
          $id = $res[$i]['id'];
          $titulo = $res[$i]['titulo'];
          $msg = $res[$i]['msg'];
          $usuario = $res[$i]['usuario'];
          $data = $res[$i]['data'];
          $mostrar_home = $res[$i]['mostrar_home'];
          $privado = $res[$i]['privado'];


          $query2 = $pdo->query("SELECT * FROM usuarios where id = '$usuario'");
          $res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
          if (@count($res2) > 0) {
            $nome_usuario = $res2[0]['nome'];
          } else {
            $nome_usuario = 'Sem Usuário';
          }

          $dataF = implode('/', array_reverse(@explode('-', $data)));


          if ($privado == 'Sim' and $usuario != $id_usuario) {
            $priv = 'ocultar';
          } else {
            $priv = '';
          }


          $msg = str_replace('"', "**", $msg);
          $msgF = mb_strimwidth($msg, 0, 30, "...");


          $tituloF = mb_strimwidth($titulo, 0, 30, "...");



          echo <<<HTML


      <div data-splide='{"autoplay":false}' class="splide single-slider slider-no-arrows slider-no-dots"
        id="user-slider-{$id}">
        <div class="splide__track">
          <div class="splide__list">
            <div class="splide__slide mx-3">
              <div class="d-flex" >
    
                <div onclick="mostrarAnotacoes('{$id}','{$titulo}','{$dataF}','{$msg}','{$nome_usuario}','{$mostrar_home}','{$privado}')">
                  <h5 class="mt-1 mb-0">{$tituloF}</h5>
                  <p class="font-10 mt-n2 color-red-dark mb-0">Data: {$dataF} - N°: {$id}</p>
                  <p class="font-10 mt-n2 color-blue-dark mb-n2">{$nome_usuario}</p>
                </div>
                <div class="ms-auto"><span class="slider-next badge bg-blue-dark mt-2 p-2 font-8">EDITAR</span></div>
              </div>
            </div>
            <div class="splide__slide mx-3">
              <div class="d-flex">
                <div onclick="mostrarAnotacoes('{$id}','{$titulo}','{$dataF}','{$msg}','{$nome_usuario}','{$mostrar_home}','{$privado}')">
                  <h5 class="mt-1 mb-0">{$tituloF}</h5>
                  <p class="font-10 mt-n2 color-red-dark mb-0">{$dataF}</p>
                  <p class="font-10 mt-n2 color-blue-dark mb-n2">{$nome_usuario}</p>
                </div>
                <div class="ms-auto">
                  <a onclick="editarAnotacoes('{$id}','{$titulo}','{$msg}','{$usuario}','{$mostrar_home}','{$privado}')"  href="#" class="icon icon-xs rounded-circle shadow-l bg-twitter"><i
                      class="fa fa-edit text-white"></i></a>


                  <a onclick="excluir_reg('{$id}', '{$titulo}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-google"><i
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
  <button onclick="limparCamposAnotacoes()" id="btn_novo" class="main open-popup bg-highlight"
    data-bs-toggle="offcanvas" data-bs-target="#popupForm">
    +
  </button>
</div>


<div hidden="hidden" class="fab" style="z-index: 100 !important; margin-bottom: 60px">
  <button id="btn_novo_editar" class="main open-popup bg-highlight" data-bs-toggle="offcanvas"
    data-bs-target="#popupForm">

  </button>
</div>





<!-- MODAL CADASTRO-->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:76%" id="popupForm">
  <div class="content mb-0">

    <div class="d-flex pb-2">
      <div class="align-self-center">
        <h2 align="center" class="mb-n1 font-12 color-highlight font-700 text-uppercase pt-1" id="titulo_inserir">
          INSERIR DADOS</h2>
      </div>
      <div class="align-self-center ms-auto">
        <a onclick="limparCamposAnotacoes()" href="#" data-bs-dismiss="offcanvas" class="icon icon-m"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i></a>
      </div>
    </div>

    <form id="form-anot" method="post">

      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-pencil-fill font-12"></i>
        <input type="text" name="titulo" id="titulo" value="" class="form-control rounded-xs"
          placeholder="Digite o Título" required />
        <label for="" class="color-theme form-label-always-active font-10 opacity-50">Título</label>
      </div>

      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-13"></i>
            <select name="privado" id="privado" value="" class="form-select rounded-xs"
              aria-label="Floating label select example">
              <option value="Sim">Sim</option>
              <option value="Não">Não</option>
            </select>
            <label for="privado" class="olor-theme form-label-always-active font-10 opacity-50">Privado?</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-13"></i>
            <select name="mostrar_home" id="mostrar_home" value="" class="form-select rounded-xs"
              aria-label="Floating label select example">
              <option value="Não">Não</option>
              <option value="Sim">Sim</option>
            </select>
            <label for="mostrar_home" class="olor-theme form-label-always-active font-10 opacity-50">Mostrar na
              Home</label>
          </div>
        </div>
      </div>


      <div class="form-label form-icon mb-3">
        <textarea rows="13" cols="50" class="form-control rounded-xs" placeholder="Digite a Mensagem Aqui"
          id="meuTextarea" name="msg"></textarea>
      </div>

      <button id="btn_salvar_anot"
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
                <td class="color-highlight">N°:</td>
                <td id="id_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Data:</td>
                <td id="data_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Usuário:</td>
                <td id="usuario_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Privado:</td>
                <td id="privado_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Mostrar na Home:</td>
                <td id="mostrar_dados"></td>
              </tr>
              <td class="color-highlight">Mensagem:</td>
              <td id="mensagem_dados"></td>
            </tbody>
          </table>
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






<script type="text/javascript">
  var pag = "<?= $pag ?>"
</script>



<script>
  setTimeout(function () {
    // Inicializando o TinyMCE
    tinymce.init({
      selector: '#meuTextarea', // Usando o ID do textarea
      plugins: [
        'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'lists', 'searchreplace', 'visualblocks', 'wordcount',
        'textcolor', // Adicionando o plugin de cor de texto
        'checklist', 'mediaembed', 'casechange', 'export', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'editimage', 'advtemplate', 'ai', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown',
        'importword', 'exportword', 'exportpdf'
      ],
      toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | link image media table mergetags | align lineheight | checklist numlist bullist indent outdent ',
      tinycomments_mode: 'embedded',
      tinycomments_author: 'Author name',
      menubar: false,
      mergetags_list: [
        { value: 'Name', title: 'Nome' },
        { value: 'Email', title: 'E-mail' },
      ],
      ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
    });
  }, 1000);
</script>