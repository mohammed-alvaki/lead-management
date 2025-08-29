<?php
$host = 'localhost';
$db   = 'htmcssjs_mohammed_database';
$user = 'htmcssjs_mohammed_alvaki';
$pass = 'VmMe#dyE6MyKbO(=';

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
