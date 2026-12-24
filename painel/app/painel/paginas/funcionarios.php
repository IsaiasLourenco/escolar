<?php
require_once("cabecalho.php");
require_once("rodape.php");
@session_start();
$id_usuario = @$_SESSION['id'];



$pag = 'funcionarios';
$itens_pag = 10;


if (@$funcionarios == 'ocultar') {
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
$query2 = $pdo->query("SELECT * from usuarios where (nivel != 'Cliente' and nivel != 'Administrador') and (nome like '%$buscar%' or telefone like '%$buscar%' or email like '%$buscar%') order by id desc");
$res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
$linhas2 = @count($res2);

$num_paginas = ceil($linhas2 / $itens_pag);
if ($pag_proxima == $num_paginas) {
  $pag_inativa_prox = 'desabilitar_botao';
  $pag_proxima = $pagina;
} else {
  $pag_inativa_prox = '';

}


$query = $pdo->query("SELECT * from usuarios where id = $id_usuario");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$nivel = $res[0]['nivel'];

if ($nivel == 'administrador') {
  $mostrar_adm = 'oculta';
} else {
  $mostrar_adm = 'oculta';
}




?>



<div class="page-content header-clear-medium">


  <!-- BARRA DE PESQUISA-->
  <div class="content m-2 p-1">
    <div class="loginform">
      <form method="post">
        <div class="search-box search-color bg-theme rounded-xl">
          <input type="text" name="buscar" id="buscar" value="<?php echo $buscar ?>" class="form_input required p-1"
            placeholder="Buscar Funcionário"
            style="background: transparent !important; width:86%; float:left; border: none !important" />
          <button id="btn_filtrar" class="limpar_botao" type="submit"><img src="images/icons/black/search.png"
              width="20px" style="float:left; margin-top: 5px"></button>

        </div>
      </form>
    </div>
  </div>


  <div class="card card-style">
    <div class="content">
      <?php
      $query = $pdo->query("SELECT * from usuarios where (nivel != 'Cliente' and nivel != 'Administrador') and (nome like '%$buscar%' or telefone like '%$buscar%' or email like '%$buscar%' ) order by id desc LIMIT $limite, $itens_pag");
      $res = $query->fetchAll(PDO::FETCH_ASSOC);
      $linhas = @count($res);
      if ($linhas > 0) {
        for ($i = 0; $i < $linhas; $i++) {
          $id = $res[$i]['id'];
          $nome = $res[$i]['nome'];
          $telefone = $res[$i]['telefone'];
          $email = $res[$i]['email'];
          $senha = $res[$i]['senha'];
          $foto = $res[$i]['foto'];
          $nivel = $res[$i]['nivel'];
          $endereco = $res[$i]['endereco'];
          $ativo = $res[$i]['ativo'];
          $data = $res[$i]['data'];
          $comissao = $res[$i]['comissao'];
          $pix = $res[$i]['pix'];
          $numero = $res[$i]['numero'];
          $bairro = $res[$i]['bairro'];
          $cidade = $res[$i]['cidade'];
          $estado = $res[$i]['estado'];
          $cep = $res[$i]['cep'];
          $data_nasc = $res[$i]['data_nasc'];
          $acessar_painel = $res[$i]['acessar_painel'];
          $cpf = $res[$i]['cpf'];
          $complemento = $res[$i]['complemento'];

          $tel_whatsF = '55' . preg_replace('/[ ()-]+/', '', $telefone);

          $dataF = implode('/', array_reverse(@explode('-', $data)));
          $data_nascF = implode('/', array_reverse(@explode('-', $data_nasc)));

          if ($ativo == 'Sim') {
            $icone = 'fa-check-square';
            $titulo_link = 'Desativar Usuário';
            $acao = 'Não';
            $classe_ativo = '';
            $foto_ativo = '';
          } else {
            $icone = 'fa-square-o';
            $titulo_link = 'Ativar Usuário';
            $acao = 'Sim';
            $classe_ativo = '#c4c4c4';
            $foto_ativo = '.5';
          }

          $mostrar_adm = '';
          if ($nivel == 'Administrador') {
            $senha = '******';
            $mostrar_adm = 'ocultar';

          }


          if ($pix > 0) {
            $dados = 'PIX: ' . $pix;
          } else {
            $dados = 'E-mail: ' .$email;
          }



echo <<<HTML

          <!-- CARD 01-->


<div data-splide='{"autoplay":false}' class="splide single-slider slider-no-arrows slider-no-dots {$mostrar_adm}"
  id="user-slider-{$id}">
  <div class="splide__track">
    <div class="splide__list">
      <div class="splide__slide mx-3">
        <div class="d-flex">

          <div><img src="../../painel/images/perfil/{$foto}" class="me-3 rounded-circle shadow-l" width="50"
              style="opacity: {$foto_ativo}">
          </div>
          <div
            onclick="mostrar('{$nome}','{$email}','{$telefone}','{$endereco}','{$ativo}','{$dataF}','{$senha}','{$nivel}','{$foto}','{$comissao}','{$pix}','{$data_nasc}','{$numero}','{$bairro}','{$cidade}','{$estado}','{$cep}','{$acessar_painel}','{$cpf}','{$complemento}')">
            <h5 style="color:{$classe_ativo}" class="mt-1 mb-0">{$nome}</h5>

            <p class="font-10 mt-0 badge text-uppercase gradient-green  shadow-bg shadow-bg-s">{$nivel}</p>
          </div>
          <div class="ms-auto"><span class="slider-next badge bg-blue-dark mt-2 p-2 font-8 shadow-bg-s">EDITAR</span>
          </div>
        </div>
      </div>
      <div class="splide__slide mx-3">
        <div class="d-flex">
          <div style="color:{$classe_ativo}"
            onclick="mostrar('{$nome}','{$email}','{$telefone}','{$endereco}','{$ativo}','{$dataF}','{$senha}','{$nivel}','{$foto}','{$comissao}','{$pix}','{$data_nasc}','{$numero}','{$bairro}','{$cidade}','{$estado}','{$cep}','{$acessar_painel}','{$cpf}','{$complemento}')">
            <h5 style="color:{$classe_ativo}" class="mt-1 mb-0">{$telefone}</h5>
            <p class="font-10 mt-n1 color-red-dark">{$dados}</p>
          </div>
          <div class="ms-auto">
            <a onclick="editar('{$id}','{$nome}','{$email}','{$telefone}','{$endereco}','{$nivel}','{$comissao}','{$pix}','{$data_nasc}','{$numero}','{$bairro}','{$cidade}','{$estado}','{$cep}','{$acessar_painel}','{$cpf}','{$complemento}')"
              href="#" class="icon icon-xs rounded-circle shadow-l bg-twitter"><i class="fa fa-edit text-white"></i></a>
            <a onclick="ativar('{$id}', '{$acao}')" href="#"
              class="icon icon-xs rounded-circle shadow-l bg-whatsapp"><big><i
                  class="bi bi-check-square-fill text-white"></i></big></a>

                  <a onclick="arquivo('{$id}','{$nome}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-cinza"><i
                      class="fa fa-file text-white"></i></a>

            <a onclick="excluir_reg('{$id}', '{$nome}')" href="#"
              class="icon icon-xs rounded-circle shadow-l bg-google"><i class="bi bi-trash-fill text-white"></i></a>

              <a target="_blank" href="http://api.whatsapp.com/send?1=pt_BR&phone={$tel_whatsF}" class="icon icon-xs rounded-circle shadow-l bg-phone"><i class="fa-brands fa-whatsapp text-white"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


      <div class="divider mt-3 mb-3 {$mostrar_adm}"></div>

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
        <i class="bi bi-person-circle font-14"></i>
        <input type="text" name="nome" id="nome" value="" class="form-control rounded-xs" placeholder="Digite o Nome"
          required />
        <label class="color-theme form-label-always-active font-10 opacity-50">Nome</label>
      </div>

      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-at font-16"></i>
        <input type="text" name="email" id="email" value="" class="form-control rounded-xs" placeholder="Digite o Email"
          required />
        <label class="color-theme form-label-always-active font-10 opacity-50">Email</label>
      </div>




      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-telephone font-14"></i>
            <input type="text" name="telefone" id="telefone" value="" class="form-control rounded-xs"
              placeholder="Digite o Telefone" required />
            <label class="color-theme form-label-always-active font-10 opacity-50">Telefone</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <input type="date" name="data_nasc" id="data_nasc" value="" class=" rounded-xs"
              style="width: 170px !important; background: #fff" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Data Nascimento</label>
          </div>
        </div>

      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="fa-regular fa-address-card font-16"></i>
            <input type="text" name="cpf" id="cpf" value="" class="form-control rounded-xs"
              placeholder="Digite o CPF" />
            <label class="color-theme form-label-always-active font-10 opacity-50">CPF</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-check-circle font-13"></i>
            <select name="nivel" id="nivel" value="" class="form-select rounded-xs"
              aria-label="Floating label select example">
              <?php
              $query = $pdo->query("SELECT * from cargos order by id asc");
              $res = $query->fetchAll(PDO::FETCH_ASSOC);
              $linhas = @count($res);
              if ($linhas > 0) {
                for ($i = 0; $i < $linhas; $i++) { ?>
                  <option value="<?php echo $res[$i]['nome'] ?>"><?php echo $res[$i]['nome'] ?></option>
                <?php }
              } ?>
            </select>
            <label class="olor-theme form-label-always-active font-10 opacity-50">Nível</label>
          </div>
        </div>
      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="fa-regular fa-dollar font-16"></i>
            <input type="text" name="comissao" id="comissao" value="" class="form-control rounded-xs"
              placeholder="Caso diferente" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Comissão</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-check-circle font-13"></i>
            <select class="form-select rounded-xs" id="acessar_painel" name="acessar_painel">
              <option value="Sim">Sim</option>
              <option value="Não">Não</option>
            </select>
            <label class="olor-theme form-label-always-active font-10 opacity-50">Acessar Painel</label>
          </div>
        </div>
      </div>


      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-currency-dollar font-16"></i>
        <input type="text" name="pix" id="pix" value="" class="form-control rounded-xs"
          placeholder="E-mail: emailpix@gmail.com" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Chave Pix</label>
      </div>

      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-geo-alt font-16"></i>
        <input type="text" name="cep" id="cep" value="" class="form-control rounded-xs"
          onblur="pesquisacep(this.value);" placeholder="Digite o CEP" />
        <label class="color-theme form-label-always-active font-10 opacity-50">CEP</label>
      </div>



      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-geo-alt font-16"></i>
        <input type="text" name="endereco" id="endereco" value="" class="form-control rounded-xs"
          placeholder="Rua Central..." />
        <label class="color-theme form-label-always-active font-10 opacity-50">Rua</label>
      </div>



      <div class="row">
        <div class="col-4">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="numero" id="numero" value="" class="form-control rounded-xs"
              placeholder="Digite o Número" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Número</label>
          </div>
        </div>

        <div class="col-8">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="complemento" id="complemento" value="" class="form-control rounded-xs"
              placeholder="Digite o Complemento" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Complemento</label>
          </div>
        </div>

      </div>


      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-geo-alt font-16"></i>
        <input type="text" name="bairro" id="bairro" value="" class="form-control rounded-xs"
          placeholder="Digite o Bairro" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Bairro</label>
      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="cidade" id="cidade" value="" class="form-control rounded-xs"
              placeholder="Digite a Cidade" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Cidade</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-check-circle font-13"></i>
            <select name="estado" id="estado" value="" class="form-select rounded-xs"
              aria-label="Floating label select example">
              <option value="0">Selecionar Estado</option>
              <option value="AC">Acre</option>
              <option value="AL">Alagoas</option>
              <option value="AP">Amapá</option>
              <option value="AM">Amazonas</option>
              <option value="BA">Bahia</option>
              <option value="CE">Ceará</option>
              <option value="DF">Distrito Federal</option>
              <option value="ES">Espírito Santo</option>
              <option value="GO">Goiás</option>
              <option value="MA">Maranhão</option>
              <option value="MT">Mato Grosso</option>
              <option value="MS">Mato Grosso do Sul</option>
              <option value="MG">Minas Gerais</option>
              <option value="PA">Pará</option>
              <option value="PB">Paraíba</option>
              <option value="PR">Paraná</option>
              <option value="PE">Pernambuco</option>
              <option value="PI">Piauí</option>
              <option value="RJ">Rio de Janeiro</option>
              <option value="RN">Rio Grande do Norte</option>
              <option value="RS">Rio Grande do Sul</option>
              <option value="RO">Rondônia</option>
              <option value="RR">Roraima</option>
              <option value="SC">Santa Catarina</option>
              <option value="SP">São Paulo</option>
              <option value="SE">Sergipe</option>
              <option value="TO">Tocantins</option>
              <option value="EX">Estrangeiro</option>
            </select>
            <label class="olor-theme form-label-always-active font-10 opacity-50">Estado</label>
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
                  <td class="color-highlight">Telefone:</td>
                  <td id="telefone_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">E-mail:</td>
                  <td id="email_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">Ativo:</td>
                  <td id="ativo_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">Cadastrado:</td>
                  <td id="data_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">Data Nasc:</td>
                  <td id="data_nasc_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">CPF:</td>
                  <td id="cpf_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">PIX:</td>
                  <td id="pix_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">Acessar Painel:</td>
                  <td id="acessar_painel_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">Endereço:</td>
                  <td id="endereco_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">Complemento:</td>
                  <td id="complemento_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">Bairro:</td>
                  <td id="bairro_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">Cidade:</td>
                  <td id="cidade_dados"></td>
                </tr>
                <tr class="border-fade-blue">
                  <td class="color-highlight">CEP:</td>
                  <td id="cep_dados"></td>
                </tr>



              </tbody>

            </table>
            <div class="splide__slide">
              <div align="center">
                <img src="../images/sem-foto-perfil.jpg" class="me-3 rounded-circle" width="100px" id="foto_dados">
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




<script type="text/javascript">var pag = "<?= $pag ?>"</script>


<script type="text/javascript">
  function carregarImg() {
    var target = document.getElementById('target');
    var file = document.querySelector("#foto").files[0];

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
  function editar(id, nome, email, telefone, endereco, nivel, comissao, pix, data_nasc, numero, bairro, cidade, estado, cep, acessar_painel, cpf,complemento) {
    $('#mensagem').text('');
    $('#titulo_inserir').text('EDITAR REGISTRO');

   $('#id').val(id);
    	$('#nome').val(nome);
    	$('#email').val(email);
    	$('#telefone').val(telefone);
    	$('#endereco').val(endereco);
    	$('#nivel').val(nivel).change();
    	$('#comissao').val(comissao);
    	$('#pix').val(pix);
    	$('#numero').val(numero);
    	$('#bairro').val(bairro);
    	$('#cidade').val(cidade);
    	$('#estado').val(estado).change();
    	$('#cep').val(cep);
    	$('#data_nasc').val(data_nasc);
    	$('#cpf').val(cpf);
    	$('#complemento').val(complemento);
    	$('#acessar_painel').val(acessar_painel).change();


    $('#btn_novo_editar').click();
  }



</script>



<script type="text/javascript">



  function mostrar(nome, email, telefone, endereco, ativo, data, senha, nivel, foto, comissao, pix, data_nasc, numero, bairro, cidade, estado, cep, acessar_painel, cpf, complemento) {

    const botao = document.getElementById('btn_mostrar');


    if (cidade != '' && estado != '' || cidade != 0 && estado != 0) {
      $('#cidade_dados').text(cidade + ' - ' + estado);
    } else {
      $('#cidade_dados').text(cidade);
    }


    if (endereco != '') {
      $('#endereco_dados').text(endereco + ', ' + numero);
    } else {
      $('#endereco_dados').text(endereco);
    }


    $('#titulo_dados').text(nome);
    	$('#email_dados').text(email);
    	$('#telefone_dados').text(telefone);
    	$('#endereco_dados').text(endereco);
    	$('#ativo_dados').text(ativo);
    	$('#data_dados').text(data);
    	$('#senha_dados').text(senha);
    	$('#nivel_dados').text(nivel);
    	$('#foto_dados').attr("src", "images/perfil/" + foto);
    	$('#comissao_dados').text(comissao + '%');
    	$('#pix_dados').text(pix);
    	$('#data_nasc_dados').text(data_nasc);
    	$('#numero_dados').text(numero);
    	$('#bairro_dados').text(bairro);
    	$('#cidade_dados').text(cidade);
    	$('#estado_dados').text(estado);
    	$('#cep_dados').text(cep);
    	$('#cpf_dados').text(cpf);
    	$('#complemento_dados').text(complemento);
    	$('#acessar_painel_dados').text(acessar_painel);


    botao.click();
  }


  function limparCampos() {
    $('#id').val('');
    $('#nome').val('');
    $('#email').val('');
    $('#telefone').val('');
    $('#endereco').val('');
    $('#numero').val('');
    $('#bairro').val('');
    $('#cidade').val('');
    $('#estado').val('').change();
    $('#estado').val('').change();
    $('#cep').val('');
    $('#cpf').val('');
    $('#pix').val('');
    $('#complemento').val('');
    $('#data_nasc').val('');
		$('#comissao').val('');

    $('#ids').val('');
  }



  function permissoes(id, nome) {

    $('#id_permissoes').val(id);
    $('#nome_permissoes').text(nome);

    $('#btn_acessos').click();
    listarPermissoes(id);
  }


  function paginar(pag, busca) {
    $('#input_pagina').val(pag);
    $('#input_buscar').val(busca);
    $('#paginacao').click();
  }


</script>





<script type="text/javascript">

  function listarPermissoes(id) {
    $.ajax({
      url: 'paginas/' + pag + "/listar_permissoes.php",
      method: 'POST',
      data: { id },
      dataType: "html",

      success: function (result) {
        $("#listar_permissoes").html(result);
        $('#mensagem_permissao').text('');
      }
    });
  }

  function adicionarPermissao(id, usuario) {
    $.ajax({
      url: '../../painel/paginas/' + pag + "/add_permissao.php",
      method: 'POST',
      data: { id, usuario },
      dataType: "html",

      success: function (result) {
        listarPermissoes(usuario);
      }
    });
  }


  function marcarTodos() {
    let checkbox = document.getElementById('input-todos');
    var usuario = $('#id_permissoes').val();

    if (checkbox.checked) {
      adicionarPermissoes(usuario);
    } else {
      limparPermissoes(usuario);
    }
  }


  function adicionarPermissoes(id_usuario) {

    $.ajax({
      url: '../../painel/paginas/' + pag + "/add_permissoes.php",
      method: 'POST',
      data: { id_usuario },
      dataType: "html",

      success: function (result) {
        listarPermissoes(id_usuario);
      }
    });
  }


  function limparPermissoes(id_usuario) {

    $.ajax({
      url: '../../painel/paginas/' + pag + "/limpar_permissoes.php",
      method: 'POST',
      data: { id_usuario },
      dataType: "html",

      success: function (result) {
        listarPermissoes(id_usuario);
      }
    });
  }

  
  function exclArquivo() {
    const botao = document.getElementById('btn_arquivos');

    var id = $('#id_excluir_arquivo').val();
    var nome = $('#nome_excluir_arquivo').val();

    $.ajax({
      url: '../../painel/paginas/' + pag + "/excluir-arquivo.php",
      method: 'POST',
      data: { id, nome },
      dataType: "text",

      success: function (mensagem) {
        if (mensagem.trim() == "Excluído com Sucesso") {
          listarArquivos();
          toast(mensagem, 'verde');
          botao.click();
          //$('#btn_fechar_excluir_arquivos').click();              
        } else {
          toast(mensagem, 'vermelha');
        }


      },

    });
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