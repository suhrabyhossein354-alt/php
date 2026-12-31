<?php

// login_procces.php

require_once "session.php";
require_once "database.php";

$login_errors = [];
$password = $_POST["password"] ?? null;

$token = $_POST["csrf_token"] ?? "";

if (
    !is_string($token) ||
    !hash_equals($_SESSION["csrf_token"], $token) 
) {
    http_response_code(403);
    exit("invalid csrf token");
}

if(isset($_POST["email"]) && is_string(($_POST["email"]))){
    $email = trim($_POST["email"]);

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $login_errors[] = "enter a valid email";
    }else {
        
        $sql = "SELECT * FROM user WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":email" => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if(empty($user)) {
            $login_errors[] = "login failed";
        } else{
            if($user && password_verify($password, $user["password"])) {
                session_regenerate_id(true);
                $_SESSION["is_logged_in"] = true;
                $_SESSION["user_id"] = $user["id"];
                header("Location: index.php", true, 303);
                exit("login seccessfull");
            } else {
                $login_errors[] = "Invalid email or password";
            }
        } 
        


        


    }
} else{
    $login_errors[] = "fill the fields";
}


if(!empty($login_errors)) {
    $_SESSION["login_errors"] = $login_errors;
    header("Location: login.php", true, 303);
}



?>
