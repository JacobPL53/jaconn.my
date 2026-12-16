<?php if(!isset($_COOKIE['username'])) { header('Location: https://jaconn.my/login'); } 
session_start();
# HANDLING FORUM MAIN PAGE PROPOSED POSTS

require("../../private/credentials.php");

$con = mysqli_connect($server, $name, $pass, $db);
//$query = "SELECT author_name, title, formated_text, created FROM posts ORDER BY RAND() LIMIT 5;";

// $res = mysqli_query($con, $query);

// while($row = mysqli_fetch_row($res))
// {
    // echo "$row[0] $row[1] $row[2] $row[3]";
// }
// mysqli_close($con);
?>