<?php
session_start();
require_once "config/database.php";
require_once "classes/Task.php";
require_once "classes/Priority.php";
require_once "classes/Status.php";
require_once "classes/Category.php";
require_once "classes/Level.php";
require_once "classes/Tag.php";
require_once "includes/functions.php";

$taskObject = new Task($conn);
$priorityObject = new Priority($conn);
$statusObject = new Status($conn);
$categoryObject = new Category($conn);
$levelObject = new Level($conn);
$tagObject = new Tag($conn);

//get filter values
$filters = [
    'search' => trim($_GET['search'] ?? ''),
    'idStatus' => (int) ($_GET['idStatus'] ?? 0),
    'idPriority' => (int) ($_GET['idPriority'] ?? 0),
    'idCategory' => (int) ($_GET['idCategory'] ?? 0),
    'dateFrom' => trim($_GET['dateFrom'] ?? ''),
    'dateTo' => trim($_GET['dateTo'] ?? '')
];

$sort = $_GET['sort'] ?? 'date_desc';

//get tasks and related data
$tasks = $taskObject->getAllTasks($filters, $sort);
$notifications = $taskObject->getTaskNotifications();
$priorities = $priorityObject->getAll();
$statuses = $statusObject->getAll();
$categories = $categoryObject->getAll();
$levels = $levelObject->getAll();
$tags = $tagObject->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>To-Do List</h1>
    <nav class="navigation" aria-label="Main navigation">
        <a href="index.php">Task Manager</a>
        <a href="summary.php">Dashboard</a>
        <a href="overdue.php">Overdue Tasks</a>
        <a href="upcoming.php">Upcoming Tasks</a>
        <a href="archive.php">Archive</a>
    </nav>
    <?php displayFlashMessage(); ?>

    <section class="notification-section">
        <h2>Due Date Notifications</h2>
        <p>
            Overdue tasks:
            <a href="overdue.php"><?= escape($notifications['overdue']) ?></a>
        </p>
        <p>
            Tasks due today: <?= escape($notifications['dueToday']) ?>
        </p>
        <p>
            Upcoming tasks (next 7 days):
            <a href="upcoming.php"><?= escape($notifications['upcoming']) ?></a>
        </p>
    </section>
    <section class="form-section">
        <h2>Add New Task</h2>
        <form action="actions/addTask.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= escape(generateCsrfToken()) ?>">
            <div class="form-grid"> <div>
                    <label for="taskTitle">Task Title *</label>
                    <input type="text" id="taskTitle" name="taskTitle" required maxlength="255">
                </div>
                <div>
                    <label for="taskDueDate">Due Date</label>
                    <input type="date" id="taskDueDate" name="taskDueDate">
                </div>
                <div>
                    <label for="idPriority">Priority *</label>
                    <select id="idPriority" name="idPriority" required>
                        <option value="">Select priority</option>
                        <?php foreach ($priorities as $priority): ?>
                            <option value="<?= escape($priority['idPriority']) ?>"> <?= escape($priority['priority']) ?> </option>
                        <?php endforeach; ?> </select>
                </div>
                <div>
                    <label for="idStatus">Status</label>
                    <select id="idStatus" name="idStatus">
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= escape($status['idStatus']) ?>" <?= $status['idStatus'] == 1 ? 'selected' : '' ?>>
                                <?= escape($status['status']) ?>
                            </option>
                        <?php endforeach; ?></select>
                </div>
                <div>
                    <label for="idCategory">Category</label>
                    <select id="idCategory" name="idCategory"> <?php foreach ($categories as $category): ?>
                        <option value="<?= escape($category['idCategory']) ?>" <?= $category['idCategory'] == 3 ? 'selected' : '' ?>><?= escape($category['category']) ?></option> <?php endforeach; ?></select>
                </div>
                <div>
                    <label for="idLevel">Difficulty Level</label>
                    <select id="idLevel" name="idLevel">
                        <?php foreach ($levels as $level): ?>
                            <option value="<?= escape($level['idLevel']) ?>" <?= $level['idLevel'] == 2 ? 'selected' : '' ?>><?= escape($level['level']) ?>
                            </option>
                        <?php endforeach; ?> </select> </div>
            </div>
            <div style="margin-top: 15px;"> <label for="taskDescription">Description</label>
                <textarea id="taskDescription" name="taskDescription" rows="3"></textarea>
            </div>
            <div style="margin-top: 15px;">
                <label>Tags</label>
                <div class="tags"> <?php foreach ($tags as $tag): ?>
                        <label> <input type="checkbox" name="tags[]" value="<?= escape($tag['idTag']) ?>"> <?= escape($tag['tag']) ?> </label>
                    <?php endforeach; ?> </div>
                </div>
            <div style="margin-top: 20px;"> <button type="submit">Add Task</button> </div>
        </form>
    </section>
    <section class="filter-section">
        <h2>Search and Filter Tasks</h2>
        <form action="index.php" method="GET">
            <div class="filter-grid">
                <div>
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" value="<?= escape($filters['search']) ?>" placeholder="Search title or description">
                </div>
                <div> <label for="filterStatus">Status</label> <select id="filterStatus" name="idStatus">
                        <option value="0">All statuses</option>
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= escape($status['idStatus']) ?>" <?= $filters['idStatus'] == $status['idStatus'] ? 'selected' : '' ?>>
                                <?= escape($status['status']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="filterPriority">Priority</label>
                    <select id="filterPriority" name="idPriority">
                        <option value="0">All priorities</option>
                        <?php foreach ($priorities as $priority): ?>
                            <option value="<?= escape($priority['idPriority']) ?>" <?= $filters['idPriority'] == $priority['idPriority'] ? 'selected' : '' ?>>
                                <?= escape($priority['priority']) ?> </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="filterCategory">Category</label>
                    <select id="filterCategory" name="idCategory">
                        <option value="0">All categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= escape($category['idCategory']) ?>" <?= $filters['idCategory'] == $category['idCategory'] ? 'selected' : '' ?>>
                                <?= escape($category['category']) ?>
                            </option>
                        <?php endforeach; ?> </select>
                </div>
                <div>
                    <label for="dateFrom">Due Date From</label>
                    <input type="date" id="dateFrom" name="dateFrom" value="<?= escape($filters['dateFrom']) ?>">
                </div>
                <div>
                    <label for="dateTo">Due Date To</label>
                    <input type="date" id="dateTo" name="dateTo" value="<?= escape($filters['dateTo']) ?>">
                </div>
                <div>
                    <label for="sort">Sort By</label>
                    <select id="sort" name="sort">
                        <option value="date_desc" <?= $sort == 'date_desc' ? 'selected' : '' ?>>Due date (newest first)</option>
                        <option value="date_asc" <?= $sort == 'date_asc' ? 'selected' : '' ?>>Due date (oldest first)</option>
                        <option value="title_asc" <?= $sort == 'title_asc' ? 'selected' : '' ?>>Title (A-Z)</option>
                        <option value="title_desc" <?= $sort == 'title_desc' ? 'selected' : '' ?>>Title (Z-A)</option>
                        <option value="priority" <?= $sort == 'priority' ? 'selected' : '' ?>>Priority</option>
                        <option value="status" <?= $sort == 'status' ? 'selected' : '' ?>>Status</option>
                    </select></div>
            </div>
            <div class="filter-buttons">
                <button type="submit">Apply Filters</button>
                <a href="index.php">Clear Filters</a>
            </div> </form>
    </section>
    <section class="table-section">
        <h2>Tasks</h2>
        <div class="table-wrapper">
            <table> <thead> <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Category</th>
                        <th>Difficulty</th>
                        <th>Tags</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody> <?php if (empty($tasks)): ?>
                        <tr>
                            <td colspan="10">No tasks found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td><?= escape($task['idTask']) ?></td>
                                <td><?= escape($task['taskTitle']) ?></td>
                                <td><?= escape($task['taskDescription'] ?? '') ?></td>
                                <td><?= escape($task['taskDueDate'] ?? 'Not set') ?></td>
                                <td><?= escape($task['priority']) ?></td>
                                <td><?= escape($task['category']) ?></td>
                                <td><?= escape($task['level']) ?></td>

                                <td> <?php
                                    $taskTags = $taskObject->getTaskTags($task['idTask']);
                                    $tagNames = array_column($taskTags, 'tag');
                                    echo escape(implode(', ', $tagNames));
                                    ?>
                                </td>
                                <td>
                                    <form action="actions/updateStatus.php" method="POST" class="status-form">
                                        <input type="hidden" name="csrf_token" value="<?= escape(generateCsrfToken()) ?>">
                                        <input type="hidden" name="idTask" value="<?= escape($task['idTask']) ?>">
                                        <label class="visually-hidden" for="status-<?= escape($task['idTask']) ?>">Task status</label>
                                        <select id="status-<?= escape($task['idTask']) ?>" name="idStatus" onchange="this.form.submit()">
                                            <?php foreach ($statuses as $status): ?>
                                                <option value="<?= escape($status['idStatus']) ?>" <?= $task['idStatus'] == $status['idStatus'] ? 'selected' : '' ?>>
                                                    <?= escape($status['status']) ?>
                                                </option>
                                            <?php endforeach; ?> </select></form>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="edit-button" href="editTask.php?id=<?= escape($task['idTask']) ?>">Edit</a>
                                        <form action="actions/archiveTask.php" method="POST" onsubmit="return confirm('Move this task to the archive?');">
                                            <input type="hidden" name="csrf_token" value="<?= escape(generateCsrfToken()) ?>">
                                            <input type="hidden" name="idTask" value="<?= escape($task['idTask']) ?>">
                                            <button type="submit" class="archive-button">Archive</button>
                                        </form>
                                        <form action="actions/deleteTask.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                            <input type="hidden" name="csrf_token" value="<?= escape(generateCsrfToken()) ?>">
                                            <input type="hidden" name="idTask" value="<?= escape($task['idTask']) ?>">
                                            <button type="submit" class="delete-button">Delete</button>
                                        </form></div></td></tr>
                        <?php endforeach; ?> <?php endif; ?> </tbody></table></div></section>
</div>
</body>
</html>