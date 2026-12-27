<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_books SET title = ?, pages = ? WHERE bookID = ?');
    $stmt->execute([$_POST['title'], $_POST['pages'], $_POST['bookID']]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM exam_books WHERE bookID = ?');
$stmt->execute([$_GET['id'] ?? 0]);
$book = $stmt->fetch();

if (!$book) {
    exit('Book not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Book</h1>

    <form method="post">
        <input type="hidden" name="bookID" value="<?= htmlspecialchars($book['bookID']) ?>">
        <label>Title: <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required></label>
        <label>Pages: <input type="number" name="pages" value="<?= htmlspecialchars($book['pages']) ?>" required></label>
        <button type="submit">Save</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
