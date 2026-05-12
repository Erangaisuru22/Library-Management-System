<?php include "auth.php"; ?>
<?php
include "db.php";

$sql = "
    SELECT 
        br.borrow_id,
        m.name AS member_name,
        m.phone,
        b.title AS book_title,
        br.borrow_date,
        br.due_date,
        br.return_date,
        br.status
    FROM borrow_records br
    JOIN members m ON br.member_id = m.member_id
    JOIN books b ON br.book_id = b.book_id
    ORDER BY br.borrow_id DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrow Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Borrow Records</h1>
</div>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="add_book.php">Add Book</a>
    <a href="view_books.php">View Books</a>
    <a href="register_member.php">Register Member</a>
    <a href="borrow_book.php">Borrow Book</a>
    <a href="return_book.php">Return Book</a>
</div>

<div class="container">
    <h2>Who Borrowed Books?</h2>

    <table>
        <tr>
            <th>Borrow ID</th>
            <th>Member Name</th>
            <th>Phone</th>
            <th>Book Title</th>
            <th>Borrow Date</th>
            <th>Due Date</th>
            <th>Return Date</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row["borrow_id"]; ?></td>
            <td><?php echo $row["member_name"]; ?></td>
            <td><?php echo $row["phone"]; ?></td>
            <td><?php echo $row["book_title"]; ?></td>
            <td><?php echo $row["borrow_date"]; ?></td>
            <td><?php echo $row["due_date"]; ?></td>
            <td>
                <?php 
                if ($row["return_date"] == NULL) {
                    echo "Not Returned";
                } else {
                    echo $row["return_date"];
                }
                ?>
            </td>
            <td><?php echo $row["status"]; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>