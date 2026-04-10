<?php
    define("DB_SERVER", "db");
    define("DB_USERNAME", "root");
    define("DB_PASSWORD", "Password");
    define("DB_NAME", "portfolio");

    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if ($conn->connect_error) die("Connection failed " . $conn->connect_error);