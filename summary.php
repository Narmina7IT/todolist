<?php
session_start();
require_once "config/database.php";
require_once "classes/Task.php";
require_once "classes/Category.php";
require_once "classes/Priority.php";
require_once "classes/Status.php";
require_once "classes/Level.php";
require_once "includes/functions.php";

//create objects
$taskObject = new Task($conn);
$categoryObject = new Category($conn);
$priorityObject = new Priority($conn);
$statusObject = new Status($conn);
$levelObject = new Level($conn);

//get filter options
$categories = $categoryObject->getAll();
$priorities = $priorityObject->getAll();
$statuses = $statusObject->getAll();
$levels = $levelObject->getAll();

//handle status update from dashboard
if($_SERVER["REQUEST_METHOD"] === "POST"){//check request method
    if(!verifyCsrfToken()){//check csrf token
        setFlashMessage("Invalid request. Please try again.", "error");
    } else{
        $taskId = (int) ($_POST['idTask'] ?? 0);
        $statusId = (int) ($_POST['idStatus'] ?? 0);
        $validStatusIds = array_column($statuses, 'idStatus');

        if($taskId > 0 && $statusId > 0 && in_array($statusId, $validStatusIds)){//validate status update
            try{
                if($taskObject->getTaskById($taskId)){
                    $taskObject->updateStatus($taskId, $statusId);
                    setFlashMessage("Task status updated successfully!", "success");
                } else{
                    setFlashMessage("Task not found.", "error");
                }
            } catch(Exception $e){
                error_log($e->getMessage());
                setFlashMessage("Unable to update task status.", "error");
            }
        } else{
            setFlashMessage("Invalid task or status.", "error");
        }
    }
    $redirectFilters = $_POST['filters'] ?? [];
    $allowedFilters = ['search', 'idStatus', 'idPriority', 'idCategory', 'dateFrom', 'dateTo'];
    $queryFilters = [];
    if(is_array($redirectFilters)){
        foreach($allowedFilters as $key){
            if(isset($redirectFilters[$key]) && is_string($redirectFilters[$key]) && $redirectFilters[$key] !== ""){
                $queryFilters[$key] = $redirectFilters[$key];
            }
        }
    }
    header("Location: summary.php?" . http_build_query($queryFilters));
    exit;
}

$filters = [//get filters from URL
    'search' => trim($_GET['search'] ?? ''),
    'idStatus' => (int) ($_GET['idStatus'] ?? 0),
    'idPriority' => (int) ($_GET['idPriority'] ?? 0),
    'idCategory' => (int) ($_GET['idCategory'] ?? 0),
    'dateFrom' => trim($_GET['dateFrom'] ?? ''),
    'dateTo' => trim($_GET['dateTo'] ?? '')
];

foreach(['dateFrom', 'dateTo'] as $dateKey){//validate date filters
    if($filters[$dateKey] !== ""){
        $date = DateTime::createFromFormat('Y-m-d', $filters[$dateKey]);
        if(!$date || $date->format('Y-m-d') !== $filters[$dateKey]){
            $filters[$dateKey] = "";
        }
    }
}

//get filtered tasks and statistics
$tasks = $taskObject->getAllTasks($filters, 'date_desc');
$statusCounts = $taskObject->getStatusStatistics($filters);
$categoryCounts = $taskObject->getCategoryStatistics($filters);
$priorityCounts = $taskObject->getPriorityStatistics($filters);

