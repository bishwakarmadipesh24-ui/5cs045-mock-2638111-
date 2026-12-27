<?php
require __DIR__ . '/connect.php';

// POST only, so a link or crawler can't delete rows
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM exam_books WHERE bookID = ?');
    $stmt->execute([$_POST['bookID']]);
}

header('Location: index.php');
exit;
