<?php
require_once "admin/config.inc.php";

$id = $_POST['id'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$cidade = $_POST['cidade'];
$estado = $_POST['estado'];

$sql = "UPDATE fornecedores SET nome=?, email=?, telefone=?, cidade=?, estado=? WHERE id=?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("sssssi", $nome, $email, $telefone, $cidade, $estado, $id);

if ($stmt->execute()) {
    echo "<p>Fornecedor atualizado com sucesso!</p>";
    echo "<a href='?pg=fornecedores'>Voltar à lista</a>";
} else {
    echo "<p>Erro ao atualizar: " . $stmt->error . "</p>";
}
