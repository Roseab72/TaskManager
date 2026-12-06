<?php 
require __DIR__ . "/db.php";

//run a query to get tasks from database (newest first)
$task_result_set = mysqli_query(
    $mysqli,
    "SELECT id, title, is_done FROM tasks ORDER BY id DESC"
);
$task_rows = [];
//convert is done to integer 0 or 1
while ($task_row = mysqli_fetch_assoc($task_result_set)) {
    $task_row["is_done"] = (int)$task_row["is_done"];
    $task_rows[] = $task_row;
}
//count totals
$total_task_count = count($task_rows);
//default val
$completed_task_count = 0;
foreach ($task_rows as $task) {
    if ($task["is_done"] === 1) {
        $completed_task_count++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset ="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/a7d9fb8de0.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Task Manager Application</title>
</head>
<body>
    <main>
        <div class="frame">
            <div class="header-rect">
                <h1 class="text-header1">TASK MASTER</h1>
                <div id="js-date" class="current-date">
                </div>
            </div>
        </div>
        <p class="text-subheading">Welcome! Keep at it!</p>
        <div class="rect-2"> 
            <h2 class="text-header2">Task Summary</h2>
            <div class="circles">
                <div class="circle1">
                    <p class="text-circle1"><?php echo $total_task_count ?></p>
                    <p class="circle1-desc">TOTAL</p>
                </div>
                <div class="circle2">
                    <p class="text-circle2"> <?php echo $completed_task_count ?></p>
                    <p class="circle2-desc">COMPLETED</p>
                </div>
            </div>
        </div>  
        <div class="rect-3">
            <form action="add.php" method="POST" class="task-form">
                <input type="text" name="task_title" class="task-input" placeholder="Your next task is..." required>
                <button class="submit-btn" type="submit">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </form>
            <ul class="task-list">
                <!-- Show message if no tasks created -->
                <?php if (empty($task_rows)): ?>
                <li class="task-item">    
                    <div class="li-text">Add a task to get started</div>
                </li>
                <?php else: ?>
                <?php foreach ($task_rows as $task): ?>
                <li class="task-item">
                    <!-- Add done class if check mark clicked -->
                    <div class="li-text <?php echo $task["is_done"] ? 'done' : '';?>">
                        <?php echo $task["title"]; ?>
                    </div>
                    <div class="task-icons">
                        <!-- Cross out completed tasks -->
                        <form action="toggle.php" method="POST" class="inline-form">
                            <input type="hidden" name="id" value="<?php echo $task["id"];?>">
                            <button type="submit" class="check-btn" title="Task Completed">
                                <i class="fa-solid fa-check fa-lg"></i>
                            </button>
                        </form>
                        <!-- Delete button -->
                        <form action="delete.php" method="POST" class="inline-form">
                            <input type="hidden" name="id" value="<?php echo $task["id"];?>">
                            <button type="submit" class="trash-btn" title="Delete Task">
                                <i class="fa-solid fa-trash fa-xl"></i>
                            </button>
                        </form>
                    </div> 
                </li>
                <?php endforeach;?>
                <?php endif;?>
            </ul>
            <form id="clear-form" action="clear.php" method="POST">
                <button type="submit" class="clear-all-btn">Clear All Tasks</button>
            </form>
        </div>
    </main>
    <script src="app.js"></script>
</body>
</html>