<?php
session_start();

require_once "../config/database.php";
require_once "../classes/Task.php";
require_once "../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../archive.php");
    exit;
}

if (!verifyCsrfToken()) {
    setFlashMessage("Invalid request. Please try again.", "error");
    header("Location: ../archive.php");
    exit;
}

$taskId = (int) ($_POST['idTask'] ?? 0);

if ($taskId <= 0) {
    setFlashMessage("Invalid task ID.", "error");
    header("Location: ../archive.php");
    exit;
}

try {
    $taskObject = new Task($conn);

    if ($taskObject->restoreTask($taskId)) {
        setFlashMessage("Task restored successfully!", "success");
    } else {
        setFlashMessage("Task could not be restored.", "error");
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    setFlashMessage("Unable to restore the task.", "error");
}

header("Location: ../archive.php");
exit;
?>
