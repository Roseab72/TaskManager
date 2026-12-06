<?php 
require __DIR__ . "/db.php";

//get text from form input
$new_task_title = trim($_POST["task_title"] ?? "");
if ($new_task_title !== "") {
    //escape text to make it safe for SQL
    $escaped_title = mysqli_real_escape_string($mysqli, $new_task_title);
    mysqli_query($mysqli, "INSERT INTO tasks (title) VALUES ('$escaped_title')");
}
//redirect to index to show new task
header("Location: index.php");
exit;

?>