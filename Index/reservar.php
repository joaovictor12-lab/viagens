<?php

session_start();

include("conexao.php");

if(
!isset(
$_SESSION['id_cliente']
)
){
header(
"Location:login.php"
);
}

$id_pacote =
$_GET['id'];

$id_cliente =
$_SESSION['id_cliente'];

$sql =
"INSERT INTO reservas
(
id_cliente,
id_pacote,
quantidade_pessoas,
valor_total
)
VALUES
(
$id_cliente,
$id_pacote,
1,
0
)";

mysqli_query(
$conexao,
$sql
);

echo "
<h2>
Reserva realizada!
</h2>
";
?>