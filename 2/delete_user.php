<?php
 
// delete_user.php

require_once "session.php";
require_once "database.php";

$token = $_POST["csrf_token"] ?? "";

if (
    !is_string($token) ||
    !hash_equals($_SESSION["csrf_token"], $token) 
) {
    http_response_code(403);
    exit("invalid csrf token");
}

$id = $_POST["id"] ?? "";

if (!is_string($id) || !ctype_digit($id) || (int) $id < 1) {
    exit("Invalid ID");
}

$id = (int) $id;

$check = $pdo->prepare("SELECT id FROM user WHERE id = :id");
$check->execute([
    ":id" => $id
]);

if (!$check->fetch(PDO::FETCH_ASSOC)) {
    exit("User not found");
}

$sql = "DELETE FROM user WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":id" => $id,
]
);

$user = $stmt->rowCount();

if($user > 0){
    echo "seccessfully";
} else {
    echo "unseccessfully";
}


?>