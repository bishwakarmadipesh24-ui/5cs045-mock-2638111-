<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_books (title, pages) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['pages']]);
    header('Location: index.php');
    exit;
}

$books = $pdo->query('SELECT * FROM exam_books')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Books</h1>

    <form method="post">
        <label>Title: <input type="text" name="title" required></label>
        <label>Pages: <input type="number" name="pages" required></label>
        <button type="submit">Add</button>
    </form>

    <div class="cards">
        <?php foreach ($books as $book): ?>
            <div class="card">
                <p>ID: <?= htmlspecialchars($book['bookID']) ?></p>
                <p>Title: <?= htmlspecialchars($book['title']) ?></p>
                <p>Pages: <?= htmlspecialchars($book['pages']) ?></p>
                <a href="edit.php?id=<?= htmlspecialchars($book['bookID']) ?>">Edit</a>
                <form method="post" action="delete.php">
                    <input type="hidden" name="bookID" value="<?= htmlspecialchars($book['bookID']) ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
