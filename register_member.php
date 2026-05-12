<?php include "auth.php"; ?>
<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $register_date = date("Y-m-d");

    $sql = "INSERT INTO members (name, email, phone, register_date)
            VALUES ('$name', '$email', '$phone', '$register_date')";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='success'>Member registered successfully.</div>";
    } else {
        $message = "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Member</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Register Member</h1>
</div>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="add_book.php">Add Book</a>
    <a href="view_books.php">View Books</a>
    <a href="borrow_book.php">Borrow Book</a>
    <a href="return_book.php">Return Book</a>
    <a href="borrow_records.php">Borrow Records</a>
</div>

<div class="container">
    <h2>Member Registration</h2>

    <?php echo $message; ?>

    <form method="POST">
        <label>Member Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email">

        <label>Phone</label>
        <input type="text" name="phone">

        <button type="submit">Register Member</button>
    </form>
</div>

</body>
</html>