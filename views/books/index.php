<?php
include 'views/layout/header.php';
$user = current_user($pdo);
// busca simples
$q = trim($_GET['q'] ?? '');
if ($q) {
    $stmt = $pdo->prepare('SELECT * FROM books WHERE title LIKE ? OR author LIKE ?');
    $stmt->execute(["%$q%","%$q%"]);
} else {
    $stmt = $pdo->query('SELECT * FROM books ORDER BY title');
}
$books = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between mb-3">
  <h2>Livros</h2>
  <?php if ($user && $user['role'] === 'admin'): ?>
    <a class="btn btn-success" href="index.php?p=books_create">Adicionar livro</a>
  <?php endif; ?>
</div>

<form class="mb-3" method="get" action="index.php">
  <input type="hidden" name="p" value="books">
  <div class="input-group">
    <input class="form-control" name="q" placeholder="Buscar por título ou autor" value="<?php echo e($q); ?>">
    <button class="btn btn-outline-secondary">Buscar</button>
  </div>
</form>

<table class="table table-striped">
  <thead><tr><th>Título</th><th>Autor</th><th>Gênero</th><th>Cópias</th><th>Ações</th></tr></thead>
  <tbody>
  <?php foreach ($books as $b): ?>
    <tr>
      <td><?php echo e($b['title']); ?></td>
      <td><?php echo e($b['author']); ?></td>
      <td><?php echo e($b['genre']); ?></td>
      <td><?php echo e($b['copies']); ?></td>
      <td>
        <?php if ($user): ?>
          <?php if ($user['role'] === 'admin'): ?>
            <a class="btn btn-sm btn-primary" href="index.php?p=books_edit&id=<?php echo $b['id']; ?>">Editar</a>
            <a class="btn btn-sm btn-danger" href="index.php?p=books_delete&id=<?php echo $b['id']; ?>" onclick="return confirm('Confirma?')">Excluir</a>
          <?php endif; ?>
          <a class="btn btn-sm btn-secondary" href="index.php?p=books&book_id=<?php echo $b['id']; ?>#emprestimo">Detalhes</a>
          <?php if ($b['copies'] > 0): ?>
            <a class="btn btn-sm btn-success" href="controllers/BookController.php?action=borrow&book_id=<?php echo $b['id']; ?>">Emprestar</a>
          <?php else: ?>
            <span class="badge bg-danger">Indisponível</span>
          <?php endif; ?>
        <?php else: ?>
          <a class="btn btn-sm btn-outline-primary" href="index.php?p=login">Login para ações</a>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<h3 id="emprestimo">Meus Empréstimos</h3>
<?php if ($user): 
  $stmt2 = $pdo->prepare('SELECT b.*,bo.title,bo.author FROM borrows b JOIN books bo ON b.book_id = bo.id WHERE b.user_id = ? ORDER BY b.borrow_date DESC');
  $stmt2->execute([$user['id']]);
  $my = $stmt2->fetchAll();
?>
  <table class="table">
    <thead><tr><th>Livro</th><th>Emprestado</th><th>Devolução</th><th>Retornado</th><th>Ação</th></tr></thead>
    <tbody>
    <?php foreach ($my as $m): ?>
      <tr>
        <td><?php echo e($m['title']); ?></td>
        <td><?php echo e($m['borrow_date']); ?></td>
        <td><?php echo e($m['due_date']); ?></td>
        <td><?php echo e($m['return_date'] ?? '-'); ?></td>
        <td>
          <?php if (empty($m['return_date'])): ?>
            <a class="btn btn-sm btn-warning" href="controllers/BookController.php?action=return&borrow_id=<?php echo $m['id']; ?>">Devolver</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include 'views/layout/footer.php'; ?>
