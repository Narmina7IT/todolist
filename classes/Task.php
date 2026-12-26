<?php
class Task{
    private $conn;
    public function __construct($db){
        $this->conn = $db;
    }

    public function getAllTasks($filters = [], $sort = 'date_desc'){//get all tasks with related information
        $sql = " SELECT t.*, p.priority, s.status, c.category, l.level FROM TASKS t JOIN PRIORITIES p USING (idPriority) JOIN STATUSES s USING (idStatus)
            JOIN CATEGORIES c USING (idCategory) JOIN LEVELS l USING (idLevel)
            WHERE t.isArchived = 0 ";
        $params = [];
        $types = "";

        if(!empty($filters['search'])){$sql .= " AND (t.taskTitle LIKE ? OR t.taskDescription LIKE ?)";
            $search = "%" . $filters['search'] . "%";
            $params[] = $search;
            $params[] = $search;
            $types .= "ss";}

        foreach([ 'idStatus' => 't.idStatus', 'idPriority' => 't.idPriority', 'idCategory' => 't.idCategory'
        ] as $key => $column){
            if(!empty($filters[$key])){
                $sql .= " AND $column = ?";
                $params[] = (int) $filters[$key];
                $types .= "i";
            }
        }

        if(!empty($filters['dateFrom'])){ 
            $sql .= " AND t.taskDueDate >= ?";
            $params[] = $filters['dateFrom'];
            $types .= "s";
        }

        if(!empty($filters['dateTo'])){
            $sql .= " AND t.taskDueDate <= ?";
            $params[] = $filters['dateTo'];
            $types .= "s";
        }

        $sortOptions =['date_asc' => 't.taskDueDate ASC', 'date_desc' => 't.taskDueDate DESC', 'title_asc' => 't.taskTitle ASC', 'title_desc' => 't.taskTitle DESC',
            'priority' => 't.idPriority ASC', 'status' => 't.idStatus ASC'];
        $orderBy = $sortOptions[$sort] ?? $sortOptions['date_desc'];
        $sql .= " ORDER BY $orderBy, t.idTask DESC";
        $stmt = $this->conn->prepare($sql);

        if(!empty($params)){
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTaskById($id){//get one task by ID
        $stmt = $this->conn->prepare("SELECT * FROM TASKS WHERE idTask = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getTaskTags($taskId){//get tags belonging to one task
        $stmt = $this->conn->prepare("SELECT t.idTag, t.tag FROM TAGS t JOIN TASKS_TAGS tt USING (idTag) WHERE tt.idTask = ? ORDER BY t.tag");
        $stmt->bind_param("i", $taskId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function addTaskTags($taskId, $tagIds){//add tags to a task
        if(!is_array($tagIds)){ return; }
        $stmt = $this->conn->prepare("INSERT IGNORE INTO TASKS_TAGS (idTask, idTag) VALUES (?, ?)");

        foreach (array_unique($tagIds) as $tagId){
            $tagId = (int) $tagId;
            if($tagId > 0){
                $stmt->bind_param("ii", $taskId, $tagId);
                $stmt->execute();
            }
        }
    }

    public function updateTaskTags($taskId, $tagIds){//replace all tags of a task
        $stmt = $this->conn->prepare("DELETE FROM TASKS_TAGS WHERE idTask = ?");
        $stmt->bind_param("i", $taskId);
        $stmt->execute();
        $this->addTaskTags($taskId, $tagIds);
    }

    public function addTask($data){//add a new task
        $stmt = $this->conn->prepare("INSERT INTO TASKS (taskTitle,taskDescription,taskDueDate,idPriority,idStatus,idCategory,idLevel) VALUES (?, ?, ?, ?, ?, ?, ?)");

        $title = $data['taskTitle'];
        $description = $data['taskDescription'];
        $dueDate = $data['taskDueDate'];
        $priority = (int) $data['idPriority'];
        $status = (int) $data['idStatus'];
        $category = (int) $data['idCategory'];
        $level = (int) $data['idLevel'];

        $stmt->bind_param("sssiiii",$title,$description,$dueDate,$priority,$status,$category,$level);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    public function updateTask($id, $data){//update an existing task
        $stmt = $this->conn->prepare("UPDATE TASKS SET taskTitle = ?, taskDescription = ?, taskDueDate = ?, idPriority = ?, idStatus = ?, idCategory = ?, idLevel = ? WHERE idTask = ?");
        $title = $data['taskTitle'];
        $description = $data['taskDescription'];
        $dueDate = $data['taskDueDate'];
        $priority = (int) $data['idPriority'];
        $status = (int) $data['idStatus'];
        $category = (int) $data['idCategory'];
        $level = (int) $data['idLevel'];

        $stmt->bind_param("sssiiiii",$title,$description,$dueDate,$priority,$status,$category,$level,$id);
        return $stmt->execute();
    }

    public function updateStatus($taskId, $statusId){//update only the status of a task
        $stmt = $this->conn->prepare("UPDATE TASKS SET idStatus = ? WHERE idTask = ?");
        $stmt->bind_param("ii", $statusId, $taskId);
        return $stmt->execute();
    }

    public function deleteTask($taskId){//delete a task and its tag relationships
        $this->conn->begin_transaction();
        try{
            $stmt = $this->conn->prepare(" DELETE FROM TASKS_TAGS WHERE idTask = ?");
            $stmt->bind_param("i", $taskId);
            $stmt->execute();

            $stmt = $this->conn->prepare("DELETE FROM TASKS WHERE idTask = ? ");
            $stmt->bind_param("i", $taskId);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (Exception $e){
            $this->conn->rollback();
            throw $e;
        }
    }

    private function getFilteredStatistics($table, $idColumn, $labelColumn, $filters = []){//get statistics with filters
        $sql = "SELECT d.$labelColumn AS label, COUNT(t.idTask) AS total
            FROM $table d
            LEFT JOIN TASKS t ON t.$idColumn = d.$idColumn";

        $conditions = ["t.isArchived = 0"];
        $params = [];
        $types = "";

        foreach([
            'idStatus' => 't.idStatus',
            'idPriority' => 't.idPriority',
            'idCategory' => 't.idCategory'
        ] as $key => $column){
            if(!empty($filters[$key])){
                $conditions[] = "$column = ?";
                $params[] = (int) $filters[$key];
                $types .= "i";
            }
        }

        if(!empty($filters['dateFrom'])){
            $conditions[] = "t.taskDueDate >= ?";
            $params[] = $filters['dateFrom'];
            $types .= "s";
        }

        if(!empty($filters['dateTo'])){
            $conditions[] = "t.taskDueDate <= ?";
            $params[] = $filters['dateTo'];
            $types .= "s";
        }

        if(!empty($conditions)){
            $sql .= " AND " . implode(" AND ", $conditions);
        }

        $sql .= " GROUP BY d.$idColumn, d.$labelColumn ORDER BY d.$idColumn";

        $stmt = $this->conn->prepare($sql);

        if(!empty($params)){
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();

        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $statistics = [];

        foreach($result as $row){
            $statistics[] = [
                $labelColumn === 'status' ? 'status' : ($labelColumn === 'priority' ? 'priority' : 'category') => $row['label'],
                'total' => $row['total']
            ];
        }

        return $statistics;
    }

        private function buildStatisticsFilter($filters){//build conditions for filtered statistics
        $conditions = " AND t.isArchived = 0";
        $params = [];
        $types = "";

        foreach([
            'idStatus' => 't.idStatus',
            'idPriority' => 't.idPriority',
            'idCategory' => 't.idCategory'
        ] as $key => $column){
            if(!empty($filters[$key])){
                $conditions .= " AND $column = ?";
                $params[] = (int) $filters[$key];
                $types .= "i";
            }
        }

        if(!empty($filters['dateFrom'])){
            $conditions .= " AND t.taskDueDate >= ?";
            $params[] = $filters['dateFrom'];
            $types .= "s";
        }

        if(!empty($filters['dateTo'])){
            $conditions .= " AND t.taskDueDate <= ?";
            $params[] = $filters['dateTo'];
            $types .= "s";
        }

        if(!empty($filters['search'])){
            $conditions .= " AND (t.taskTitle LIKE ? OR t.taskDescription LIKE ?)";
            $search = "%" . $filters['search'] . "%";
            $params[] = $search;
            $params[] = $search;
            $types .= "ss";
        }

        return [$conditions, $params, $types];
    }

    public function getStatusStatistics($filters = []){//get tasks grouped by status
        [$conditions, $params, $types] = $this->buildStatisticsFilter($filters);

        $sql = "SELECT s.status, COUNT(t.idTask) AS total
                FROM STATUSES s
                LEFT JOIN TASKS t ON t.idStatus = s.idStatus $conditions
                GROUP BY s.idStatus, s.status
                ORDER BY s.idStatus";

        $stmt = $this->conn->prepare($sql);

        if(!empty($params)){
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getPriorityStatistics($filters = []){//get tasks grouped by priority
        [$conditions, $params, $types] = $this->buildStatisticsFilter($filters);

        $sql = "SELECT p.priority, COUNT(t.idTask) AS total
                FROM PRIORITIES p
                LEFT JOIN TASKS t ON t.idPriority = p.idPriority $conditions
                GROUP BY p.idPriority, p.priority
                ORDER BY p.idPriority";

        $stmt = $this->conn->prepare($sql);

        if(!empty($params)){
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getCategoryStatistics($filters = []){//get tasks grouped by category
        [$conditions, $params, $types] = $this->buildStatisticsFilter($filters);

        $sql = "SELECT c.category, COUNT(t.idTask) AS total
                FROM CATEGORIES c
                LEFT JOIN TASKS t ON t.idCategory = c.idCategory $conditions
                GROUP BY c.idCategory, c.category
                ORDER BY c.idCategory";

        $stmt = $this->conn->prepare($sql);

        if(!empty($params)){
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    //get overdue tasks
    public function getOverdueTasks(){
        $sql = "SELECT t.*, p.priority, s.status, c.category, l.level
                FROM TASKS t
                JOIN PRIORITIES p USING (idPriority)
                JOIN STATUSES s USING (idStatus)
                JOIN CATEGORIES c USING (idCategory)
                JOIN LEVELS l USING (idLevel)
                WHERE t.isArchived = 0
                AND t.taskDueDate < CURDATE()
                AND t.idStatus NOT IN (3, 4)
                ORDER BY t.taskDueDate ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    //get upcoming tasks (today and next 7 days)
    public function getUpcomingTasks(){
        $sql = "SELECT t.*, p.priority, s.status, c.category, l.level
                FROM TASKS t
                JOIN PRIORITIES p USING (idPriority)
                JOIN STATUSES s USING (idStatus)
                JOIN CATEGORIES c USING (idCategory)
                JOIN LEVELS l USING (idLevel)
                WHERE t.isArchived = 0
                AND t.taskDueDate BETWEEN CURDATE()
                AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                AND t.idStatus NOT IN (3, 4)
                ORDER BY t.taskDueDate ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    //get archived tasks
    public function getArchivedTasks(){
        $sql = "SELECT t.*, p.priority, s.status, c.category, l.level
                FROM TASKS t
                JOIN PRIORITIES p USING (idPriority)
                JOIN STATUSES s USING (idStatus)
                JOIN CATEGORIES c USING (idCategory)
                JOIN LEVELS l USING (idLevel)
                WHERE t.isArchived = 1
                ORDER BY t.updatedAt DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    //archive a task
    public function archiveTask($taskId){
        $stmt = $this->conn->prepare(
            "UPDATE TASKS SET isArchived = 1
             WHERE idTask = ? AND isArchived = 0"
        );
        $stmt->bind_param("i", $taskId);
        return $stmt->execute() && $stmt->affected_rows > 0;
    }

    //restore a task from archive
    public function restoreTask($taskId){
        $stmt = $this->conn->prepare(
            "UPDATE TASKS SET isArchived = 0
             WHERE idTask = ? AND isArchived = 1"
        );

        $stmt->bind_param("i", $taskId);
        return $stmt->execute() && $stmt->affected_rows > 0;
    }

    //get due date notification counts
    public function getTaskNotifications(){
        $sql = "SELECT
                    SUM(CASE
                        WHEN taskDueDate < CURDATE() THEN 1
                        ELSE 0
                    END) AS overdue,
                    SUM(CASE
                        WHEN taskDueDate = CURDATE() THEN 1
                        ELSE 0
                    END) AS dueToday,
                    SUM(CASE
                        WHEN taskDueDate > CURDATE()
                        AND taskDueDate <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                        THEN 1
                        ELSE 0
                    END) AS upcoming
                FROM TASKS
                WHERE isArchived = 0
                AND idStatus NOT IN (3, 4)
                AND taskDueDate IS NOT NULL";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();
        return [
            'overdue' => (int) ($result['overdue'] ?? 0),
            'dueToday' => (int) ($result['dueToday'] ?? 0),
            'upcoming' => (int) ($result['upcoming'] ?? 0)
        ];
    }
}
?>