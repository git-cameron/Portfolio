<?php
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        header("Location: /");
        exit;
    }

    session_start();

    $email = trim(strtolower($_POST["email"]) ?? "");
    $password = $_POST["password"] ?? "";

    // Input validation
    if (!$email || !$password) {
        $_SESSION["error"] = "Please fill in all details.";
        header("Location: /login");
        exit;
    } else if (strlen($email) > 255) {
        $_SESSION["error"] = "Email is too long.";
        header("Location: /login");
        exit;
    }

    require_once CONFIG;

    // Get user details
    $stmt = $conn->prepare("SELECT id, name, password, is_admin FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();

    // Login failed
    if (!$user || !password_verify($password, $user["password"])) {
        $_SESSION["error"] = "Invalid email or password";   
        header("Location: /login");
        exit;
    }

    // login
    $redirect = $_SESSION["redirect"] ?? "/";
    unset($_SESSION["redirect"]);
    $_SESSION["id"] = $user["id"];
    $_SESSION["name"] = $user["name"];
    $_SESSION["admin"] = $user["is_admin"];
    header("Location: {$redirect}");
    exit;