<?php

include("conexao.php");

if(isset($_POST['enviar'])){

$nome =
$_POST['nome'];

$email =
$_POST['email'];

$mensagem =
$_POST['mensagem'];

$sql =
"INSERT INTO contatos
(nome,email,mensagem)
VALUES
(
'$nome',
'$email',
'$mensagem'
)";

mysqli_query(
$conexao,
$sql
);

echo "Mensagem enviada!";
}

?>

<form method="POST">

<input
type="text"
name="nome"
placeholder="Nome">

<br><br>

<input
type="email"
name="email"
placeholder="Email">

<br><br>

<textarea
name="mensagem">
</textarea>

<br><br>

<button
name="enviar">
Enviar
</button>

</form>