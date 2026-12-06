<?php
define("DB_HOST", "sql213.infinityfree.com");
define("DB_USER", "if0_41942085");
define("DB_PASS", "Alessia513");
define("DB_NAME", "if0_41942085_task_manager_app");

$mysqli = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$mysqli) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($mysqli, "utf8mb4");
?>