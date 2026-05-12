Library-Management-System

A simple Library Management System built using HTML, CSS, JavaScript, PHP, and MySQL.   This project helps a library manager manage books, members, borrow records, and return records.
This project helps a library manager manage books, members, borrow records, and return records.

Project Description

This system allows a manager/librarian to store books, register members, issue books to registered members, and track who borrowed each book.
Registered members can borrow books only if the book is available. The manager can view all borrow records, including borrow date, due date, return date, and status.


Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP Server

Main Features

- Manager login system
- Add new books
- View all books
- Register members
- Borrow books
- Return books
- View borrow records
- Track available book quantity
- Password hashing for manager account
- Session-based page protection
- Basic SQL injection protection using prepared statements

Project Folder Structure

library_system/
│
├── db.php
├── auth.php
├── login.php
├── logout.php
├── index.php
├── style.css
│
├── add_book.php
├── view_books.php
├── register_member.php
├── borrow_book.php
├── return_book.php
├── borrow_records.php
│
└── create_manager.php
