<?php
require_once __DIR__ . '/../../config/db.php';
$user = current_user($pdo);
?><!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Biblioteca Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Biblioteca</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?p=books">Livros</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?p=dashboard">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?p=logout">Sair</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="index.php?p=login">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?p=register">Registrar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="alert alert-info"><?php echo e($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
<?php endif; ?>
