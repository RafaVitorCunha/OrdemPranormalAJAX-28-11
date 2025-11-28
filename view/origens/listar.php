<?php include __DIR__ . "/../include/header.php"; ?>
<h2>Origens</h2>

<a class="btn btn-primary mb-3" href="index.php?rota=origem&acao=inserir">Nova Origem</a>

<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($origens as $o): ?>
      <tr>
        <td><?php echo $o['id']; ?></td>
        <td><?php echo htmlspecialchars($o['nome']); ?></td>
        <td>
          <a href="index.php?rota=origem&acao=alterar&id=<?php echo $o['id']; ?>" class="btn btn-sm btn-warning">Alterar</a>
          <a href="index.php?rota=origem&acao=excluir&id=<?php echo $o['id']; ?>" class="btn btn-sm btn-danger">Excluir</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . "/../include/footer.php"; ?>
