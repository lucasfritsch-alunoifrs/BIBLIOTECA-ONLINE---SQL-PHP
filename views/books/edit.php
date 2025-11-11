<?php include 'views/layout/header.php';
$user = current_user($pdo);
if (!$user || $user['role'] !== 'admin') { header('Location: index.php?p=books'); exit; }
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) { header('Location: index.php?p=books'); exit; }
?>
<h2>Editar Livro</h2>
<form method="post" action="controllers/BookController.php?action=update">
  <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
  <div class="mb-3"><label>Título</label><input required name="title" class="form-control" value="<?php echo e($book['title']); ?>"></div>
  <div class="mb-3"><label>Autor</label><input required name="author" class="form-control" value="<?php echo e($book['author']); ?>"></div>
  <div class="mb-3"><label>Gênero</label><input name="genre" class="form-control" value="<?php echo e($book['genre']); ?>"></div>
  <div class="mb-3"><label>Ano</label><input name="year" type="number" class="form-control" value="<?php echo e($book['year']); ?>"></div>
  <div class="mb-3"><label>Cópias</label><input name="copies" type="number" class="form-control" value="<?php echo e($book['copies']); ?>"></div>
  <button class="btn btn-primary">Atualizar</button>
</form>
<?php include 'views/layout/footer.php'; ?>
