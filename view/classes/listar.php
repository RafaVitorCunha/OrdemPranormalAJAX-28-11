<?php include __DIR__ . "/../include/header.php"; ?>
<h2>Classes</h2>
<a class="btn btn-primary mb-3" href="index.php?rota=classe&acao=inserir">Nova Classe</a>
<table class="table table-striped">
  <tr><th>ID</th><th>Nome</th><th>Ações</th></tr>
  <?php foreach($classes as $c): ?>
    <tr>
      <td><?php echo $c['id']; ?></td>
      <td><?php echo htmlspecialchars($c['nome']); ?></td>
      <td>
        <a href="index.php?rota=classe&acao=alterar&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-warning">Alterar</a>
        <a href="index.php?rota=classe&acao=excluir&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger">Excluir</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
<?php include __DIR__ . "/../include/footer.php"; ?>
