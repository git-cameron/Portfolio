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

    $commentId = $_POST["commentId"] ?? null;

    if (!$commentId || !is_numeric($commentId)) {
        header("Location: /");
        exit;
    }

    require_once __DIR__."/../config.php";

    $stmt = $conn->prepare("SELECT user_id, post_id From comments WHERE id = ?");
    $stmt->bind_param("i", $commentId);
    $stmt->execute();
    $comment = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Comment does not exist
    if (!$comment) {
        header("Location: /");
        exit;
    }

    if ($_SESSION["id"] != $comment["user_id"] && !$_SESSION["admin"]) {
        http_response_code(403);
        header("Location: /post?id={$comment["post_id"]}");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->bind_param("i", $commentId);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: /post?id={$comment["post_id"]}");
    exit;