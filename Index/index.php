<?php

include("../conexao.php");

$total_clientes =
mysqli_num_rows(
mysqli_query(
$conexao,
"SELECT * FROM clientes"
)
);

$total_reservas =
mysqli_num_rows(
mysqli_query(
$conexao,
"SELECT * FROM reservas"
)
);

echo "<h1>Painel Admin</h1>";

echo "
Clientes:
$total_clientes
<br><br>
";

echo "
Reservas:
$total_reservas
";
?>