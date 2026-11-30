<?php

declare(strict_types=1);

/**
 * Lightweight MySQL connection for the educational SAEK copy.
 * Automatically creates the `saek_users` database and `users` table if missing.
 */
function getDb(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $host = '127.0.0.1';
    $port = '3306';
    $dbName = 'saek_users';
    $username = 'root';
    $password = '';

    $pdo = new PDO(
        "mysql:host={$host};port={$port};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");

    initUsersDatabase($pdo);

    return $pdo;
}

function initUsersDatabase(PDO $pdo): void
{
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS users (
            id VARCHAR(64) PRIMARY KEY,
            email VARCHAR(255) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            name VARCHAR(255) NOT NULL,
            role VARCHAR(20) NOT NULL DEFAULT \'CLIENT\',
            avatar VARCHAR(255) NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ');

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS notifications (
            id VARCHAR(64) PRIMARY KEY,
            user_id VARCHAR(64) NOT NULL,
            title VARCHAR(255) NOT NULL,
            body TEXT NOT NULL,
            type VARCHAR(50) NOT NULL DEFAULT \'SYSTEM\',
            is_read TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL,
            CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ');

    $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($userCount === 0) {
        $now = gmdate('Y-m-d H:i:s');
        $demoUsers = [
            [
                'id' => 'usr_admin_001',
                'email' => 'admin@saek-demo.gr',
                'password' => 'Admin1234',
                'name' => 'Διαχειριστής SAEK',
                'role' => 'ADMIN',
            ],
            [
                'id' => 'usr_client_001',
                'email' => 'client@saek-demo.gr',
                'password' => 'Client1234',
                'name' => 'Πελάτης Demo',
                'role' => 'CLIENT',
            ],
            [
                'id' => 'usr_student_001',
                'email' => 'student@saek-demo.gr',
                'password' => 'Student1234',
                'name' => 'Σπουδαστής SAEK',
                'role' => 'CLIENT',
            ],
        ];

        $stmt = $pdo->prepare('
            INSERT IGNORE INTO users (id, email, password_hash, name, role, avatar, is_active, created_at, updated_at)
            VALUES (:id, :email, :password_hash, :name, :role, NULL, 1, :created_at, :updated_at)
        ');

        foreach ($demoUsers as $user) {
            $stmt->execute([
                ':id' => $user['id'],
                ':email' => $user['email'],
                ':password_hash' => password_hash($user['password'], PASSWORD_BCRYPT),
                ':name' => $user['name'],
                ':role' => $user['role'],
                ':created_at' => $now,
                ':updated_at' => $now,
            ]);
        }
    }

    $notifCount = (int) $pdo->query('SELECT COUNT(*) FROM notifications')->fetchColumn();
    if ($notifCount === 0) {
        $demoNotifications = [
            [
                'id' => 'notif_c_1',
                'user_id' => 'usr_client_001',
                'title' => 'Πρόσληψη Εργαζομένου',
                'body' => 'περιμένω έως τις 15/12 να μου φέρεις τα στοιχεία του εργαζόμενου για να κάνω την πρόσληψη',
                'type' => 'REMINDER',
                'is_read' => 0,
                'created_at' => '2026-11-30 10:00:00',
            ],
            [
                'id' => 'notif_c_2',
                'user_id' => 'usr_client_001',
                'title' => 'Δώρο Χριστουγέννων',
                'body' => 'το δώρο Χριστουγέννων πληρώνεται έως τις 21/12',
                'type' => 'REMINDER',
                'is_read' => 0,
                'created_at' => '2026-11-29 09:30:00',
            ],
            [
                'id' => 'notif_s_1',
                'user_id' => 'usr_student_001',
                'title' => 'Μισθοδοσία Νοεμβρίου',
                'body' => 'έχω στείλει στο email σου την μισθοδοσία του Νοεμβρίου',
                'type' => 'SYSTEM',
                'is_read' => 0,
                'created_at' => '2026-11-30 11:00:00',
            ],
            [
                'id' => 'notif_s_2',
                'user_id' => 'usr_student_001',
                'title' => 'Κάρτα Εργασίας',
                'body' => 'ο εργαζόμενος δεν χτύπησε την κάρτα εργασίας στις 30/11',
                'type' => 'REMINDER',
                'is_read' => 0,
                'created_at' => '2026-11-30 08:15:00',
            ],
            [
                'id' => 'notif_a_1',
                'user_id' => 'usr_admin_001',
                'title' => 'Επισκόπηση Συστήματος',
                'body' => 'Είστε συνδεδεμένος ως Διαχειριστής. Ενεργοί λογαριασμοί πελατών: 2.',
                'type' => 'SYSTEM',
                'is_read' => 1,
                'created_at' => '2026-11-30 08:00:00',
            ],
        ];

        $nStmt = $pdo->prepare('
            INSERT IGNORE INTO notifications (id, user_id, title, body, type, is_read, created_at)
            VALUES (:id, :user_id, :title, :body, :type, :is_read, :created_at)
        ');

        foreach ($demoNotifications as $n) {
            $nStmt->execute([
                ':id' => $n['id'],
                ':user_id' => $n['user_id'],
                ':title' => $n['title'],
                ':body' => $n['body'],
                ':type' => $n['type'],
                ':is_read' => $n['is_read'],
                ':created_at' => $n['created_at'],
            ]);
        }
    }
}
