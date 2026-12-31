<?php
 
// auth.php

require_once "session.php";
require_once "database.php";

$user_id = $_SESSION["user_id"] ?? null;
$validUserId = filter_var($user_id, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

if (($_SESSION["is_logged_in"] ?? false) !== true || $validUserId === false) {
    header("Location: login.php", true, 303);
    exit;
}

$sql = "SELECT username, age, email FROM user WHERE id = :id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":id" => $validUserId
    ]);

$currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$currentUser){

    session_destroy();

    header("Location: login.php", true, 303);
    exit;
} 



?>