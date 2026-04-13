<?php
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        header("Location: /");
        exit;
    }

    session_start();

    if (!isset($_SESSION["id"]) || !$_SESSION["admin"]) {
        http_response_code(403);
        header("Location: /login");
        exit;
    }

    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if (!$title || !$content) {
        $_SESSION["error"] = "Please fill in all details.";
        header("Location: /new-post");
        exit;
    }

    require_once __DIR__."/../config.php";

    $stmt = $conn->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $_SESSION["id"], $title, $content);
    $stmt->execute();
    $stmt->close();

    header("Location: /post?id={$conn->insert_id}");
    $conn->close();
    exit;