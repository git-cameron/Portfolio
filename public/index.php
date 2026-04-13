<?php 
    // Path definitions
    define("CONFIG", __DIR__."/../config.php");
    define("PAGES", __DIR__."/../src/pages/");
    define("PARTIALS", __DIR__."/../src/partials/");
    define("PROCESS", __DIR__."/../src/process/");

    // Router for clean URLs
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = trim(preg_replace("/[^a-z0-9-]+/", "-", strtolower($uri)), "-");

    if ($uri === "home") {
        header("Location: /");
        exit;
    }

    $uri = $uri ? : "home";

    if (str_starts_with($uri, "process-")) $file = PROCESS.substr($uri, 8).".php";
    else $file = PAGES.$uri.".php";
    
    if (file_exists($file)) {
        require $file;
    } else {
        http_response_code(404);
        require PAGES."404.php";
    }
