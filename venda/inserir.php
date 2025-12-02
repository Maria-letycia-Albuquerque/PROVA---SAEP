<?php
include '../conexao.php';

$data = $_GET['data'];
$produto_vendido = $_GET['produto_vendido'];
$operacao = $_GET['operacao'];

$insert = "INSERT INTO venda VALUES('', '$data', '$produto_vendido', '$operacao')";
$result = $conn->query($insert);
?>