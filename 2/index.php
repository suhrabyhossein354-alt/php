<?php

// index.php

// require_once "database.php";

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

<a href="users.php">Profile</a>


<form action="find_user.php" method="GET"> 
        <label for="email">Search user</label>
        <input name="email" id="email" type="email" required>
        
        <button type="submit" id="submit_button">Submit</button>
</form>

