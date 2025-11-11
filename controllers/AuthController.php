<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$action = $_GET['action'] ?? $_POST['action'] ?? null;

// LOGIN
if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $_SESSION['flash'] = 'Preencha todos os campos.';
        redirect_to_page('login');
    }

    $stmt = $pdo->prepare('SELECT id, password FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        redirect_to_page('home');
    } else {
        $_SESSION['flash'] = 'Credenciais inválidas.';
        redirect_to_page('login');
    }
}

// LOGOUT
if ($action === 'logout') {
    session_destroy();
    redirect_to_page('home');
}

// REGISTER
if ($action === 'register') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        $_SESSION['flash'] = 'Preencha todos os campos.';
        redirect_to_page('register');
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $_SESSION['flash'] = 'Email já cadastrado.';
        redirect_to_page('register');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, $hash, 'reader']);

    $_SESSION['user_id'] = $pdo->lastInsertId();
    $_SESSION['flash'] = 'Conta criada com sucesso!';
    redirect_to_page('home');
}