//calculate general statistics
$totalTasks = count($tasks);
$completedTasks = 0;
foreach($tasks as $task){
    if($task['status'] === 'Completed'){
        $completedTasks++;
    }
}
$completionPercentage = 0;
if($totalTasks > 0){
    $completionPercentage = ($completedTasks / $totalTasks) * 100;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Summary</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<main class="container">
    <h1>Task Summary</h1>
    <button class="print-hidden" type="button" onclick="window.print()"> Print Summary</button>
    <?php displayFlashMessage(); ?>
    <nav class="navigation print-hidden" aria-label="Main navigation">
        <a href="index.php">Task Manager</a>
        <a href="summary.php">Dashboard</a>
        <a href="overdue.php">Overdue Tasks</a>
        <a href="upcoming.php">Upcoming Tasks</a>
        <a href="archive.php">Archive</a>
    </nav>
    <!-- Statistics Filters -->
    <section class="print-hidden">
        <h2>Filter Statistics</h2>
        <form method="GET" action="summary.php">
            <label for="search">Search:</label>
            <input
                type="text"
                id="search"
                name="search"
                value="<?= escape($filters['search']) ?>"
                placeholder="Search tasks..."
            >
            <label for="idStatus">Status:</label>
            <select id="idStatus" name="idStatus">
                <option value="0">All statuses</option>
                <?php foreach($statuses as $row): ?>
                    <option
                        value="<?= escape($row['idStatus']) ?>"
                        <?= $filters['idStatus'] == $row['idStatus'] ? 'selected' : '' ?>
                    >
                        <?= escape($row['status']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label for="idPriority">Priority:</label>
            <select id="idPriority" name="idPriority">
                <option value="0">All priorities</option>
                <?php foreach($priorities as $row): ?>
                    <option
                        value="<?= escape($row['idPriority']) ?>"
                        <?= $filters['idPriority'] == $row['idPriority'] ? 'selected' : '' ?>
                    >
                        <?= escape($row['priority']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label for="idCategory">Category:</label>
            <select id="idCategory" name="idCategory">
                <option value="0">All categories</option>
                <?php foreach($categories as $row): ?>
                    <option
                        value="<?= escape($row['idCategory']) ?>"
                        <?= $filters['idCategory'] == $row['idCategory'] ? 'selected' : '' ?>
                    >
                        <?= escape($row['category']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label for="dateFrom">Date From:</label>
            <input
                type="date"
                id="dateFrom"
                name="dateFrom"
                value="<?= escape($filters['dateFrom']) ?>"
            >
            <label for="dateTo">Date To:</label>
            <input
                type="date"
                id="dateTo"
                name="dateTo"
                value="<?= escape($filters['dateTo']) ?>"
            >
            <button type="submit">Apply Filters</button>
            <a href="summary.php">Reset Filters</a>
        </form>
    </section>
    <!-- General Statistics -->
    <section>
        <h2>Statistics</h2>
        <p>
            <strong>Total tasks:</strong>
            <?= $totalTasks ?>
        </p>
        <p>
            <strong>Completed tasks:</strong>
            <?= $completedTasks ?> / <?= $totalTasks ?>
        </p>
        <p>
            <strong>Completion progress:</strong>
            <?= number_format($completionPercentage, 1) ?>%
        </p>
    </section>
    <!-- Status Statistics -->
    <section>
        <h2>Status Statistics</h2>
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Number of tasks</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($statusCounts as $row): ?>
                    <tr>
                        <td><?= escape($row['status']) ?></td>
                        <td><?= escape($row['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h3>Tasks by Status Chart</h3>
        <div class="chart-container">
            <canvas id="statusChart"></canvas>
        </div>
    </section>
    <!-- Category Statistics -->
    <section>
        <h2>Category Statistics</h2>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Number of tasks</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categoryCounts as $row): ?>
                    <tr>
                        <td><?= escape($row['category']) ?></td>
                        <td><?= escape($row['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h3>Tasks by Category Chart</h3>
        <div class="chart-container">
            <canvas id="categoryChart"></canvas>
        </div>
    </section>
    <!-- Priority Statistics -->
    <section>
        <h2>Priority Statistics</h2>
        <table>
            <thead>
                <tr>
                    <th>Priority</th>
                    <th>Number of tasks</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($priorityCounts as $row): ?>
                    <tr>
                        <td><?= escape($row['priority']) ?></td>
                        <td><?= escape($row['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h3>Tasks by Priority Chart</h3>
        <div class="chart-container">
            <canvas id="priorityChart"></canvas>
        </div>
    </section>
    <!-- All Tasks -->
    <section>
        <h2>All Tasks</h2>
            <a class="print-hidden" href="actions/exportTasks.php?<?= http_build_query($filters) ?>">Export to CSV</a>
        <div class="table-container">
            <table class="tasks-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Category</th>
                        <th>Level</th>
                        <th>Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($tasks as $task): ?>
                        <tr>
                            <td><?= escape($task['idTask']) ?></td>
                            <td><?= escape($task['taskTitle']) ?></td>
                            <td><?= escape($task['taskDueDate'] ?? '') ?></td>
                            <td><?= escape($task['priority']) ?></td>
                            <td><?= escape($task['category']) ?></td>
                            <td><?= escape($task['level']) ?></td>
                            <td><?= escape($task['status']) ?></td>
                            <td>
                                <form method="POST" action="summary.php">
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= escape(generateCsrfToken()) ?>"
                                    >
                                    <input
                                        type="hidden"
                                        name="idTask"
                                        value="<?= escape($task['idTask']) ?>"
                                    >
                                    <?php foreach($filters as $key => $value): ?>
                                        <input
                                            type="hidden"
                                            name="filters[<?= escape($key) ?>]"
                                            value="<?= escape($value) ?>"
                                        >
                                    <?php endforeach; ?>
                                    <label
                                        class="visually-hidden"
                                        for="status<?= escape($task['idTask']) ?>"
                                    >
                                        Update status for <?= escape($task['taskTitle']) ?>
                                    </label>
                                    <select
                                        id="status<?= escape($task['idTask']) ?>"
                                        name="idStatus"
                                    >
                                        <?php foreach($statuses as $row): ?>
                                            <option
                                                value="<?= escape($row['idStatus']) ?>"
                                                <?= $row['status'] === $task['status'] ? 'selected' : '' ?>
                                            >
                                                <?= escape($row['status']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($tasks)): ?>
                        <tr>
                            <td colspan="8">No tasks found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<script>
window.chartData = {
    statusLabels: <?= json_encode(array_column($statusCounts, 'status'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
    statusData: <?= json_encode(array_map('intval', array_column($statusCounts, 'total'))) ?>,

    categoryLabels: <?= json_encode(array_column($categoryCounts, 'category'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
    categoryData: <?= json_encode(array_map('intval', array_column($categoryCounts, 'total'))) ?>,

    priorityLabels: <?= json_encode(array_column($priorityCounts, 'priority'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
    priorityData: <?= json_encode(array_map('intval', array_column($priorityCounts, 'total'))) ?>
};
</script>

<script src="js/summary.js"></script>
</body>
</html>