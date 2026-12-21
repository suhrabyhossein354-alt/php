<?php

// find_user.php

require_once "database.php";

$email = $_GET["email"] ?? "";
$sql = "SELECT id, username, email FROM user WHERE email = :email LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":email" => $email
]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    foreach ($user as $key => $value) {
        echo htmlspecialchars($key, ENT_QUOTES, "UTF-8") . ": " .
        htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8") . "<br>";
    }
} else {
    echo "user not found;";
}

?>