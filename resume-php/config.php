<?php
declare(strict_types=1);

function database(): PDO
{
    $host = getenv('RESUME_DB_HOST') ?: '127.0.0.1';
    $port = getenv('RESUME_DB_PORT') ?: '3306';
    $name = getenv('RESUME_DB_NAME') ?: 'saburi_resume';
    $user = getenv('RESUME_DB_USER') ?: 'root';
    $pass = getenv('RESUME_DB_PASS') ?: '';
    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
