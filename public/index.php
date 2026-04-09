<?php 
    // Router for clean URLs
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = trim(preg_replace("/[^a-z0-9-]+/", "-", strtolower($uri)), "-");

    if ($uri === "home") {
        header("Location: /");
        exit;
    }

    $uri = $uri ? : "home";

    $file = __DIR__."/../src/{$uri}.php";
    
    if (file_exists($file)) {
        require $file;
    } else {
        http_response_code(404);
        require __DIR__."/../src/404.php";
    }
