<?php
require_once "admin/config.inc.php";

// Consulta todos os fornecedores
$sql = "SELECT * FROM fornecedores ORDER BY id DESC";
$result = mysqli_query($conexao, $sql);
?>

<h1>Gestão de Fornecedores</h1>
<a href="?pg=fornecedores-cadastrar" class="btn btn-success">+ Novo Fornecedor</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Telefone</th>
        <th>Cidade</th>
        <th>Estado</th>
        <th>Ações</th>
    </tr>

    <?php while($f = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $f['id'] ?></td>
        <td><?= htmlspecialchars($f['nome']) ?></td>
        <td><?= htmlspecialchars($f['email']) ?></td>
        <td><?= htmlspecialchars($f['telefone']) ?></td>
        <td><?= htmlspecialchars($f['cidade']) ?></td>
        <td><?= htmlspecialchars($f['estado']) ?></td>
        <td>
            <a href="?pg=fornecedores-editar&id=<?= $f['id'] ?>">Editar</a> |
            <a href="?pg=fornecedores-excluir&id=<?= $f['id'] ?>" onclick="return confirm('Deseja excluir?')">Excluir</a>
        </td>
    </tr>
    <?php } ?>
</table>
