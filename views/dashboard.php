<?php
include 'views/layout/header.php';
$user = current_user($pdo);
if (!$user) { header('Location: index.php?p=login'); exit; }
?>
<h2>Dashboard</h2>
<p>Olá, <?php echo e($user['name']); ?> (<?php echo e($user['role']); ?>)</p>
<ul>
  <li><a href="index.php?p=books">Gerenciar/Ver livros</a></li>
  <li><a href="index.php?action=report">Exportar relatório (CSV)</a></li>
</ul>
<?php include 'views/layout/footer.php'; ?>
