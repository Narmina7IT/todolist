<?php
session_start();

require_once "../config/database.php";
require_once "../classes/Task.php";
require_once "../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit;
}

if (!verifyCsrfToken()) {
    setFlashMessage("Invalid request. Please try again.", "error");
    header("Location: ../index.php");
    exit;
}

$taskId = (int) ($_POST['idTask'] ?? 0);

if ($taskId <= 0) {
    setFlashMessage("Invalid task ID.", "error");
    header("Location: ../index.php");
    exit;
}

try {
    $taskObject = new Task($conn);

    if ($taskObject->archiveTask($taskId)) {
        setFlashMessage("Task archived successfully!", "success");
    } else {
        setFlashMessage("Task could not be archived.", "error");
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    setFlashMessage("Unable to archive the task.", "error");
}

header("Location: ../index.php");
exit;
?>
