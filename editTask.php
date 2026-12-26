<?php
session_start();
require_once "config/database.php";
require_once "classes/Task.php";
require_once "classes/Category.php";
require_once "classes/Priority.php";
require_once "classes/Status.php";
require_once "classes/Tag.php";
require_once "classes/Level.php";
require_once "includes/functions.php";

//create objects
$taskObject = new Task($conn);
$categoryObject = new Category($conn);
$priorityObject = new Priority($conn);
$statusObject = new Status($conn);
$tagObject = new Tag($conn);
$levelObject = new Level($conn);

$taskId = (int) ($_GET['id'] ?? 0);//get task ID

if($taskId <= 0){
    die("Invalid task ID.");
}

//get task information
$stmt = $conn->prepare("SELECT * FROM TASKS WHERE idTask = ?");
$stmt->bind_param("i", $taskId);
$stmt->execute();
$result = $stmt->get_result();
$task = $result->fetch_assoc();
$stmt->close();
if (!$task) {
    die("Task not found.");
}

//get related information
$tags = $tagObject->getAll();
$selectedTags = $taskObject->getTaskTags($taskId);
$priorities = $priorityObject->getAll();
$statuses = $statusObject->getAll();
$categories = $categoryObject->getAll();
$levels = $levelObject->getAll();

$selectedTagIds = array_column($selectedTags, 'idTag');//store selected tag IDs

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <h1>Edit Task</h1>
        <?php displayFlashMessage(); ?>
        <form action="actions/editTask.php" method="POST">
            <input type="hidden" name="idTask" value="<?= escape($task['idTask']) ?>">
            <input type="hidden" name="csrf_token" value="<?= escape(generateCsrfToken()) ?>">
            <!-- Task Title -->
            <label for="taskTitle">Task Title:</label>
            <input
                type="text"
                id="taskTitle"
                name="taskTitle"
                value="<?= escape($task['taskTitle']) ?>"
                required
            >
            <!-- Description -->
            <label for="taskDescription">Description:</label>
            <textarea
                id="taskDescription"
                name="taskDescription"
                rows="4"
            ><?= escape($task['taskDescription'] ?? '') ?></textarea>
            <!-- Due Date -->
            <label for="taskDueDate">Due Date:</label>
            <input
                type="date"
                id="taskDueDate"
                name="taskDueDate"
                value="<?= escape($task['taskDueDate'] ?? '') ?>"
            >
            <!-- Priority -->
            <label for="idPriority">Priority:</label>
            <select id="idPriority" name="idPriority" required>
                <?php foreach ($priorities as $row): ?>
                    <option
                        value="<?= escape($row['idPriority']) ?>"
                        <?= $row['idPriority'] == $task['idPriority'] ? 'selected' : '' ?>
                    >
                        <?= escape($row['priority']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <!-- Status -->
            <label for="idStatus">Status:</label>
            <select id="idStatus" name="idStatus" required>
                <?php foreach ($statuses as $row): ?>
                    <option
                        value="<?= escape($row['idStatus']) ?>"
                        <?= $row['idStatus'] == $task['idStatus'] ? 'selected' : '' ?>
                    >
                        <?= escape($row['status']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <!-- Category -->
            <label for="idCategory">Category:</label>
            <select id="idCategory" name="idCategory" required>
                <?php foreach ($categories as $row): ?>
                    <option
                        value="<?= escape($row['idCategory']) ?>"
                        <?= $row['idCategory'] == $task['idCategory'] ? 'selected' : '' ?>
                    >
                        <?= escape($row['category']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <!-- Level -->
            <label for="idLevel">Level:</label>
            <select id="idLevel" name="idLevel" required>
                <?php foreach ($levels as $row): ?>
                    <option
                        value="<?= escape($row['idLevel']) ?>"
                        <?= $row['idLevel'] == $task['idLevel'] ? 'selected' : '' ?>
                    >
                        <?= escape($row['level']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <!-- Tags -->
            <fieldset class="tags">
                <legend>Tags:</legend>
                <?php foreach ($tags as $tag): ?>
                    <div>
                        <input
                            type="checkbox"
                            name="tags[]"
                            value="<?= escape($tag['idTag']) ?>"
                            id="tag<?= escape($tag['idTag']) ?>"
                            <?= in_array($tag['idTag'], $selectedTagIds) ? 'checked' : '' ?>
                        >

                        <label for="tag<?= escape($tag['idTag']) ?>">
                            <?= escape($tag['tag']) ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </fieldset>
            <button type="submit">Save Changes</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>