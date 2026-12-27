<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_books (title, pages) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['pages']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Book</h1>

    <form method="post">
        <label>Title: <input type="text" name="title" required></label>
        <label>Pages: <input type="number" name="pages" required></label>
        <button type="submit">Add</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
