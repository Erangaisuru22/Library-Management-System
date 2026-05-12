
<?php
include "auth.php";
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $author = trim($_POST["author"]);
    $category = trim($_POST["category"]);
    $quantity = intval($_POST["quantity"]);

    if ($quantity <= 0) {
        $message = "<div class='error'>Quantity must be greater than 0.</div>";
    } else {
        $sql = "INSERT INTO books (title, author, category, quantity, available_quantity)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssii", $title, $author, $category, $quantity, $quantity);

        if (mysqli_stmt_execute($stmt)) {
            $message = "<div class='success'>Book added successfully.</div>";
        } else {
            $message = "<div class='error'>Error adding book.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Add Book</h1>
</div>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="view_books.php">View Books</a>
    <a href="register_member.php">Register Member</a>
    <a href="borrow_book.php">Borrow Book</a>
    <a href="return_book.php">Return Book</a>
    <a href="borrow_records.php">Borrow Records</a>
</div>

<div class="container">
    <h2>Add New Book</h2>

    <?php echo $message; ?>

    <form method="POST">
        <label>Book Title</label>
        <input type="text" name="title" required>

        <label>Author</label>
        <input type="text" name="author" required>

        <label>Category</label>
        <input type="text" name="category">

        <label>Quantity</label>
        <input type="number" name="quantity" min="1" required>

        <button type="submit">Add Book</button>
    </form>
</div>

</body>
</html>