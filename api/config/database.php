<?php
class Database {
    public static function connect() {
        $conn = new mysqli("localhost", "root", "Mysql2025", "patient_db");

        if ($conn->connect_error) {
            die("Database connection failed");
        }

        return $conn;
    }
}
