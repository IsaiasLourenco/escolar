<?php
require_once("cabecalho.php");
require_once("rodape.php");


$pag = 'clientes';
$itens_pag = 10;

$buscar = @$_POST['buscar'];
echo $buscar;

if (@$clientes == 'ocultar') {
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
$query2 = $pdo->query("SELECT * from $pag where nome like '%$buscar%' or telefone like '%$buscar%' or email like '%$buscar%' or cpf like '%$buscar%' order by id desc");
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
          <input type="text" name="buscar" id="buscar" value="" class="form_input required p-1"
            placeholder="Buscar Clientes"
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
      $query = $pdo->query("SELECT * from $pag where nome like '%$buscar%' or telefone like '%$buscar%' or email like '%$buscar%' or cpf like '%$buscar%' order by id desc LIMIT $limite, $itens_pag");
      $res = $query->fetchAll(PDO::FETCH_ASSOC);
      $linhas = @count($res);
      if ($linhas > 0) {
        for ($i = 0; $i < $linhas; $i++) {
          $id = $res[$i]['id'];
          $nome = $res[$i]['nome'];
          $telefone = $res[$i]['telefone'];
          $email = $res[$i]['email'];
          $endereco = $res[$i]['endereco'];
          $cpf = $res[$i]['cpf'];
          $numero = $res[$i]['numero'];
          $bairro = $res[$i]['bairro'];
          $cidade = $res[$i]['cidade'];
          $estado = $res[$i]['estado'];
          $cep = $res[$i]['cep'];
          $data_cad = $res[$i]['data_cad'];
          $tipo_pessoa = $res[$i]['tipo_pessoa'];
          $usuario = $res[$i]['usuario'];
          $data_nasc = $res[$i]['data_nasc'];


          $data_cadF = implode('/', array_reverse(explode('-', $data_cad)));
          $data_nascF = implode('/', array_reverse(explode('-', $data_nasc)));

          $tel_whatsF = '55' . preg_replace('/[ ()-]+/', '', $telefone);

          $data_atual = date('Y-m-d');

          //verificar débitos cliente
          $query2 = $pdo->query("SELECT * from receber where cliente = '$id'");
          $res2 = $query2->fetchAll(PDO::FETCH_ASSOC);
          $linhas2 = @count($res2);

          for ($i2 = 0; $i2 < $linhas2; $i2++) {
            $vencimento = $res2[$i2]['vencimento'];
            $pago = $res2[$i2]['pago'];

            if ($pago == 'Não' and $vencimento < $data_atual) {
              $debito = 'table-danger';
            } else if ($pago == 'Não' and $vencimento == $data_atual) {
              $debito = 'table-warning';
            } else {
              $debito = '';
            }
          }
          $vencimentoF = implode('/', array_reverse(@explode('-', $vencimento)));


          if ($telefone == '' || $telefone == "Sem Registro") {
            $ocultar_whats = 'ocultar';
          } else {
            $ocultar_whats = '';
          }



          echo <<<HTML


      <div data-splide='{"autoplay":false}' class="splide single-slider slider-no-arrows slider-no-dots"
        id="user-slider-{$id}">
        <div class="splide__track">
          <div class="splide__list">
            <div class="splide__slide mx-3">
              <div class="d-flex">
    
                <div onclick="mostrar('{$nome}','{$email}','{$telefone}','{$endereco}','{$data_cadF}','{$cpf}','{$numero}','{$bairro}','{$cidade}','{$estado}','{$cep}','{$tipo_pessoa}','{$data_nascF}')">
                  <h5 class="mt-0 mb-1">{$nome}</h5>
                  <p class="font-10 badge text-uppercase  shadow-bg shadow-bg-s" >{$telefone}</p>
                </div>
                <div class="ms-auto"><span class="slider-next badge bg-blue-dark mt-2 p-2 font-8">EDITAR</span></div>
              </div>
            </div>
            <div class="splide__slide mx-3">
              <div class="d-flex">

                <div class="ms-auto">
  

                  <a onclick="editar('{$id}','{$nome}','{$email}','{$telefone}','{$endereco}','{$cpf}','{$numero}','{$bairro}','{$cidade}','{$estado}','{$cep}','{$tipo_pessoa}','{$data_nasc}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-twitter"><i class="fa fa-edit text-white"></i></a>

                      <a onclick="mostrarContas('{$nome}','{$id}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-phone"><i
                      class="bi bi-cash-coin text-white"></i></a>
  
                  <a onclick="arquivo('{$id}','{$nome}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-cinza"><i
                      class="fa fa-file text-white"></i></a>

                      
                      <a target="_blank" href="http://api.whatsapp.com/send?1=pt_BR&phone={$tel_whatsF}" class="icon icon-xs rounded-circle shadow-l bg-whatsapp"><i class="fa-brands fa-whatsapp text-white"></i></a>
                      

                  <a onclick="excluir_reg('{$id}', '{$nome}')" href="#" class="icon icon-xs rounded-circle shadow-l bg-google"><i class="bi bi-trash-fill text-white"></i></a>

                      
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
        <button type="submit" id="paginacao"></button>
      </form>




    </div>




  </div>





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
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:98%" id="popupForm">
  <div class="content mb-4">

    <div class="d-flex pb-2">
      <div class="align-self-center">
        <h2 align="center" class="mb-n1 font-12 color-highlight font-700 text-uppercase pt-1">INSERIR DADOS</h2>
      </div>
      <div class="align-self-center ms-auto">
        <a href="#" data-bs-dismiss="offcanvas" class="icon icon-m"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i></a>
      </div>
    </div>

    <form id="form" method="POST" class="demo-animation m-0" novalidate>


      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-person-circle font-14"></i>
        <input type="text" name="nome" id="nome" class="form-control rounded-xs" placeholder="Digite o Nome" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Nome</label>
      </div>

      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-at font-16"></i>
        <input type="text" name="email" id="email" class="form-control rounded-xs" placeholder="name@gmail.com" />
        <label class="color-theme form-label-always-active font-10 opacity-50">Email</label>
      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label mb-3">
            <input type="date" name="data_nasc" id="data_nasc" value="" class=" rounded-xs"
              style="width: 170px !important; background: #fff" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Data Nascimento</label>
          </div>

        </div>
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-telephone font-14"></i>
            <input type="text" name="telefone" id="telefone" class="form-control rounded-xs"
              placeholder="(00) 00000-0000" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Telefone</label>
          </div>
        </div>



      </div>



      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-currency-dollar font-13"></i>
            <select name="tipo_pessoa" id="tipo_pessoa" value="" class="form-select rounded-xs" onchange="mudarPessoa()"
              aria-label="Floating label select example">
             <option value="Física">Física</option>
								<option value="Jurídica">Jurídica</option>		
            </select>
            <label class="olor-theme form-label-always-active font-10 opacity-50">Tipo Pessoa</label>
          </div>
        </div>
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="fa-regular fa-address-card font-16"></i>
            <input type="text" name="cpf" id="cpf" class="form-control rounded-xs" placeholder="Insira CPF" />
            <label class="color-theme form-label-always-active font-10 opacity-50">CPF</label>
          </div>
        </div>
      </div>



        
        <div class="col-12">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="cep" id="cep" class="form-control rounded-xs" placeholder="Insira CEP" />
            <label class="color-theme form-label-always-active font-10 opacity-50">CEP</label>
          </div>
        </div>


      <div class="form-custom form-label form-icon mb-3">
        <i class="bi bi-geo-alt font-16"></i>
        <input type="text" name="endereco" id="endereco" class="form-control rounded-xs" placeholder="Rua X..." />
        <label class="color-theme form-label-always-active font-10 opacity-50">Rua</label>
      </div>



      <div class="row">
        <div class="col-4">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="numero" id="numero" class="form-control rounded-xs" placeholder="1154" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Número</label>
          </div>
        </div>

        <div class="col-8">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="bairro" id="bairro" class="form-control rounded-xs" placeholder="Bairro X" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Bairro</label>
          </div>
        </div>

      </div>





      <div class="row">
        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-geo-alt font-16"></i>
            <input type="text" name="cidade" id="cidade" class="form-control rounded-xs" placeholder="Salvador" />
            <label class="color-theme form-label-always-active font-10 opacity-50">Cidade</label>
          </div>
        </div>

        <div class="col-6">
          <div class="form-custom form-label form-icon mb-3">
            <i class="bi bi-check-circle font-13"></i>
            <select name="estado" id="estado" class="form-select rounded-xs" aria-label="Floating label select example">
              <option value="0">Selecionar Estado</option>
              <option value="">Selecionar</option>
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



      <input type="hidden" name="id" id="id">




      <button id="btn_salvar" name="btn_salvar"
        class="btn btn-full gradient-green rounded-xs text-uppercase font-700 w-100 btn-s mt-2"
        type="submit">Salvar</button>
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
                <td class="color-highlight">Tipo Pessoa:</td>
                <td id="pessoa_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">CPF / CNPJ:</td>
                <td id="cpf_dados"></td>
              </tr>

              <tr class="border-fade-blue">
                <td class="color-highlight">Cadastrado:</td>
                <td id="data_dados"></td>
              </tr>

              <tr class="border-fade-blue">
                <td class="color-highlight">Ativo:</td>
                <td id="ativo_dados"></td>
              </tr>
              <tr class="border-fade-blue">
                <td class="color-highlight">Rua:</td>
                <td id="endereco_dados"></td>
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



        </div>

      </div>
    </div>
  </div>
</div>






<!--BOTÃO PARA CHAMAR A MODAL CONTAS -->
<a style="display:none" href="#" data-bs-toggle="offcanvas" data-bs-target="#menu-share-contas" class="list-group-item"
  id="btn_contas">
</a>

<!-- MODAL CONTAS -->
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:35%" id="menu-share-contas">
  <div class="content ">
    <div class="d-flex pb-2">

      <div class="align-self-center">
        <h1 class="font-14 color-highlight font-700 text-uppercase" id="titulo_contas"></h1>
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

            <div method="post" id="listar_contas"></div>

            <input type="hidden" id="id_contas">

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
<div class="offcanvas offcanvas-top rounded-m offcanvas-detached" style="height:58%;" id="menu-share-baixar">
  <div class="content ">
    <div class="d-flex pb-0">
      <div class="align-self-center">
        <h1 class="font-14 color-highlight font-700 text-uppercase" id="titulo_baixar"></h1>
      </div>
      <div class="align-self-center ms-auto">
        <a href="#" data-bs-dismiss="offcanvas" class="icon icon-m" id="btn_fechar_baixar" onclick="abrContas()"><i
            class="bi bi-x-circle-fill color-red-dark font-18 me-n4"></i></a>
      </div>
    </div>

    <div class="card overflow-visible rounded-xs">
      <div class="content mb-1">
        <div class="table-responsive">


          <form id="form_baixar_cliente" method="post">


            <div class="row mt-2">
              <div class="col-6">
                <div class="form-custom form-label form-icon mb-3">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="valor-baixar" id="valor-baixar" class="form-control rounded-xs"
                      onkeyup="totalizar()" value="" required />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Valor <small><small>(Total /
                          Parcial)</small></small> </label>
                  </div>
                </div>
              </div>
              <div class="col-6">

                <div class="form-custom form-label  mb-3">
                  <select name="saida-baixar" id="saida-baixar" required onchange="calcularTaxa()"
                    class="form-select rounded-xs" aria-label="Floating label select example">
                    <?php
                    $query = $pdo->query("SELECT * from formas_pgto order by id desc");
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
                  <label class="olor-theme form-label-always-active font-10 opacity-50">Fora PGTO</label>
                </div>





              </div>
            </div>





            <div class="row">
              <div class="col-6">
                <div class="form-custom form-label form-icon mb-3">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="valor-multa" id="valor-multa" class="form-control rounded-xs"
                      onkeyup="totalizar()" placeholder="Ex 15.00" value="0" />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Multa</label>
                  </div>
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


            <div class="row">
              <div class="col-6">
                <div class="form-custom form-label form-icon mb-3">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-currency-dollar font-16"></i>
                    <input type="text" name="valor-desconto" id="valor-desconto" class="form-control rounded-xs"
                      onkeyup="totalizar()" placeholder="Ex 15.00" value="0" />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Desconto</label>
                  </div>
                </div>
              </div>

              <div class="col-6">
                <div class="form-custom form-label form-icon mb-3">
                  <i class="bi bi-currency-dollar font-16"></i>
                  <input type="text" name="valor-taxa" id="valor-taxa" class="form-control rounded-xs"
                    onkeyup="totalizar()" placeholder="" value="" />
                  <label class="color-theme form-label-always-active font-10 opacity-50">Taxa PGTO</label>
                </div>
              </div>
            </div>


            <div class="row">
              <div class="col-6">
                <div class="form-custom form-label form-icon mb-3">
                  <div class="form-custom form-label form-icon mb-3">
                    <i class="bi bi-calendar-date font-16"></i>
                    <input type="date" name="data-baixar" id="data-baixar" class="form-control rounded-xs"
                      onkeyup="totalizar()" value="<?php echo $data_atual ?>" />
                    <label class="color-theme form-label-always-active font-10 opacity-50">Data Baixa</label>
                  </div>
                </div>
              </div>

              <div class="col-6">
                <div class="form-custom form-label form-icon mb-3">
                  <i class="bi bi-currency-dollar font-16"></i>
                  <input type="text" name="subtotal" id="subtotal" class="form-control rounded-xs" onkeyup="totalizar()"
                    placeholder="" value="" readonly />
                  <label class="color-theme form-label-always-active font-10 opacity-50">SubTotal</label>
                </div>
              </div>
            </div>


            <button id="btn_salvar_baixar" name="btn_salvar_baixar"
              class="btn btn-full gradient-green rounded-xs text-uppercase font-700 w-100 btn-s mt-2 mb-3"
              type="submit">Salvar</button>


            <input type="hidden" name="id-baixar" id="id-baixar">



          </form>


        </div>
      </div>
    </div>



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
  function editar(id, nome, email, telefone, endereco, cpf, numero, bairro, cidade, estado, cep, tipo_pessoa, data_nasc) {
    $('#mensagem').text('');
    $('#titulo_inserir').text('EDITAR REGISTRO');


    $('#id').val(id);
    $('#nome').val(nome);
    $('#email').val(email);
    $('#telefone').val(telefone);
    $('#endereco').val(endereco);
    $('#cpf').val(cpf);
    $('#numero').val(numero);
    $('#bairro').val(bairro);
    $('#cidade').val(cidade);
    $('#estado').val(estado).change();
    $('#cep').val(cep);
    $('#tipo_pessoa').val(tipo_pessoa).change();
		$('#data_nasc').val(data_nasc); 



    $('#btn_novo_editar').click();
  }



</script>



<script type="text/javascript">



  function mostrar(nome, email, telefone, endereco, data_cad, cpf, numero, bairro, cidade, estado, cep, tipo_pessoa, data_nasc) {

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
    $('#data_dados').text(data_cad);
    $('#cpf_dados').text(cpf);
    $('#numero_dados').text(numero);
    $('#bairro_dados').text(bairro);
    $('#cidade_dados').text(cidade);
    $('#estado_dados').text(estado);
    $('#cep_dados').text(cep);
    $('#pessoa_dados').text(tipo_pessoa);
		$('#data_nasc_dados').text(data_nasc);

    botao.click();
  }


  function limparCampos() {
    $('#id').val('');
    $('#nome').val('');
    $('#email').val('');
    $('#telefone').val('');
    $('#endereco').val('');
    $('#cpf').val('');
    $('#numero').val('');
    $('#bairro').val('');
    $('#cidade').val('');
    $('#estado').val('').change();
    $('#cep').val('');
    $('#tipo_pessoa').val('Física').change();
		$('#data_nasc').val('');	

  }


  function paginar(pag, busca) {
    $('#input_pagina').val(pag);
    $('#input_buscar').val(busca);
    $('#paginacao').click();
  }




  function mostrarContas(nome, id) {

    const botao = document.getElementById('btn_contas');

    $('#titulo_contas').text(nome);
    $('#id_contas').val(id);

    botao.click();

    listarDebitos(id);

  }


  function abrContas() {
    const botao = document.getElementById('btn_contas');
    botao.click();
  }




  function listarDebitos(id) {

    $.ajax({
      url: 'paginas/' + pag + "/listar_debitos.php",
      method: 'POST',
      data: { id },
      dataType: "html",

      success: function (result) {
        $("#listar_contas").html(result);
      }
    });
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
      url: 'paginas/receber/calcular_taxa.php',
      method: 'POST',
      data: { valor, pgto },
      dataType: "html",

      success: function (result) {
        $('#valor-taxa').val(result);
        totalizar();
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

<script type="text/javascript">
  function mudarPessoa() {
    var pessoa = $('#tipo_pessoa').val();
    if (pessoa == 'Física') {
      $('#cpf').mask('000.000.000-00');
      $('#cpf').attr("placeholder", "Insira CPF");
    } else {
      $('#cpf').mask('00.000.000/0000-00');
      $('#cpf').attr("placeholder", "Insira CNPJ");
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