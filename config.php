<?php
// config.php
session_start();
$DB_HOST = 'localhost:4306';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'spk_beasiswa';


$db = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($db->connect_errno) {
    die('Database connection failed: ' . $db->connect_error);
}
