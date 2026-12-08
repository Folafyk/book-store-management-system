<?php

include("auth/auth.php");
include("config/db.php");

$id = $_GET['id'];

$sql = "SELECT * FROM books WHERE id = $id";
$result = mysqli_query($conn, $sql);
$book = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $published_year = $_POST['published_year'];
    $description = $_POST['description'];

    $sql = "UPDATE books SET
            title='$title',
            author='$author',
            isbn='$isbn',
            category='$category',
            price='$price',
            quantity='$quantity',
            published_year='$published_year',
            description='$description'
            WHERE id=$id";

    if(mysqli_query($conn, $sql))
    {
        header("Location: view_books.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Edit Book</h1>

<form method="post">

    <label>Book Title</label><br>
    <input type="text" name="title"
    value="<?php echo $book['title']; ?>" required><br><br>

    <label>Author</label><br>
    <input type="text" name="author"
    value="<?php echo $book['author']; ?>" required><br><br>

    <label>ISBN</label><br>
    <input type="text" name="isbn"
    value="<?php echo $book['isbn']; ?>" required><br><br>

    <label>Category</label><br>
    <input type="text" name="category"
    value="<?php echo $book['category']; ?>" required><br><br>

    <label>Price</label><br>
    <input type="number" step="0.01" name="price"
    value="<?php echo $book['price']; ?>" required><br><br>

    <label>Quantity</label><br>
    <input type="number" name="quantity"
    value="<?php echo $book['quantity']; ?>" required><br><br>

    <label>Published Year</label><br>
    <input type="number" name="published_year"
    value="<?php echo $book['published_year']; ?>" required><br><br>

    <label>Description</label><br>
    <textarea name="description"><?php echo $book['description']; ?></textarea><br><br>

    <input type="submit" name="update" value="Update Book">
    
</form>

</body>
</html>