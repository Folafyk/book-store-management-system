<?php

include("auth/auth.php");
include("config/db.php");

$message = "";

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $published_year = $_POST['published_year'];
    $description = $_POST['description'];

    $checkISBN = "SELECT * FROM books WHERE isbn='$isbn'";
    $result = mysqli_query($conn, $checkISBN);

    if(mysqli_num_rows($result) > 0)
    {
        $message = "ISBN already exists.";
    }
    elseif($price <= 0)
    {
        $message = "Price must be greater than 0.";
    }
    elseif($quantity < 0)
    {
        $message = "Quantity cannot be negative.";
    }
    else
    {
        $sql = "INSERT INTO books
        (title, author, isbn, category, price, quantity, published_year, description)
        VALUES
        ('$title', '$author', '$isbn', '$category', '$price', '$quantity', '$published_year', '$description')";

        if(mysqli_query($conn, $sql))
        {
            $message = "Book added successfully.";
        }
        else
        {
            $message = "Error adding the book.";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Add Book</h1>

<p><?php echo $message; ?></p>

<form method="post">

    <label>Book Title</label><br>
    <input type="text" name="title" required><br><br>

    <label>Author</label><br>
    <input type="text" name="author" required><br><br>

    <label>ISBN</label><br>
    <input type="text" name="isbn" required><br><br>

    <label>Category</label><br>
    <input type="text" name="category" required><br><br>

    <label>Price</label><br>
    <input type="number" step="0.01" name="price" required><br><br>

    <label>Quantity</label><br>
    <input type="number" name="quantity" required><br><br>

    <label>Published Year</label><br>
    <input type="number" name="published_year" required><br><br>

    <label>Description</label><br>
    <textarea name="description"></textarea><br><br>

    <input type="submit" name="submit" value="Add Book">

</form>

<br>

<a href="index.php">Dashboard</a>

</body>
</html>