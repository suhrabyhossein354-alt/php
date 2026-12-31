<?php

// edit_user.php

require_once "auth.php";
require_once "session.php";

$user = $currentUser;
?>


 
<form action="update_user.php" method="POST"> 
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
    <input name="id" type="hidden" value="<?= htmlspecialchars((string)$user["id"], ENT_QUOTES, "UTF-8") ?>">
    <label for="username">Update username | curent is <?php echo htmlspecialchars($user["username"]); ?></label>
    <input name="username" id="username" type="text" required>
    
    <button type="submit" id="submit_button">Submit</button>
</form>


<form action="delete_user.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_Quotes, "UTF-8") ?>">
    <input name="id" type="hidden" value="<?= htmlspecialchars((string)$user["id"], ENT_QUOTES, "UTF-8") ?>">
    <button type="submit" id="submit_button">DELETE ACOUNT</button>
</form>



