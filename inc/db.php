<?php
// Simple PDO helper. Update credentials as needed.
function getPDO(): PDO {
    $host = '127.0.0.1';
    $user = 'root';
    $pass = '';
    $db = 'baron_stitches';
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8";
    $opts = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC];
    return new PDO($dsn, $user, $pass, $opts);
}
