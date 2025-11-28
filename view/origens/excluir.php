<?php include __DIR__ . "/../include/header.php"; ?>
<h2>Excluir Origem</h2>
<p>Confirma exclusão de <strong><?php echo htmlspecialchars($origem['nome']); ?></strong>?</p>
<form method="post" action="">
  <input type="hidden" name="id" value="<?php echo htmlspecialchars($origem['id']); ?>">
  <button class="btn btn-danger" type="submit">Excluir</button>
  <a class="btn btn-secondary" href="index.php?rota=origem&acao=listar">Cancelar</a>
</form>
<?php include __DIR__ . "/../include/footer.php"; ?>
