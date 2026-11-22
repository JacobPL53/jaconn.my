<?php if(!isset($_COOKIE['username'])) { header('Location: http://login.jaconn.my'); } 
session_start();
# HANDLING FORUM MAIN PAGE PROPOSED POSTS

$server = getenv('DB_HOST');
$name = getenv('DB_USER');
$pass = getenv('DB_PASS');
$db = getenv('DB_NAME');

$con = mysqli_connect($server, $name, $pass, $db);
//$query = "SELECT author_name, title, formated_text, created FROM posts ORDER BY RAND() LIMIT 5;";

$res = mysqli_query($con, $query);

while($row = mysqli_fetch_row($res))
{
    echo "$row[0] $row[1] $row[2] $row[3]";
}
mysqli_close($con);
?>