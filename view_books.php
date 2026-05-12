<?php include "auth.php"; ?>
<?php
include "db.php";

$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>View Books</h1>
</div>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="add_book.php">Add Book</a>
    <a href="register_member.php">Register Member</a>
    <a href="borrow_book.php">Borrow Book</a>
    <a href="return_book.php">Return Book</a>
    <a href="borrow_records.php">Borrow Records</a>
</div>

<div class="container">
    <h2>Book List</h2>

    <table>
        <tr>
            <th>Book ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Total Quantity</th>
            <th>Available</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row["book_id"]; ?></td>
            <td><?php echo $row["title"]; ?></td>
            <td><?php echo $row["author"]; ?></td>
            <td><?php echo $row["category"]; ?></td>
            <td><?php echo $row["quantity"]; ?></td>
            <td><?php echo $row["available_quantity"]; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>