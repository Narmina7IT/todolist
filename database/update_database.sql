USE todolist;

-- add task description
ALTER TABLE TASKS
ADD COLUMN taskDescription TEXT NULL AFTER taskTitle;

-- make due date optional
ALTER TABLE TASKS
MODIFY COLUMN taskDueDate DATE NULL;

-- add creation and update dates
ALTER TABLE TASKS
ADD COLUMN createdAt TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
ADD COLUMN updatedAt TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
ON UPDATE CURRENT_TIMESTAMP;

-- update existing status names without changing their IDs
UPDATE STATUSES
SET status = 'Pending'
WHERE idStatus = 1;

UPDATE STATUSES
SET status = 'In Progress'
WHERE idStatus = 2;

-- add Cancelled status
INSERT INTO STATUSES (status)
VALUES ('Cancelled');