<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Core/Database.php';

Database::connection();

echo 'Database connection successful.';
