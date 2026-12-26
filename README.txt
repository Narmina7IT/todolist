BACK-END TASK MANAGER (TO-DO LIST)
PHP + MySQL

PUBLIC APPLICATION:
https://narminasharifova.alwaysdata.net

PROJECT CONTENTS:
- PHP files for task management and application logic.
- PHP classes for Task, Category, Priority, Status, Level and Tag.
- MySQL database scripts.
- CSS stylesheets.
- JavaScript file for dashboard charts.

REQUIREMENTS:
- PHP
- MySQL or MariaDB
- Apache web server
- MySQLi PHP extension

LOCAL INSTALLATION:
1. Copy the project folder into the web server directory.
2. Create a MySQL database named todolist.
3. Import database/todolist.sql into the database.
4. Check the local database settings in config/database.php.
5. Open http://localhost/todolist/ in a browser.

DATABASE CONFIGURATION:
The local configuration uses MySQL user root with an empty password.
For remote hosting, replace YOUR_REMOTE_PASSWORD with the actual database password and configure the appropriate database credentials.

IMPORTANT:
database/todolist.sql is the complete current database dump.
database/update_database.sql is an earlier migration script. Do not execute it after importing the complete database dump.

SECURITY:
The submitted configuration does not contain the actual remote database password.
