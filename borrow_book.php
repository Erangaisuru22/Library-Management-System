<?php include "auth.php"; ?>
<?php
include "db.php";

$message = "";

$members = mysqli_query($conn, "SELECT * FROM members");
$books = mysqli_query($conn, "SELECT * FROM books WHERE available_quantity > 0");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST["member_id"];
    $book_id = $_POST["book_id"];
    $borrow_date = date("Y-m-d");
    $due_date = date("Y-m-d", strtotime("+7 days"));

    $checkBook = mysqli_query($conn, "SELECT available_quantity FROM books WHERE book_id = '$book_id'");
    $bookData = mysqli_fetch_assoc($checkBook);

    if ($bookData["available_quantity"] > 0) {
        $sql = "INSERT INTO borrow_records (member_id, book_id, borrow_date, due_date, status)
                VALUES ('$member_id', '$book_id', '$borrow_date', '$due_date', 'Borrowed')";

        if (mysqli_query($conn, $sql)) {
            mysqli_query($conn, "UPDATE books 
                                 SET available_quantity = available_quantity - 1 
                                 WHERE book_id = '$book_id'");

            $message = "<div class='success'>Book borrowed successfully.</div>";
        } else {
            $message = "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='error'>Book is not available.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Borrow Book</h1>
</div>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="add_book.php">Add Book</a>
    <a href="view_books.php">View Books</a>
    <a href="register_member.php">Register Member</a>
    <a href="return_book.php">Return Book</a>
    <a href="borrow_records.php">Borrow Records</a>
</div>

<div class="container">
    <h2>Borrow Book</h2>

    <?php echo $message; ?>

    <form method="POST">
        <label>Select Member</label>
        <select name="member_id" required>
            <option value="">Select Member</option>
            <?php while ($member = mysqli_fetch_assoc($members)) { ?>
                <option value="<?php echo $member['member_id']; ?>">
                    <?php echo $member['member_id'] . " - " . $member['name']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Select Book</label>
        <select name="book_id" required>
            <option value="">Select Book</option>
            <?php while ($book = mysqli_fetch_assoc($books)) { ?>
                <option value="<?php echo $book['book_id']; ?>">
                    <?php echo $book['book_id'] . " - " . $book['title'] . " Available: " . $book['available_quantity']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Borrow Book</button>
    </form>
</div>

</body>
</html>