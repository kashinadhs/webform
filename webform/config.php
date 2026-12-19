<?php
const DB_DIR  = __DIR__ . '/../webform_data';
const DB_FILE = DB_DIR . '/webform.sqlite';

function getPDO(): PDO {
    if (!is_dir(DB_DIR)) {
        mkdir(DB_DIR, 0775, true);
    }

    $pdo = new PDO('sqlite:' . DB_FILE, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Creates the table automatically the first time
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS submissions (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name  VARCHAR(100) NOT NULL,
            email      VARCHAR(150) NOT NULL,
            phone      VARCHAR(20)  NOT NULL,
            course     VARCHAR(50)  NOT NULL,
            message    TEXT         NOT NULL,
            ip_address VARCHAR(45),
            created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
        )'
    );

    return $pdo;
}