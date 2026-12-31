<?php

// process.php

require_once "session.php";
require_once "database.php";




$validage = false;
$errors = [];

$token = $_POST["csrf_token"] ?? "";

if (
    !is_string($token) ||
    !hash_equals($_SESSION["csrf_token"], $token) 
) {
    http_response_code(403);
    exit("invalid csrf token");
}

if(isset($_POST["username"]) && is_string($_POST["username"])){


    $username = trim($_POST["username"] ?? "");

    if($username === ""){
        $errors[] = "please enter the username" . "<br>";
    }

}   else {
        $errors[] = "enter a valid username";
}

if (isset($_POST["age"]) && is_string($_POST["age"])){
    $age = $_POST["age"] ?? "";

    $validage = filter_var($age, FILTER_VALIDATE_INT);

    if($validage === false || ($validage > 120 || $validage < 13)){
        $errors[] = "invalid age" . "<br>";
    }


} else {
    $errors[] = "enter a valid age";
}



if(isset($_POST["email"]) && is_string($_POST["email"])){

    $email = trim($_POST["email"] ?? "");


    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "please enter a valid email" . "<br>";
    } else {
        $sql = "SELECT id FROM user WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":email" => $email
        ]);
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
        if($existingUser){
            $errors[] = "This email is already registered.";
        }
    }


} else {
    $errors[] = "enter a valid email";
}

if(isset($_POST["password"]) && is_string($_POST["password"]) && isset($_POST["confirm_password"]) && is_string($_POST["confirm_password"])){

    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if(strlen($password) < 8){
        $errors[] = "password most have at least 8 charachters" . "<br>";
    }

    if($password !== $confirm_password){
        $errors[] = "password and confirm pasword most be similar" . "<br>";
    }

} else { 
    $errors[] = "enter a valid password";
}
    





    

    

    


if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    header("Location: sing_in.php", true, 303);
    exit();
} else {
    try {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO user(username, email, age, password) VALUES(:username, :email, :age, :password)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":username" => $username,
            ":age" => $validage,
            ":email" => $email,
            ":password" => $hashed_password,
        ]);
        echo "user add seccessfully";
        $user_information_sql = "SELECT id FROM user WHERE username = :username";
        $stmt = $pdo->prepare($user_information_sql);
        $stmt->execute([
            ":username" => $username
        ]);
        $user_information = $stmt->fetch(PDO::FETCH_ASSOC);
        $id = $pdo->lastInsertId();
        $_SESSION["user_id"] = $id;
    } catch(PDOException $e) {
        error_log($e->getMessage());
        exit("feiled");
    }

    



    header("Location: index.php", true, 303);
    exit;

}









?>