<?php

session_start();

include("conexao.php");

$id =
$_SESSION['id_cliente'];

$sql =
"SELECT *
FROM reservas
WHERE id_cliente=$id";

$resultado =
mysqli_query(
$conexao,
$sql
);

echo "<h1>Minhas Reservas</h1>";

while(
$reserva =
mysqli_fetch_assoc(
$resultado
)
){

echo "
Reserva Nº:
".$reserva['id_reserva'].
"<br><br>";

}
?>