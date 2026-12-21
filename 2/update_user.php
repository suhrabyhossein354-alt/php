<?php

// update_user.php

require_once "database.php";

$username = $_POST["username"] ?? "";
$id = $_POST["id"] ?? "";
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
    echo "user updating feild";
}





?>