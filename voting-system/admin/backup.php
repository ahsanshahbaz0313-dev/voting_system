<?php
// admin/backup.php
require_once '../includes/header.php';
require_once '../config/database.php';

if (!has_permission('manage_users.php')) {
    echo "<h1>Access Denied</h1>"; require_once '../includes/footer.php'; exit;
}

$database = new Database();
$db = $database->getConnection();

if (isset($_GET['backup'])) {
    $tables = [];
    $result = $db->query('SHOW TABLES');
    while ($row = $result->fetch(PDO::FETCH_NUM)) {
        $tables[] = $row[0];
    }

    $sql = "-- Database Backup\n-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
    
    foreach ($tables as $table) {
        $sql .= "DROP TABLE IF EXISTS `$table`;\n";
        $create = $db->query("SHOW CREATE TABLE `$table`")->fetch();
        $sql .= $create[1] . ";\n\n";
        
        $rows = $db->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $values = array_map(function($val) use ($db) {
                return $val === null ? 'NULL' : "'" . $db->quote($val) . "'";
            }, $row);
            $sql .= "INSERT INTO `$table` VALUES (" . implode(', ', $values) . ");\n";
        }
        $sql .= "\n";
    }

    header('Content-Type: text/sql');
    header('Content-Disposition: attachment; filename="backup_' . date('Y-m-d_H-i-s') . '.sql"');
    echo $sql;
    exit;
}
?>

<h2>Database Backup</h2>
<div class="card">
    <div class="card-body">
        <p>Download a complete backup of your database.</p>
        <a href="?backup=1" class="btn btn-primary">
            <i class="fas fa-download me-2"></i>Download Backup
        </a>
        <p class="text-muted small mt-2">Backup includes all tables: users, elections, candidates, votes, etc.</p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>