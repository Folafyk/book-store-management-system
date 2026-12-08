<?php

include("auth/auth.php");
include("config/db.php");

$sql = "SELECT * FROM books ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>View Books</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>View Books</h1>

<a href="index.php">Dashboard</a>
<a href="add_book.php">Add Book</a>

<br><br>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>ISBN</th>
        <th>Category</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Published Year</th>
        <th>Date Added</th>
        <th>Actions</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['author']; ?></td>
        <td><?php echo $row['isbn']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td><?php echo $row['quantity']; ?></td>
        <td><?php echo $row['published_year']; ?></td>
        <td><?php echo $row['date_added']; ?></td>

        <td>
            <a href="edit_book.php?id=<?php echo $row['id']; ?>">Edit</a>

            

            <a href="delete_book.php?id=<?php echo $row['id']; ?>"
            onclick="return confirm('Are you sure you want to delete this book?');">
            Delete
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>