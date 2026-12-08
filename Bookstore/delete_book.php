<?php

include("auth/auth.php");
include("config/db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "DELETE FROM books WHERE id = $id";

    if(mysqli_query($conn, $sql))
    {
        header("Location: view_books.php");
        exit();
    }
    else
    {
        echo "Error deleting book.";
    }
}

?>