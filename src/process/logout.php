<?php
    session_start();
    $redirect = $_SESSION["redirect"] ?? "/";
    session_unset();
    session_destroy();
    session_start();
    $_SESSION["redirect"] = $redirect;
    header("Location: ".($_SERVER["HTTP_REFERER"] ?? "/"));
    exit;