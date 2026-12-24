<?php
if (@$home == 'ocultar') {
  echo "<script>window.location='index'</script>";
  exit();
}

//total clientes
$query = $pdo->query("SELECT * from clientes");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_clientes = @count($res);

//total clientes mes
$query = $pdo->query("SELECT * from clientes where data_cad >= '$data_inicio_mes' and data_cad <= '$data_final_mes'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$total_clientes_mes = @count($res);

$total_pagar_vencidas = 0;
$query = $pdo->query("SELECT * from pagar where vencimento < curDate() and pago != 'Sim'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$contas_pagar_vencidas = @count($res);
for ($i = 0; $i < $contas_pagar_vencidas; $i++) {
  $valor_1 = $res[$i]['valor'];
  $total_pagar_vencidas += $valor_1;
}
$total_pagar_vencidasF = @number_format($total_pagar_vencidas, 2, ',', '.');



$total_receber_vencidas = 0;
$query = $pdo->query("SELECT * from receber where vencimento < curDate() and pago != 'Sim'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$contas_receber_vencidas = @count($res);
for ($i = 0; $i < $contas_receber_vencidas; $i++) {
  $valor_2 = $res[$i]['valor'];
  $total_receber_vencidas += $valor_2;
}
$total_receber_vencidasF = @number_format($total_receber_vencidas, 2, ',', '.');


//total recebidas mes
$total_recebidas_mes = 0;
$query = $pdo->query("SELECT * from receber where data_pgto >= '$data_inicio_mes' and data_pgto <= '$data_final_mes' and pago = 'Sim'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$contas_recebidas_mes = @count($res);
for ($i = 0; $i < $contas_recebidas_mes; $i++) {
  $valor_3 = $res[$i]['valor'];
  $total_recebidas_mes += $valor_3;
}
$total_recebidas_mesF = @number_format($total_recebidas_mes, 2, ',', '.');

//total contas pagas mes
$total_pagas_mes = 0;
$query = $pdo->query("SELECT * from pagar where data_pgto >= '$data_inicio_mes' and data_pgto <= '$data_final_mes' and pago = 'Sim'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$contas_pagas_mes = @count($res);
for ($i = 0; $i < $contas_pagas_mes; $i++) {
  $valor_4 = $res[$i]['valor'];
  $total_pagas_mes += $valor_4;
}
$total_pagas_mesF = @number_format($total_pagas_mes, 2, ',', '.');


$total_saldo_mes = $total_recebidas_mes - $total_pagas_mes;
$total_saldo_mesF = @number_format($total_saldo_mes, 2, ',', '.');
if ($total_saldo_mes >= 0) {
  $classe_saldo = 'green';

} else {
  $classe_saldo = 'red';

}






//total recebidas dia
$total_recebidas_dia = 0;
$query = $pdo->query("SELECT * from receber where data_pgto = curDate() and pago = 'Sim'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$contas_recebidas_dia = @count($res);
for ($i = 0; $i < $contas_recebidas_dia; $i++) {
  $valor_3 = $res[$i]['valor'];
  $total_recebidas_dia += $valor_3;
}
$total_recebidas_diaF = @number_format($total_recebidas_dia, 2, ',', '.');

//total contas pagas dia
$total_pagas_dia = 0;
$query = $pdo->query("SELECT * from pagar where data_pgto = curDate() and pago = 'Sim'");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$contas_pagas_dia = @count($res);
for ($i = 0; $i < $contas_pagas_dia; $i++) {
  $valor_4 = $res[$i]['valor'];
  $total_pagas_dia += $valor_4;
}
$total_pagas_diaF = @number_format($total_pagas_dia, 2, ',', '.');


$total_saldo_dia = $total_recebidas_dia - $total_pagas_dia;
$total_saldo_diaF = @number_format($total_saldo_dia, 2, ',', '.');
if ($total_saldo_dia >= 0) {
  $classe_saldo_dia = 'green';
  $seta_saldo = 'up3.png';
} else {
  $classe_saldo_dia = 'red';
  $seta_saldo = 'down3.png';
}





//tarefas
$query = $pdo->query("SELECT * from tarefas where usuario = '$id_usuario' and status = 'Agendada' and data <= curDate() and hora < curTime() order by id desc");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$tarefas_atrasadas = @count($res);

$query = $pdo->query("SELECT * from tarefas where usuario = '$id_usuario' and status = 'Agendada' order by id desc");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$tarefas_pendentes = @count($res);


$query = $pdo->query("SELECT * from tarefas where usuario = '$id_usuario' and data = curDate() order by id desc");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$tarefas_agendadas_hoje = @count($res);


//Tarefas Concluidas
$query = $pdo->query("SELECT * from tarefas where usuario = '$id_usuario' and status = 'Concluída' and data = curDate() order by id desc");
$res = $query->fetchAll(PDO::FETCH_ASSOC);
$tarefas_concluidas_hoje = @count($res);




?>


<!-- CARDS -->
<div class="page-content header-clear-medium">

  <!-- CARD 01 -->
  <div class="" style="float:left; width:50%;">
    <div class="card" style="  margin-left:4px; margin-top:3px; margin-right:3px; padding:5px; box-shadow: 2px 2px 0px 0px rgba(0, 0, 0, 0.1); border-radius:4px">
      <a href="clientes" onclick="navigateToPage(event, 'clientes')">
        <img style="float:right;" src="images/cards/clientes.png" width="40px" />
        <span style="float:left; color:#939393; margin-left:0px; font-size: 9px" class="font-700">CLIENTES CADASTRADOS</span><br>
        <span style="font-size: 19px; color:blue; margin-left:0; float:left; "><?php echo $total_clientes ?></span><br>
        <div
          style="border-top:1px solid #c7c5c5; text-align: right; margin-top: 7px; margin-right: 8px; width:100%; padding:2px">
          <span style="color:#939393; margin-left:0px; font-size: 10px; padding: 2px;" class="font-700"> CADASTRADOS MÊS
            <img style="margin-left: 0px; margin-left:2px; margin-top:4px;" src="images/cards/up3.png" width="6px" />
          </span>
          <span
            style="color: blue; font-size: 14px; margin-left: 5px; margin-right: 8px; "><?php echo $total_clientes_mes ?>
          </span>
        </div>
      </a>
    </div>
  </div>


  <!-- CARD 02 -->
  <div class="" style="float:right; width:50%;">
    <div class="card"
      style="  margin-left:4px; margin-top:3px; margin-right:3px; padding:5px; box-shadow: 2px 2px 0px 0px rgba(0, 0, 0, 0.1); border-radius:4px">
      <a href="receber" onclick="navigateToPage(event, 'receber')">
        <img style="float:right;" src="images/cards/financ.png" width="35px" />
        <span style="float:left; color:#939393; margin-left:0px; font-size: 9px" class="font-700">SALDO TOTAL MÊS</span><br>
        <span style="font-size: 19px; margin-left:0; float:left; color:<?php echo $classe_saldo ?>">R$
          <?php echo $total_saldo_mesF ?></span><br>
        <div
          style="border-top:1px solid #c7c5c5; text-align: right; margin-top: 7px; margin-right: 8px; width:100%; padding:2px">
          <span style="color:#939393; margin-left:0px; font-size: 10px; padding: 2px;" class="font-700"> SALDO HOJE
            <img style="margin-left: 0px; margin-left:2px; margin-top:4px;" src="images/cards/<?php echo $seta_saldo ?>"
              width="6px" /> </span>
          <span style="font-size: 14px; margin-left: 5px; margin-right: 8px; color:<?php echo $classe_saldo_dia ?>">R$
            <?php echo $total_saldo_diaF ?>
          </span>
        </div>
      </a>
    </div>
  </div>



  <!-- CARD 03 -->
  <div class="" style="float:left; width:50%;">
    <div class="card"
      style="  margin-left:4px; margin-top:3px; margin-right:3px; padding:5px; box-shadow: 2px 2px 0px 0px rgba(0, 0, 0, 0.1); border-radius:4px">
      <a href="pagar" onclick="navigateToPage(event, 'pagar')">
        <img style="float:right;" src="images/cards/financeiro_negativo.png" width="42px" />
        <span style="float:left; color:#939393; margin-left:0px; font-size: 9px" class="font-700">DESPESAS VENCIDAS</span><br>
        <span style="font-size: 19px; color:red; margin-left:0; float:left; ">R$
          <?php echo $total_pagar_vencidasF ?></span><br>
        <div
          style="border-top:1px solid #c7c5c5; text-align: right; margin-top: 7px; margin-right: 8px; width:100%; padding:2px">
          <span style="color:#939393; margin-left:0px; font-size: 10px; padding: 2px;" class="font-700"> PAGAR VENCIDAS
            <img style="margin-left: 0px; margin-left:2px; margin-top:4px;" src="images/cards/down3.png" width="6px" />
          </span>
          <span
            style="color: red; font-size: 14px; margin-left: 5px; margin-right: 8px; "><?php echo $contas_pagar_vencidas ?>
          </span>
        </div>
      </a>
    </div>
  </div>


  <!-- CARD 04 -->
  <div class="" style="float:right; width:50%;">
    <div class="card"
      style="  margin-left:4px; margin-top:3px; margin-right:3px; padding:5px; box-shadow: 2px 2px 0px 0px rgba(0, 0, 0, 0.1); border-radius:4px">
      <a href="receber" onclick="navigateToPage(event, 'receber')">
        <img style="float:right;" src="images/cards/financeiro_positivo.png" width="42px" />
        <span style="float:left; color:#939393; margin-left:0px; font-size: 9px" class="font-700">RECEBER
          VENCIDAS</span><br>
        <span style="font-size: 19px; color:green; margin-left:0; float:left;">R$
          <?php echo $total_receber_vencidasF ?></span><br>
        <div
          style="border-top:1px solid #c7c5c5; text-align: right; margin-top: 7px; margin-right: 8px; width:100%; padding:2px">
          <span style="color:#939393; margin-left:0px; font-size: 10px; padding: 2px;" class="font-700">
            RECEBER VENCIDAS
            <img style="margin-left: 0px; margin-left:2px; margin-top:4px;" src="images/cards/up3.png" width="6px" />
          </span>
          <span
            style="font-size: 14px; margin-left: 5px; margin-right: 8px; color:green"><?php echo $contas_receber_vencidas ?>
          </span>
        </div>
      </a>
    </div>
  </div>



  <!-- CARD 05 -->
  <div class="" style="float:left; width:50%;">
    <div class="card"
      style="  margin-left:4px; margin-top:3px; margin-right:3px; padding:5px; box-shadow: 2px 2px 0px 0px rgba(0, 0, 0, 0.1); border-radius:4px">
      <a href="pagar" onclick="navigateToPage(event, 'pagar')">
        <img style="float:right;" src="images/cards/data.png" width="35px" />
        <span style="float:left; color:#939393; margin-left:0px; font-size: 9px" class="font-700">TAREFAS PENDENTES</span><br>
        <span
          style="font-size: 19px; color:red; margin-left:0; float:left; "><?php echo @$tarefas_pendentes ?></span><br>
        <div
          style="border-top:1px solid #c7c5c5; text-align: right; margin-top: 7px; margin-right: 8px; width:100%; padding:2px">
          <span style="color:#939393; margin-left:0px; font-size: 10px; padding: 2px;" class="font-700"> ATRASADAS
            <img style="margin-left: 0px; margin-left:2px; margin-top:4px;" src="images/cards/down3.png" width="6px" />
          </span>
          <span
            style="color: red; font-size: 14px; margin-left: 5px; margin-right: 8px; "><?php echo @$tarefas_atrasadas ?>
          </span>
        </div>
      </a>
    </div>
  </div>


  <!-- CARD 06 -->
  <div class="" style="float:right; width:50%;">
    <div class="card"
      style="  margin-left:4px; margin-top:3px; margin-right:3px; padding:5px; box-shadow: 2px 2px 0px 0px rgba(0, 0, 0, 0.1); border-radius:4px">
      <a href="receber" onclick="navigateToPage(event, 'receber')">
        <img style="float:right;" src="images/cards/data.png" width="35px" />
        <span style="float:left; color:#939393; margin-left:0px; font-size: 9px" class="font-700">TAREFAS HOJE</span><br>
        <span
          style="font-size: 19px; color:green; margin-left:0; float:left;"><?php echo @$tarefas_agendadas_hoje ?></span><br>
        <div
          style="border-top:1px solid #c7c5c5; text-align: right; margin-top: 7px; margin-right: 8px; width:100%; padding:2px">
          <span style="color:#939393; margin-left:0px; font-size: 10px; padding: 2px;" class="font-700">
            CONCLUÍDAS HOJE
            <img style="margin-left: 0px; margin-left:2px; margin-top:4px;" src="images/cards/up3.png" width="6px" />
          </span>
          <span
            style="font-size: 14px; margin-left: 5px; margin-right: 8px; color:green"><?php echo @$tarefas_concluidas_hoje ?>
          </span>
        </div>
      </a>
    </div>
  </div>
</div>



<div class="page-content" style="margin-top: -35px">
  <div class="row text-center mb-0">
    <a href="funcionarios" class="col-6 pe-0" onclick="navigateToPage(event, 'funcionarios')">
      <div class="card card-style">
        <i class="bi bi-people-fill color-green-dark fa-3x mt-5"></i>
        <h4 class="pt-4">Funcionários</h4>
        <p class="font-11 opacity-50 mt-n1"></p>
      </div>
    </a>
    <a href="fornecedores" class="col-6 ps-0" onclick="navigateToPage(event, 'fornecedores')">
      <div class="card card-style ms-2 mb-3">
        <i class="bi bi-bag-plus-fill color-blue-dark fa-3x mt-5"></i>
        <h4 class="pt-4">Fornecedores</h4>
        <p class="font-11 opacity-50 mt-n1"></p>
      </div>
    </a>
    <a href="pagar" class="col-6 pe-0" onclick="navigateToPage(event, 'pagar')">
      <div class="card card-style me-2 mb-2">
        <i class="bi bi-wallet2 color-magenta-dark fa-3x mt-5"></i>
        <h4 class="pt-4">Contas a Pagar</h4>
        <p class="font-11 opacity-50 mt-n1"></p>
      </div>
    </a>
    <a href="receber" class="col-6 ps-0" onclick="navigateToPage(event, 'receber')">
      <div class="card card-style ms-2 mb-3">
        <i class="bi bi-cash-coin color-brown-dark fa-3x mt-5"></i>
        <h4 class="pt-4">Contas a Receber</h4>
        <p class="font-11 opacity-50 mt-n1"></p>
      </div>
    </a>
  </div>
</div>


<!-- Fim do conteúdo da página-->