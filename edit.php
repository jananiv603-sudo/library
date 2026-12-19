<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
$book = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $sql = "UPDATE books SET
            title='$title',
            author='$author',
            category='$category',
            quantity='$quantity'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>✏️ Edit Book Details</h1>

<form method="POST">

    <input type="text" name="title"
    value="<?php echo htmlspecialchars($book['title']); ?>" required>

    <input type="text" name="author"
    value="<?php echo htmlspecialchars($book['author']); ?>" required>

    <input type="text" name="category"
    value="<?php echo htmlspecialchars($book['category']); ?>">

    <input type="number" name="quantity"
    value="<?php echo $book['quantity']; ?>" min="0" required>

    <button type="submit" name="update">Update Book 💗</button>

</form>

<a href="index.php">← Back to Library</a>

</body>
</html>