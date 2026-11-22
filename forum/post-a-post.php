<?php if(!isset($_COOKIE['username'])) { header('Location: http://login.jaconn.my'); }
session_start();

# CREATING A POST HANDLING

$server = getenv('DB_HOST');
$name = getenv('DB_USER');
$pass = getenv('DB_PASS');
$db = getenv('DB_NAME');


$connection = new mysqli($server, $name, $pass, $db);

$image = isset($_FILES['image']['name']);

$user_id = $_COOKIE['user_id'];
$username = $_COOKIE['username'];
$title = htmlentities($_POST['title']);
$text = $_POST['text'];//htmlentities($_POST['text']);

$find = "SELECT * FROM `posts` WHERE author_id='$user_id'  AND title='$title'";
$post = "INSERT INTO `posts`(`id`, `author_id`, `author_name`, `title`, `formated_text`, `image`) VALUES (NULL, '$user_id','$username','$title','$text',$image)";

if(mysqli_num_rows(mysqli_query($connection, $find)) == 0)
{
    $result = $connection -> query($post);
    
    if($id = mysqli_fetch_assoc($connection -> query($find)))
    {
        $_SESSION["id"]=$id["id"];
        header('Location: http://forum.jaconn.my?posted=2');
    }
}
else
{
    $_SESSION['title'] = $title;
    header('Location: http://forum.jaconn.my?posted=1');
}
?>		