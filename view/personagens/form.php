<?php
$val = $_POST;
if (!empty($personagem)) { $val = $personagem; }
?>
<form method="post" action="" enctype="multipart/form-data">
<?php if(isset($erro) && $erro !== ""): ?>
  <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
<?php endif; ?>
<?php if(isset($personagem['id'])): ?>
  <input type="hidden" name="id" value="<?php echo htmlspecialchars($personagem['id']); ?>">
<?php endif; ?>

<div class="mb-3">
  <label class="form-label">Nome</label>
  <input type="text" name="nome" class="form-control" value="<?php echo htmlspecialchars($val['nome'] ?? ""); ?>">
</div>

<div class="row">
  <div class="col-md-4 mb-3">
    <label class="form-label">Idade</label>
    <input type="number" name="idade" class="form-control" value="<?php echo htmlspecialchars($val['idade'] ?? ""); ?>">
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label">NEX</label>
    <input type="number" name="nex" class="form-control" value="<?php echo htmlspecialchars($val['nex'] ?? ""); ?>">
  </div>
  <div class="col-md-4 mb-3">
    <label class="form-label">Classe</label>
    <select name="classe_id" class="form-select">
      <option value="">-- selecione --</option>
      <?php foreach($classes as $c): ?>
        <option value="<?php echo $c['id']; ?>" <?php if(($val['classe_id'] ?? "") == $c['id']) echo 'selected'; ?>>
          <?php echo htmlspecialchars($c['nome']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
</div>

<div class="mb-3">
  <label class="form-label">Origem</label>
  <select name="origem_id" class="form-select">
    <option value="">-- selecione --</option>
    <?php foreach($origens as $o): ?>
      <option value="<?php echo $o['id']; ?>" <?php if(($val['origem_id'] ?? "") == $o['id']) echo 'selected'; ?>>
        <?php echo htmlspecialchars($o['nome']); ?>
      </option>
    <?php endforeach; ?>
  </select>
</div>

<div class="mb-3">
  <label class="form-label">História</label>
  <textarea name="historia" class="form-control" rows="4"><?php echo htmlspecialchars($val['historia'] ?? ""); ?></textarea>
</div>

<div class="mb-3">
  <label class="form-label">Imagem do personagem (JPG)</label>
  <input type="file" name="imagem" class="form-control" accept="image/jpeg">
  <small class="text-muted">Após salvar, a imagem será usada nos cards.</small>
</div>

<button class="btn btn-primary" type="button" >Salvar</button>
<a class="btn btn-secondary" href="index.php?rota=personagem&acao=listar">Cancelar</a>
</form>
