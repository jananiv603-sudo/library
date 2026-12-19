<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO books (title, author, category, quantity)
            VALUES ('$title', '$author', '$category', '$quantity')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add a Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>📚 Add a New Book 🌷</h1>

    <form method="POST">
        <input type="text" name="title" placeholder="Book Title" required>
        <input type="text" name="author" placeholder="Author Name" required>
        <input type="text" name="category" placeholder="Category">
        <input type="number" name="quantity" placeholder="Quantity" min="0" required>

        <button type="submit" name="submit">Add Book ✨</button>
    </form>

    <a href="index.php">← Back to Library</a>

</body>
</html>