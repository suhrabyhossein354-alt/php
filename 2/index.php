<?php

// index.php
 
// require_once "database.php";
require_once "session.php";

// $id = $_GET["id"] ?? "";

// $sql = "SELECT id, username FROM user WHERE id = :id";
// $stmt = $pdo->prepare($sql);
// $stmt->execute([
//     ":id" => $id
// ]);
// $user = $stmt->fetch(PDO::FETCH_ASSOC);
// if(!$user){
//     exit("User not found");
// }

?>

<a href="profile.php">Profile</a>
<br>
<a href="sing_in.php">Sing in</a>
<br>
<a href="login.php">Login</a>


<form action="find_user.php" method="GET"> 
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
        <label for="email">Search user</label>
        <input name="email" id="email" type="email" required>
        
        <button type="submit" id="submit_button">Submit</button>
</form>

