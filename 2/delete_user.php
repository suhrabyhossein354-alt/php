<?php

// delete_user.php

require_once "database.php";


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