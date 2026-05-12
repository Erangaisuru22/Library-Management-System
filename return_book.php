<?php include "auth.php"; ?>
<?php
include "db.php";

$message = "";

$borrowedBooks = mysqli_query($conn, "
    SELECT br.borrow_id, m.name, b.title
    FROM borrow_records br
    JOIN members m ON br.member_id = m.member_id
    JOIN books b ON br.book_id = b.book_id
    WHERE br.status = 'Borrowed'
");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $borrow_id = $_POST["borrow_id"];
    $return_date = date("Y-m-d");

    $recordQuery = mysqli_query($conn, "SELECT book_id FROM borrow_records WHERE borrow_id = '$borrow_id'");
    $record = mysqli_fetch_assoc($recordQuery);
    $book_id = $record["book_id"];

    $updateRecord = "UPDATE borrow_records 
                     SET return_date = '$return_date', status = 'Returned'
                     WHERE borrow_id = '$borrow_id'";

    if (mysqli_query($conn, $updateRecord)) {
        mysqli_query($conn, "UPDATE books 
                             SET available_quantity = available_quantity + 1 
                             WHERE book_id = '$book_id'");

        $message = "<div class='success'>Book returned successfully.</div>";
    } else {
        $message = "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Return Book</h1>
</div>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="add_book.php">Add Book</a>
    <a href="view_books.php">View Books</a>
    <a href="register_member.php">Register Member</a>
    <a href="borrow_book.php">Borrow Book</a>
    <a href="borrow_records.php">Borrow Records</a>
</div>

<div class="container">
    <h2>Return Book</h2>

    <?php echo $message; ?>

    <form method="POST">
        <label>Select Borrow Record</label>
        <select name="borrow_id" required>
            <option value="">Select Borrow Record</option>
            <?php while ($row = mysqli_fetch_assoc($borrowedBooks)) { ?>
                <option value="<?php echo $row['borrow_id']; ?>">
                    <?php echo "Borrow ID: " . $row['borrow_id'] . " | " . $row['name'] . " borrowed " . $row['title']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Return Book</button>
    </form>
</div>

</body>
</html>