<?php
require_once "admin/config.inc.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$cidade = $_POST['cidade'];
$estado = $_POST['estado'];

$sql = "INSERT INTO fornecedores (nome, email, telefone, cidade, estado)
        VALUES (?, ?, ?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("sssss", $nome, $email, $telefone, $cidade, $estado);

if ($stmt->execute()) {
    echo "<p>Fornecedor cadastrado com sucesso!</p>";
    echo "<a href='?pg=fornecedores'>Voltar à lista</a>";
} else {
    echo "<p>Erro ao cadastrar: " . $stmt->error . "</p>";
}
