<?php
require_once "admin/config.inc.php";
$id = $_GET['id'];

$stmt = $conexao->prepare("SELECT * FROM fornecedores WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$fornecedor = $result->fetch_assoc();
?>

<h1>Editar Fornecedor</h1>
<form action="?pg=fornecedores-alterar" method="post">
    <input type="hidden" name="id" value="<?= $fornecedor['id'] ?>">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($fornecedor['nome']) ?>"><br>
    <label>Email:</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($fornecedor['email']) ?>"><br>
    <label>Telefone:</label><br>
    <input type="text" name="telefone" value="<?= htmlspecialchars($fornecedor['telefone']) ?>"><br>
    <label>Cidade:</label><br>
    <input type="text" name="cidade" value="<?= htmlspecialchars($fornecedor['cidade']) ?>"><br>
    <label>Estado:</label><br>
    <input type="text" name="estado" value="<?= htmlspecialchars($fornecedor['estado']) ?>"><br><br>
    <input type="submit" value="Salvar">
</form>
