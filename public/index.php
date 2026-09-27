<?php 
    // Path definitions
    define("PAGES", __DIR__."/../src/pages/");
    define("PARTIALS", __DIR__."/../src/partials/");

    // Router for clean URLs
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = trim(preg_replace("/[^a-z0-9-]+/", "-", strtolower($uri)), "-");

    if ($uri === "home") {
        header("Location: /");
        exit;
    }

    $uri = $uri ? : "home";
    $file = PAGES.$uri.".php";
    
    if (file_exists($file)) {
        require $file;
    } else {
        http_response_code(404);
        require PAGES."404.php";
    }
