<?php
require_once("../conexao.php");
@session_start();
$id_usuario = @$_SESSION['id'];


if (@$_SESSION['nivel'] != 'Administrador') {
  require_once("verificar_permissoes.php");
}


$query = $pdo->query("SELECT * from usuarios where id = '$id_usuario'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$linhas = @count($res);
if ($linhas > 0) {
  $nome_usuario = $res[0]['nome'];
  $nivel_usuario = $res[0]['nivel'];
  $foto_usuario = $res[0]['foto'];
}
?>
<div class="bg-theme mx-3 rounded-m shadow-m mt-3 mb-3">
  <div class="d-flex px-2 pb-2 pt-2">
    <div>
      <a href="#"><img src="../painel/images/perfil/<?php echo $foto_usuario ?>" width="45" class="rounded-s"
          alt="img"></a>
    </div>
    <div class="ps-2 align-self-center">
      <h5 class="ps-1 mb-0 line-height-xs pt-1"><?php echo $nome_usuario ?></h5>
      <h6 class="ps-1 mb-0 font-400 opacity-40"><?php echo $nivel_usuario ?></h6>
    </div>
    <div class="ms-auto">
      <a href="#" data-bs-toggle="dropdown" class="icon icon-m ps-3"><i
          class="bi bi-three-dots-vertical font-18 color-theme"></i></a>
      <div class="dropdown-menu  bg-transparent border-0 mt-n1 ms-3">
        <div class="card card-style rounded-m shadow-xl mt-1 me-1">
          <div class="list-group list-custom list-group-s list-group-flush rounded-xs px-3 py-1">
            <a data-bs-toggle="offcanvas" data-bs-target="#menu-perfil" href="#"
              class="color-theme opacity-70 list-group-item py-1"><strong class="font-500 font-12">Editar
                Perfil</strong><i class="bi bi-chevron-right"></i></a>
            <a data-bs-toggle="offcanvas" data-bs-target="#menu-config" href="#"
              class="color-theme opacity-70 list-group-item py-1"><strong
                class="font-500 font-12">Configurações</strong><i class="bi bi-chevron-right"></i></a>
            <a href="logout.php" class="color-theme opacity-70 list-group-item py-1"><strong
                class="font-500 font-12">Sair</strong><i class="bi bi-chevron-right"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>





<span class="menu-divider">NAVEGAÇÃO</span>
<div class="menu-list">
  <div class="card card-style rounded-m p-3 py-2 mb-0">
    <a href="index.php" id="nav-homes" onclick="navigateToPage(event, 'index')"><i class="gradient-night shadow-bg shadow-bg-xs bi bi-house-fill <?php echo @$home ?>"></i><span>Home</span>
      <i class="bi bi-chevron-right"></i>
    </a>

    <div class="<?php echo @$menu_pessoas ?>">
      <a data-bs-toggle="collapse" href="#collapse-list-1" aria-controls="collapse-list-1">
        <i class="gradient-blue shadow-bg shadow-bg-xs bi bi-person-fill"></i>
        <span>Pessoas</span>
        <i class="bi bi-chevron-right"></i>
      </a>
      <div id="collapse-list-1" class="collapse" style="background: #f5f5f5; border-radius: 10px">
        <span >
          <a href="clientes" class="<?php echo @$clientes ?>" onclick="navigateToPage(event, 'index')">
            <span class="font-12">Clientes</span>
            <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
          </a>
        </span>

        <span class="<?php echo @$usuarios ?>">
          <a href="usuarios" class="<?php echo @$usuarios ?>" onclick="navigateToPage(event, 'usuarios')">
            <span class="font-12">Usuários</span>
            <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
          </a>
        </span>
        <span class="<?php echo @$funcionarios ?>">
          <a href="funcionarios" class="<?php echo @$funcionarios ?>" onclick="navigateToPage(event, 'funcionarios')">
            <span class="font-12">Funcionários</span></s>
            <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
          </a>
        </span>
        <span class="<?php echo @$fornecedores ?>">
          <a href="fornecedores" class="" onclick="navigateToPage(event, 'fornecedores')">
            <span class="font-12">Fornecedores</span></s>
            <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
          </a>
        </span>

      </div>
    </div>



    <div class="<?php echo @$menu_cadastros ?>">
      <a data-bs-toggle="collapse" href="#collapse-list-3" aria-controls="collapse-list-3">
        <i class="gradient-yellow shadow-bg shadow-bg-xs fa-solid fa-sliders"></i>
        <span>Cadastros</span>
        <i class="bi bi-chevron-right"></i>
      </a>

      <div id="collapse-list-3" class="collapse" style="background: #f5f5f5; border-radius: 10px">
        <span class="<?php echo @$formas_pgto ?>">
          <a href="formas_pgto"  onclick="navigateToPage(event, 'formas_pgto')">
            <span class="font-12">Forma PGTO</span>
            <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
          </a>
        </span>
        <span class="<?php echo @$frequencias ?>">
          <a href="frequencias" class="<?php echo @$frequencias ?>" onclick="navigateToPage(event, 'frequencias')">
            <span class="font-12">Frequências</span>
            <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
          </a>
        </span>
        <span >
          <a href="cargos" class="<?php echo @$cargos ?>" onclick="navigateToPage(event, 'cargos')">
            <span class="font-12">Cargos</span></s>
            <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
          </a>
        </span>
        <?php if ($mostrar_acessos != 'Não') {
          ?>
          <span class="<?php echo @$grupo_acessos ?>">
            <a href="grupo_acessos" onclick="navigateToPage(event, 'grupo_acessos')">
              <span class="font-12">Grupos</span></s>
              <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
            </a>
          </span>
          <span class="<?php echo @$acessos ?>">
            <a href="acessos" onclick="navigateToPage(event, 'acessos')">
              <span class="font-12">Acessos</span></s>
              <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
            </a>
          </span>
        <?php } ?>

      </div>
    </div>



    <div class="<?php echo @$menu_financeiro ?>">
      <a data-bs-toggle="collapse" href="#collapse-list-2" aria-controls="collapse-list-2">
        <i class="gradient-green shadow-bg shadow-bg-xs bi bi-currency-exchange"></i>
        <span>Financeiro</span>
        <i class="bi bi-chevron-right"></i>
      </a>

      <div id="collapse-list-2" class="collapse" style="background: #f5f5f5; border-radius: 10px">
        <span class="<?php echo @$pagar ?>">
          <a href="pagar" onclick="navigateToPage(event, 'pagar')">
            <span class="font-12">Contas a Pagar</span>
            <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
          </a>
        </span>
        <span class="<?php echo @$receber ?>">
          <a href="receber" onclick="navigateToPage(event, 'receber')">
            <span class="font-12">Contas a Receber</span>
            <i class="bi bi-chevron-right" style="margin-right: 10px"></i>
          </a>
        </span>
      </div>
    </div>

    <span class="<?php echo @$tarefas ?>">
      <a href="tarefas" id="nav-comps" onclick="navigateToPage(event, 'tarefas')">
        <i class="gradient-magenta rounded-s bg-orange-dark fa-solid fa-list-check"></i><span>Tarefas</span>
        <i class="bi bi-chevron-right"></i>
      </a>
    </span>

     <span class="<?php echo @$anotacoes ?>">
      <a href="anotacoes" id="nav-comps" onclick="navigateToPage(event, 'anotacoes')"><i
          class="gradient-teal rounded-s bg-teal-dark bi bi-pencil-fill"></i>
          <span>Anotações</span>
        <i class="bi bi-chevron-right"></i>
      </a>
    </span>




  </div>
</div>

<span class="menu-divider mt-4">CONFIGURAÇÕES</span>
<div class="menu-list">
  <div class="card card-style rounded-m p-3 py-2 mb-0">
    <a href="" data-bs-toggle="offcanvas" data-bs-target="#menu-color">
      <i class="gradient-highlight shadow-bg shadow-bg-xs bi bi-palette-fill"></i>
      <span>Destaques</span>
      <i class="bi bi-chevron-right"></i>
    </a>
    <a href="#" data-toggle-theme data-trigger-switch="switch-1">
      <i class="gradient-dark shadow-bg shadow-bg-xs bi bi-moon-fill font-13"></i>
      <span>Dark Mode</span>
      <div class="form-switch ios-switch switch-green switch-s me-2">
        <input type="checkbox" data-toggle-theme class="ios-input" id="switch-1">
        <label class="custom-control-label" for="switch-1"></label>
      </div>
    </a>
  </div>
</div>




<span class="menu-divider mt-4"></span>
<div class="menu-content px-3">

</div>

<p class="text-center mb-0 mt-n3 pb-3 font-9 font-600 color-theme">Desvolvedor MonielSystemas <a href="https://wa.me/5577991062221" target="_blank"> <span class="font-8" style="color:blue">(77) 99106-2221</span><span class="copyright-year"></span>.</a></p>


