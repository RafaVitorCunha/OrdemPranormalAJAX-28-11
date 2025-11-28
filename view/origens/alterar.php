<?php include __DIR__ . "/../include/header.php"; ?>
<h2>Alterar Origem</h2>
<form method="post" action="">
  <?php if(isset($erro) && $erro !== ""): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
  <?php endif; ?>
  <div class="mb-3">
    <label class="form-label">Nome</label>
    <input type="text" name="nome" class="form-control" value="<?php echo htmlspecialchars($_POST['nome'] ?? $origem['nome'] ?? ""); ?>">
  </div>
  <button class="btn btn-primary" type="submit">Salvar</button>
  <a class="btn btn-secondary" href="index.php?rota=origem&acao=listar">Cancelar</a>
</form>
<?php include __DIR__ . "/../include/footer.php"; ?>
