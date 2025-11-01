<?php
require_once "admin/config.inc.php";
$id = $_GET['id'];

$stmt = $conexao->prepare("DELETE FROM fornecedores WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<p>Fornecedor excluído com sucesso!</p>";
    echo "<a href='?pg=fornecedores'>Voltar à lista</a>";
} else {
    echo "<p>Erro ao excluir: " . $stmt->error . "</p>";
}
