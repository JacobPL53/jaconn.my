<?php if(!isset($_COOKIE['username'])) { header('Location: https://jaconn.my/login'); }
session_start();

# CREATING A POST HANDLING

require("../../private/credentials.php");


$connection = new mysqli($server, $name, $pass, $db);

$image = isset($_FILES['image']['name']);

$user_id = $_COOKIE['user_id'];
$username = $_COOKIE['username'];
$title = htmlentities($_POST['title']);
$text = $_POST['text'];//htmlentities($_POST['text']);

$find = "SELECT * FROM `posts` WHERE author_id='$user_id'  AND title='$title'";
$post = "INSERT INTO `posts`(`id`, `author_id`, `title`, `formated_text`, `image`, `created`) VALUES (NULL, '$user_id', '$title', '$text', $image, NOW())";

if(mysqli_num_rows(mysqli_query($connection, $find)) == 0)
{
    $result = $connection -> query($post);
    
    if($id = mysqli_fetch_assoc($connection -> query($find)))
    {
        $_SESSION["id"]=$id["id"];
        header('Location: https://jaconn.my/forum?posted=2');
    }
}
else
{
    $_SESSION['title'] = $title;
    header('Location: https://jaconn.my/forum?posted=1');
}
?>		