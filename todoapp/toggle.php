<?php
require __DIR__ . "/db.php";

//Equal to ID from input or 0
$task_id = (int)($_POST["id"] ?? 0);
//If valid ID, flip is done to 0-1 or 1-0 for toggle
if($task_id > 0) {
    mysqli_query (
        $mysqli,
        "UPDATE tasks SET is_done = IF(is_done=1, 0, 1) WHERE id = $task_id"
    );
}
header("Location: index.php");
exit;
?>