<?php 
require __DIR__ . "/db.php";

//Equal to ID from input or 0
$task_id = (int)($_POST["id"] ?? 0);

//If valid id delete task
if($task_id > 0) {
    mysqli_query($mysqli, "DELETE FROM tasks WHERE id = $task_id");
}
header("Location: index.php");
exit;
?>