<?php
require_once __DIR__ . '/../config/functions.php';
?><?php
require_once __DIR__ . '/../config/db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? null;
$user = current_user($pdo);

function require_login() {
    if (!is_logged_in()) {
        $_SESSION['flash'] = 'Faça login primeiro.';
        redirect_to_page('\1'); exit;
    }
}

if ($action === 'create') {
    require_login();
    if ($user['role'] !== 'admin') { $_SESSION['flash'] = 'Acesso negado.'; redirect_to_page('\1'); exit; }
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $year = intval($_POST['year'] ?? 0);
    $copies = intval($_POST['copies'] ?? 1);
    if (!$title || !$author) { $_SESSION['flash'] = 'Título e autor obrigatórios.'; redirect_to_page('\1'); exit; }
    $stmt = $pdo->prepare('INSERT INTO books (title,author,genre,year,copies) VALUES (?,?,?,?,?)');
    $stmt->execute([$title,$author,$genre,$year,$copies]);
    $_SESSION['flash'] = 'Livro criado.';
    redirect_to_page('\1'); exit;
}

if ($action === 'update') {
    require_login();
    if ($user['role'] !== 'admin') { $_SESSION['flash'] = 'Acesso negado.'; redirect_to_page('\1'); exit; }
    $id = intval($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $year = intval($_POST['year'] ?? 0);
    $copies = intval($_POST['copies'] ?? 1);
    if (!$id || !$title || !$author) { $_SESSION['flash'] = 'Dados inválidos.'; header('Location: index.php?p=books_edit&id='.$id); exit; }
    $stmt = $pdo->prepare('UPDATE books SET title=?,author=?,genre=?,year=?,copies=? WHERE id=?');
    $stmt->execute([$title,$author,$genre,$year,$copies,$id]);
    $_SESSION['flash'] = 'Livro atualizado.';
    redirect_to_page('\1'); exit;
}

if ($action === 'delete') {
    require_login();
    if ($user['role'] !== 'admin') { $_SESSION['flash'] = 'Acesso negado.'; redirect_to_page('\1'); exit; }
    $id = intval($_GET['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);
        $_SESSION['flash'] = 'Livro excluído.';
    }
    redirect_to_page('\1'); exit;
}

if ($action === 'borrow') {
    require_login();
    $book_id = intval($_GET['book_id'] ?? 0);
    if (!$book_id) { redirect_to_page('\1'); exit; }
    // verificar cópias disponíveis
    $stmt = $pdo->prepare('SELECT copies FROM books WHERE id=?');
    $stmt->execute([$book_id]);
    $b = $stmt->fetch();
    if (!$b || $b['copies'] <= 0) { $_SESSION['flash'] = 'Nenhuma cópia disponível.'; redirect_to_page('\1'); exit; }
    // criar empréstimo
    $borrow_date = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime('+7 days'));
    $stmt = $pdo->prepare('INSERT INTO borrows (user_id,book_id,borrow_date,due_date) VALUES (?,?,?,?)');
    $stmt->execute([$_SESSION['user_id'],$book_id,$borrow_date,$due_date]);
    // decrementar cópias
    $stmt = $pdo->prepare('UPDATE books SET copies = copies - 1 WHERE id = ?');
    $stmt->execute([$book_id]);
    $_SESSION['flash'] = 'Livro emprestado até ' . $due_date;
    redirect_to_page('\1'); exit;
}

if ($action === 'return') {
    require_login();
    $borrow_id = intval($_GET['borrow_id'] ?? 0);
    if (!$borrow_id) { redirect_to_page('\1'); exit; }
    $stmt = $pdo->prepare('SELECT * FROM borrows WHERE id = ?');
    $stmt->execute([$borrow_id]);
    $br = $stmt->fetch();
    if (!$br) { redirect_to_page('\1'); exit; }
    $stmt = $pdo->prepare('UPDATE borrows SET return_date = ? WHERE id = ?');
    $stmt->execute([date('Y-m-d'), $borrow_id]);
    // incrementar cópias
    $stmt = $pdo->prepare('UPDATE books SET copies = copies + 1 WHERE id = ?');
    $stmt->execute([$br['book_id']]);
    $_SESSION['flash'] = 'Livro devolvido.';
    redirect_to_page('\1'); exit;
}

if ($action === 'report') {
    require_login();
    // CSV export dos empréstimos ativos
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="emprestimos_ativos.csv"');
    $out = fopen('php://output','w');
    fputcsv($out, ['Borrow ID','User','Email','Book','Borrow Date','Due Date','Return Date']);
    $stmt = $pdo->query('SELECT b.id,u.name,u.email,bo.title,b.borrow_date,b.due_date,b.return_date FROM borrows b JOIN users u ON b.user_id = u.id JOIN books bo ON b.book_id = bo.id');
    while ($row = $stmt->fetch()) {
        fputcsv($out, [$row['id'],$row['name'],$row['email'],$row['title'],$row['borrow_date'],$row['due_date'],$row['return_date']]);
    }
    fclose($out);
    exit;
}
redirect_to_page('\1'); exit;
