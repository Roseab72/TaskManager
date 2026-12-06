<?php 
require __DIR__ . "/db.php";

//Delete all tasks from database
mysqli_query($mysqli, "DELETE FROM tasks");

header("Location: index.php");
exit;
?>