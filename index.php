<?php include "auth.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="hero">
    <nav class="top-nav">
        <div class="logo">📚 LibrarySys</div>

        <div class="menu">
            <a href="index.php">Home</a>
            <a href="add_book.php">Add Book</a>
            <a href="view_books.php">View Books</a>
            <a href="register_member.php">Register Member</a>
            <a href="borrow_book.php">Borrow Book</a>
            <a href="return_book.php">Return Book</a>
            <a href="borrow_records.php">Borrow Records</a>
			<a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="hero-content">
        <div class="hero-text">
            <h1>Library Management System</h1>
            <p>
                Manage books, register members, borrow books, return books,
                and track library records easily.
            </p>

            <div class="hero-buttons">
                <a href="view_books.php" class="btn primary">View Books</a>
                <a href="register_member.php" class="btn secondary">Register Member</a>
            </div>
        </div>

        <div class="hero-card">
            <h3>Quick Actions</h3>
            <a href="add_book.php">➕ Add New Book</a>
            <a href="borrow_book.php">📖 Borrow Book</a>
            <a href="return_book.php">↩ Return Book</a>
            <a href="borrow_records.php">📋 Borrow Records</a>
        </div>
    </div>
</header>

<section class="stats-section">
    <div class="stat-card">
        <h2>Books</h2>
        <p>Store and manage all library books.</p>
    </div>

    <div class="stat-card">
        <h2>Members</h2>
        <p>Register members before borrowing books.</p>
    </div>

    <div class="stat-card">
        <h2>Borrow</h2>
        <p>Track who borrowed each book.</p>
    </div>

    <div class="stat-card">
        <h2>Return</h2>
        <p>Update returned books and availability.</p>
    </div>
</section>

<section class="features-section">
    <h2>Main Functions</h2>

    <div class="features-grid">
        <div class="feature-box">
            <span>📘</span>
            <h3>Add Books</h3>
            <p>Manager can add book details such as title, author, category and quantity.</p>
        </div>

        <div class="feature-box">
            <span>👤</span>
            <h3>Register Members</h3>
            <p>New members can be registered before borrowing books from the library.</p>
        </div>

        <div class="feature-box">
            <span>🔍</span>
            <h3>View Books</h3>
            <p>Display all books and check available quantity easily.</p>
        </div>

        <div class="feature-box">
            <span>📋</span>
            <h3>Borrow Records</h3>
            <p>Manager can see member name, book name, borrow date and return status.</p>
        </div>
    </div>
</section>

<footer>
    <p>© 2026 Library Management System | Created for learning project</p>
</footer>

</body>
</html>