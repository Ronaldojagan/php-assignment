<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function getDbConnection()
{
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbName = 'student_assignments';

    $conn = new mysqli($host, $user, $pass);
    $conn->set_charset('utf8mb4');

    $conn->query("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db($dbName);

    $conn->query(
        "CREATE TABLE IF NOT EXISTS `students` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(120) NOT NULL,
            `gender` VARCHAR(20) NOT NULL,
            `standard` VARCHAR(50) NOT NULL,
            `dob` DATE NOT NULL,
            `age` INT UNSIGNED NOT NULL,
            `email` VARCHAR(160) NOT NULL,
            `father_name` VARCHAR(120) NOT NULL,
            `father_mobile` VARCHAR(10) NOT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    return $conn;
}
