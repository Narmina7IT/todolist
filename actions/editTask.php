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

$taskObject = new Task($conn);

$taskId = (int) ($_POST['idTask'] ?? 0);//get task id
$title = trim($_POST['taskTitle'] ?? "");//get task title
$description = trim($_POST['taskDescription'] ?? "");//get task description
$dueDate = trim($_POST['taskDueDate'] ?? "");//get due date
$priority = (int) ($_POST['idPriority'] ?? 0);//get priority
$status = (int) ($_POST['idStatus'] ?? 0);//get status
$category = (int) ($_POST['idCategory'] ?? 0);//get category
$level = (int) ($_POST['idLevel'] ?? 0);//get level
$selectedTags = $_POST['tags'] ?? [];//get selected tags

if(!is_array($selectedTags)){//check tags format
    $selectedTags = [];
}

$selectedTags = array_map('intval', $selectedTags);
$selectedTags = array_filter($selectedTags, function ($id){
    return $id > 0;
});

if($taskId <= 0 || $title === "" || $priority <= 0 || $status <= 0 || $category <= 0 || $level <= 0){//validate required fields
    setFlashMessage("Please fill in all required fields.", "error");
    header("Location: ../index.php");
    exit;
}

if($dueDate !== ""){//validate due date
    $date = DateTime::createFromFormat('Y-m-d', $dueDate);

    if(!$date || $date->format('Y-m-d') !== $dueDate){
        setFlashMessage("Please enter a valid due date.", "error");
        header("Location: ../editTask.php?id=" . $taskId);
        exit;
    }
} else{
    $dueDate = null;
}

try{
    $taskData = ['taskTitle' => $title,'taskDescription' => $description,'taskDueDate' => $dueDate,'idPriority' => $priority,
        'idStatus' => $status,'idCategory' => $category,'idLevel' => $level];
    $taskObject->updateTask($taskId, $taskData);
    $taskObject->updateTaskTags($taskId, $selectedTags);

    setFlashMessage("Task updated successfully!", "success");

} catch(Exception $e){
    error_log($e->getMessage());
    setFlashMessage("Unable to update the task. Please check the entered information.", "error");
}

header("Location: ../index.php");
exit;
?>