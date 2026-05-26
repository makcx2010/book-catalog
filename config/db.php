<?php

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$name = getenv('DB_NAME') ?: 'book_catalog';

return [
    'class' => \yii\db\Connection::class,
    'dsn' => "mysql:host=$host;port=$port;dbname=$name",
    'username' => getenv('DB_USER') ?: 'book_catalog',
    'password' => getenv('DB_PASSWORD') ?: 'book_catalog',
    'charset' => 'utf8mb4',
];
