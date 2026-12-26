<?php
session_start();
require_once "../config/database.php";
require_once "../classes/Task.php";
require_once "../includes/functions.php";

if($_SERVER["REQUEST_METHOD"] !== "POST"){//check request method
    header("Location: ../index.php");
    exit;
}

if(!verifyCsrfToken()){//check csrf token
    setFlashMessage("Invalid request. Please try again.", "error");
    header("Location: ../index.php");
    exit;
}

$taskId = (int) ($_POST['idTask'] ?? 0);//get task id
$statusId = (int) ($_POST['idStatus'] ?? 0);//get status id
if($taskId <= 0 || $statusId <= 0){//validate ids
    setFlashMessage("Invalid task or status.", "error");
    header("Location: ../index.php");
    exit;
}

try{
    $taskObject = new Task($conn);
    $taskObject->updateStatus($taskId, $statusId);
    setFlashMessage("Task status updated successfully!", "success");

} catch(Exception $e){
    error_log($e->getMessage());
    setFlashMessage("Unable to update task status.", "error");
}

header("Location: ../index.php");
exit;
?>