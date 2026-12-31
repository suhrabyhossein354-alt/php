<?php

// users.php

require_once "session.php";
require_once "database.php";

$stmt = $pdo->query("SELECT id, username, email, age FROM user");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
$_SESSION["user_id"] ;

foreach($users as $user) {
    echo "<br>" . htmlspecialchars($user["id"], ENT_QUOTES, "UTF-8") . "<br>" . htmlspecialchars($user["username"], ENT_QUOTES, "UTF-8") . "<br>" . htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") . "<br>" . htmlspecialchars($user["age"], ENT_QUOTES, "UTF-8") . "<br>" . "------------------------";
    echo '<br><a href="edit_user.php?id=' . (int)$user["id"] . '">Manage user</a><br>';
}

?>