<?php

include("auth/auth.php");
include("config/db.php");

$search = "";

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql = "SELECT * FROM books
            WHERE title LIKE '%$search%'
            OR author LIKE '%$search%'
            OR isbn LIKE '%$search%'";
}
else
{
    $sql = "SELECT * FROM books";
}

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Books</title>
    <link rel="Stylesheet" href="css/style.css">
</head>
<body>

<h1>Search Books</h1>

<form method="get">

    <input type="text"
           name="search"
           placeholder="Search by title, author or ISBN">

    <input type="submit" value="Search">

</form>

<br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>ISBN</th>
    <th>Category</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['author']; ?></td>
    <td><?php echo $row['isbn']; ?></td>
    <td><?php echo $row['category']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>