<?php
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        header("Location: /");
        exit;
    }

    session_start();

    if (!isset($_SESSION["id"])) {
        http_response_code(403);
        header("Location: /login");
        exit;
    }

    $postId = $_POST["postId"] ?? null;
    $content = trim($_POST["content"] ?? "");

    if (!$postId || !is_numeric($postId)) {
        header("Location: /");
        exit;
    }

    if (!$content) {
        $_SESSION["error"] = "Please write a comment.";
        header("Location: /post?id={$postId}");
        exit;
    }

    require_once __DIR__."/../config.php";

    $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $postId, $_SESSION["id"], $content);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: /post?id={$postId}");
    exit;