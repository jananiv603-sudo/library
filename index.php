<?php
include 'db.php';
$count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books");
$total = mysqli_fetch_assoc($count)['total'];
$search = $_GET['search'] ?? '';

$stmt = mysqli_prepare($conn, 
    "SELECT * FROM books WHERE title LIKE ? OR author LIKE ?"
);

$keyword = "%$search%";

mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

   <h1>📚 My Little Library 📖
<br>
<small>Every book opens a new world!</small>
</h1>
<form method="GET" class="search-form">
    <input 
        type="text" 
        name="search" 
        placeholder="🔍 Search by book title or author..."
        value="<?php echo htmlspecialchars($search); ?>"
    >

    <button type="submit">Search</button>
</form>
<div class="book-count">
    📚 Total Books: <?php echo $total; ?>
</div>
    <a href="add.php">Add New Book</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['author']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>
    <a href="delete.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Delete this book?')">🗑️ Delete</a>
</td>
        </tr>
        <?php } ?>

    </table>

</body>
</html>