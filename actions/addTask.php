<?php
session_start();
require_once "../config/database.php";
require_once "../classes/Task.php";
require_once "../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST"){//check request method
    header("Location: ../index.php");
    exit;
}
if (!verifyCsrfToken()){//check csrf token
    setFlashMessage("Invalid request. Please try again.", "error");
    header("Location: ../index.php");
    exit;
}

$taskObject = new Task($conn);

$title = trim($_POST['taskTitle'] ?? "");//get task title
$description = trim($_POST['taskDescription'] ?? "");//get task description
$dueDate = trim($_POST['taskDueDate'] ?? "");//get due date
$priority = (int) ($_POST['idPriority'] ?? 0);//get priority
$status = (int) ($_POST['idStatus'] ?? 1);//get status
$category = (int) ($_POST['idCategory'] ?? 3);//get category
$level = (int) ($_POST['idLevel'] ?? 2);//get level
$selectedTags = $_POST['tags'] ?? [];//get selected tags
if (!is_array($selectedTags)){//check tags format
    $selectedTags = [];
}

$selectedTags = array_map('intval', $selectedTags);
$selectedTags = array_filter($selectedTags, function ($id){
    return $id > 0;
});

if ($title === "" || $priority <= 0){//validate required fields
    setFlashMessage("Please enter a title and select a priority.", "error");
    header("Location: ../index.php");
    exit;
}

if ($dueDate !== ""){//validate due date
    $date = DateTime::createFromFormat('Y-m-d', $dueDate);
    if (!$date || $date->format('Y-m-d') !== $dueDate){
        setFlashMessage("Please enter a valid due date.", "error");
        header("Location: ../index.php");
        exit;
    }
} else{
    $dueDate = null;
}

try{
    $taskData = ['taskTitle' => $title,'taskDescription' => $description,'taskDueDate' => $dueDate,'idPriority' => $priority,
        'idStatus' => $status,'idCategory' => $category,'idLevel' => $level];
    $taskId = $taskObject->addTask($taskData);

    if (!empty($selectedTags)){//add selected tags
        $taskObject->addTaskTags($taskId, $selectedTags);
    }

    setFlashMessage("Task added successfully!", "success");

} catch (Exception $e){
    error_log($e->getMessage());
    setFlashMessage("Unable to add the task. Please check the entered information.", "error");
}

header("Location: ../index.php");
exit;

?>