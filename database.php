<?php

$databaseUrl = getenv('DATABASE_URL') ?: getenv('DATABASE_PRIVATE_URL');
$host = getenv('DB_HOST') ?: getenv('PGHOST');
$port = getenv('DB_PORT') ?: getenv('PGPORT') ?: '5432';
$dbname = getenv('DB_NAME') ?: getenv('PGDATABASE');
$user = getenv('DB_USER') ?: getenv('PGUSER');
$password = getenv('DB_PASSWORD') ?: getenv('PGPASSWORD');
$sslMode = getenv('PGSSLMODE') ?: null;

if ($databaseUrl) {
    $parts = parse_url($databaseUrl);
    if (!is_array($parts) || empty($parts['host']) || empty($parts['path'])) {
        http_response_code(500);
        exit('Некорректная настройка DATABASE_URL');
    }

    $host = $parts['host'];
    $port = (string)($parts['port'] ?? 5432);
    $dbname = rawurldecode(ltrim($parts['path'], '/'));
    $user = rawurldecode($parts['user'] ?? '');
    $password = rawurldecode($parts['pass'] ?? '');
    parse_str($parts['query'] ?? '', $query);
    $sslMode = $query['sslmode'] ?? $sslMode;
}

if (!$host || !$dbname || !$user || $password === null || $password === '') {
    $localConfig = getenv('LOCALAPPDATA')
        ? getenv('LOCALAPPDATA') . DIRECTORY_SEPARATOR . 'Mobilograf' . DIRECTORY_SEPARATOR . 'database.php'
        : '';
    if ($localConfig && is_file($localConfig)) {
        require $localConfig;
        return;
    }

    http_response_code(500);
    exit('Не настроено подключение к базе данных');
}

$dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
if ($sslMode) {
    $dsn .= ";sslmode={$sslMode}";
}

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Не удалось подключиться к базе данных');
}
