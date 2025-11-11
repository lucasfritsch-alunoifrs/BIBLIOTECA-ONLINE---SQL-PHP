<?php include 'views/layout/header.php';
$user = current_user($pdo);
if (!$user || $user['role'] !== 'admin') { header('Location: index.php?p=books'); exit; }
?>
<h2>Adicionar Livro</h2>
<form method="post" action="controllers/BookController.php?action=create">
  <div class="mb-3"><label>Título</label><input required name="title" class="form-control"></div>
  <div class="mb-3"><label>Autor</label><input required name="author" class="form-control"></div>
  <div class="mb-3"><label>Gênero</label><input name="genre" class="form-control"></div>
  <div class="mb-3"><label>Ano</label><input name="year" type="number" class="form-control"></div>
  <div class="mb-3"><label>Cópias</label><input name="copies" type="number" value="1" class="form-control"></div>
  <button class="btn btn-primary">Salvar</button>
</form>
<?php include 'views/layout/footer.php'; ?>
