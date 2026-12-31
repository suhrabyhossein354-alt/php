<?php

// update_user.php

require_once "session.php";
require_once "auth.php";

$update_errors = [];

$token = $_POST["csrf_token"] ?? "";

if (
    !is_string($token) ||
    !hash_equals($_SESSION["csrf_token"], $token) 
) {
    http_response_code(403);
    exit("invalid csrf token");
}

$username = $_POST["username"] ?? "";
$id = $currentUser["id"];
if($id !== $user_id) {
    $update_errors[] = "user updating failed";
} else {
    $sql = "UPDATE user SET username = :username WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":username" => $username,
        ":id" => $id
    ]);

    $user = $stmt->rowCount();

    if ($user > 0) {
        echo "username updated seccessfully";
    } else {
        $update_errors[] = "user updating failed";
    }
}


if (!empty($update_errors)) {
    header("Location: edit_user.php", true, 303);
    $_SESSION["update_errors"] = $update_errors;
} else {
    header("Location: index.php", true, 303);
}






?>