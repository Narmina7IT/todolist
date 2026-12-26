<?php
session_start();

require_once "config/database.php";
require_once "classes/Task.php";
require_once "includes/functions.php";

$taskObject = new Task($conn);
$tasks = $taskObject->getOverdueTasks();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overdue Tasks</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
    <h1>Overdue Tasks</h1>

    <nav class="navigation" aria-label="Main navigation">
        <a href="index.php">Task Manager</a>
        <a href="summary.php">Dashboard</a>
        <a href="overdue.php">Overdue Tasks</a>
        <a href="upcoming.php">Upcoming Tasks</a>
        <a href="archive.php">Archive</a>
    </nav>

    <section class="table-section">
        <h2>Tasks Past Their Due Date</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Category</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tasks)): ?>
                        <tr>
                            <td colspan="8">No overdue tasks found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td><?= escape($task['idTask']) ?></td>
                                <td><?= escape($task['taskTitle']) ?></td>
                                <td><?= escape($task['taskDescription'] ?? '') ?></td>
                                <td><?= escape($task['taskDueDate']) ?></td>
                                <td><?= escape($task['priority']) ?></td>
                                <td><?= escape($task['category']) ?></td>
                                <td><?= escape($task['level']) ?></td>
                                <td><?= escape($task['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
