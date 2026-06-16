<?php
$host="localhost";
$usuario="root";
$senha="";
$banco="exploramundo";
$conexao=mysqli_connect($host,$usuario,$senha,$banco);
if(!$conexao){ die("Erro na conexão com o banco."); }
?>