<?php

include("auth/auth.php");
include("config/db.php");

$sql_books = "SELECT 
COUNT(*) AS total_books,
COUNT(DISTINCT category) AS total_categories,
SUM(quantity) AS total_quantity
FROM books";

$result_books = mysqli_query($conn, $sql_books);
$row_books = mysqli_fetch_assoc($result_books);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Bookstore Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="welcome-box">

    <div class="header-top">

        <div>
            <h1>Bookstore Management System</h1>
            <p>Welcome, <strong><?php echo $_SESSION['username']; ?></strong></p>
            <p>Manage books and monitor inventory.</p>
        </div>

        <div>
            <a href="auth/logout.php" class="logout-btn">Sign Out</a>
        </div>

    </div>

</div>

<div class="dashboard">

    <div class="card">
        <h2>Total Books</h2>
        <p><?php echo $row_books['total_books']; ?></p>
    </div>

    <div class="card">
        <h2>Total Categories</h2>
        <p><?php echo $row_books['total_categories']; ?></p>
    </div>

    <div class="card">
        <h2>Total Quantity in Stock</h2>
        <p><?php echo $row_books['total_quantity']; ?></p>
    </div>

</div>

<div class="quick-actions">

    <a href="add_book.php" class="btn">Add Book</a>

    <a href="view_books.php" class="btn">View Books</a>

    <a href="search.php" class="btn">Search Books</a>

</div>

</body>
</html>