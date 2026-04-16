<?php
    define("DB_SERVER", getenv("DB_SERVER"));
    define("DB_NAME", getenv("DB_NAME"));
    define("DB_USERNAME", getenv("DB_USERNAME"));
    define("DB_PASSWORD", getenv("DB_PASSWORD"));

    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if ($conn->connect_error) die("Connection failed " . $conn->connect_error);