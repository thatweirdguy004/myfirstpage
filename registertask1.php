<?php


$conn = new PDO("mysql:host=localhost;dbname=testdb", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/* Library Book Registration System

Description: Students create a database to keep track of books in a small library.

Database & Table Details:

Database Name: library_db

Table Name: books

Table Structure:

Column Name	Data Type	Description
book_id	INT PRIMARY KEY	Unique ID for each book
title	VARCHAR(100)	Title of the book
author	VARCHAR(50)	Author name
published_year	YEAR	Year the book was published
genre	ENUM('Adventure', 'Historical Fiction', 'Mystery', 'Thriller', 'Fantasy', 'Science Fiction', 'Dystopian', 'Magical Realism', 'Romance', 'Contemporary Fiction', 'Coming-of-Age', 'Horror', 'Supernatural', 'Graphic Novels')	Book genre

CREATE TABLE books (
    book_id INT PRIMARY KEY,
    title VARCHAR(100),
    author VARCHAR(50),
    published_year YEAR,
    genre ENUM(
        'Adventure',
        'Historical Fiction',
        'Mystery',
        'Thriller',
        'Fantasy',
        'Science Fiction'
    )
);

//




?>

<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
    <h2>Register</h2>
    <form method="post">
        Username:<br>
        <input type="text" name="username" required><br>
        Email:<br>
        <input type="email" name="email" required><br>
        Password:<br>
        <input type="password" name="password" required><br><br>
        <input type="submit" name="submit" value="Register">
    </form>
</body>
</html>
