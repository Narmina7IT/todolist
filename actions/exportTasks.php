<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Task.php';

//create Task object
$taskObject = new Task($conn);

//get filters from URL
$filters = [
    'search' => trim($_GET['search'] ?? ''),
    'idStatus' => (int) ($_GET['idStatus'] ?? 0),
    'idPriority' => (int) ($_GET['idPriority'] ?? 0),
    'idCategory' => (int) ($_GET['idCategory'] ?? 0),
    'dateFrom' => $_GET['dateFrom'] ?? '',
    'dateTo' => $_GET['dateTo'] ?? ''
];

//validate date filters
foreach (['dateFrom', 'dateTo'] as $dateField) {
    if ($filters[$dateField] !== '') {
        $date = DateTime::createFromFormat('!Y-m-d', $filters[$dateField]);

        if (!$date || $date->format('Y-m-d') !== $filters[$dateField]) {
            $filters[$dateField] = '';
        }
    }
}

//get tasks using the existing method
$tasks = $taskObject->getAllTasks($filters, 'date_desc');

//prepare csv download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="tasks.csv"');

//open output stream
$output = fopen('php://output', 'w');

//utf-8 bom for correct display in Excel
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

//csv column headings
fputcsv($output, [
    'Task ID',
    'Title',
    'Description',
    'Due Date',
    'Priority',
    'Status',
    'Category',
    'Level',
    'Created At',
    'Updated At'
]);

//export task data
foreach ($tasks as $task) {
    fputcsv($output, [
        $task['idTask'],
        $task['taskTitle'],
        $task['taskDescription'],
        $task['taskDueDate'] ?? '',
        $task['priority'],
        $task['status'],
        $task['category'],
        $task['level'],
        $task['createdAt'],
        $task['updatedAt']
    ]);
}

fclose($output);
exit;
