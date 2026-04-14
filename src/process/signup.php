<?php
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        header("Location: /");
        exit;
    }

    session_start();

    $name = trim($_POST["name"] ?? "");
    $email = trim(strtolower($_POST["email"]) ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    // Input validation
    if (!$name || !$email || !$password || !$confirmPassword) {
        $_SESSION["error"] = "Please fill in all details.";
        header("Location: /signup");
        exit;
    } else if (strlen($name) > 100) {
        $_SESSION["error"] = "Name is too long.";
        header("Location: /signup");
        exit;
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["error"] = "Please enter a valid email.";
        header("Location: /signup");
        exit;
    } else if (strlen($email) > 255) {
        $_SESSION["error"] = "Email is too long.";
        header("Location: /signup");
        exit;
    } else if ($password !== $confirmPassword) {
        $_SESSION["error"] = "Passwords do not match";
        header("Location: /signup");
        exit;
    }

    require_once CONFIG;

    // Check if user with email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION["error"] = "An account with that email already exists.";
        header("Location: /signup");
        exit;
    }

    $stmt->close();

    // Insert user into table
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $passwordHash);
    $stmt->execute();
    $stmt->close();

    // login
    $redirect = $_SESSION["redirect"] ?? "/";
    unset($_SESSION["redirect"]);
    $_SESSION["id"] = $conn->insert_id;
    $_SESSION["name"] = $name;
    $_SESSION["admin"] = 0;
    $conn->close();
    header("Location: {$redirect}");
    exit;