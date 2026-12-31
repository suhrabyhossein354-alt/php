<?php

// logout.php

require_once "session.php";



$sessionToken = $_SESSION["csrf_token"] ?? null;
$submittedToken = $_POST["csrf_token"] ?? null;

if (
    is_string($sessionToken) &&
    is_string($submittedToken) &&
    hash_equals($sessionToken, $submittedToken) &&
    $_SERVER["REQUEST_METHOD"] === "POST"
) { 
    $_SESSION = [];

    if (ini_get("session.use_cookies")){
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    header("Location: login.php", true, 303);
    exit();
}   elseif($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed");
} else {
    http_response_code(403);
    exit("Forbidden");
}



?>