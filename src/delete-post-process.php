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

    if (!$postId || !is_numeric($postId)) {
        header("Location: /");
        exit;
    }

    require_once __DIR__."/../config.php";

    $stmt = $conn->prepare("SELECT user_id From posts WHERE id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $post = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Post does not exist
    if (!$post) {
        header("Location: /");
        exit;
    }

    if ($_SESSION["id"] != $post["user_id"] && !$_SESSION["admin"]) {
        http_response_code(403);
        header("Location: /blog");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: /blog");
    exit;