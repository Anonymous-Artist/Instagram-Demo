<?php

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'demo_social';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');


$DEMO_USERS = [

    'suthar_dishant'   => 'ethical_hacker@08##_A1',
];


define('ADMIN_PASS', 'imadmin123');
