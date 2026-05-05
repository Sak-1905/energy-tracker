<?php
include 'db.php';

$schema = "
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS energy_usage (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    date DATE NOT NULL,
    appliance TEXT NOT NULL,
    energy REAL NOT NULL,
    duration TEXT,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_energy_user_id ON energy_usage(user_id);
CREATE INDEX IF NOT EXISTS idx_energy_date ON energy_usage(date);
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
";

$db->exec($schema);

echo 'Database initialized successfully! Tables created.';
?>

