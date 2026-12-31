<?php

// profile.php

require_once "session.php";
require_once "auth.php";

if(!isset($user_id)) {
    echo "please sing in first" . "<br>" . "<a href='login.php'>Login</a>";
}

?>

<?php if ($user_id): ?>

<h2><?php echo $currentUser["username"] ?></h2>
<h3><?php echo $currentUser["age"] ?></h3>
<h3><?php echo $currentUser["email"] ?></h3>

<form action="update_user.php" method="POST"> 
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
    <input name="id" type="hidden" value="<?= htmlspecialchars((string)$user_id, ENT_QUOTES, "UTF-8") ?>">
    <label for="username">Update username | curent is <?php echo htmlspecialchars($currentUser["username"]); ?></label>
    <input name="username" id="username" type="text" required>
    
    <button type="submit" id="submit_button">Submit</button>
</form>


<form action="delete_user.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
    <input name="id" type="hidden" value="<?= htmlspecialchars((string)$user_id, ENT_QUOTES, "UTF-8") ?>">
    <button type="submit" id="submit_button" style="background-color: red;">DELETE ACOUNT</button>
</form>



<form action="logout.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
    <input type="hidden" name="logout" value="<?= htmlspecialchars((string)$currentUser, ENT_QUOTES, "UTF-8")?>">
    <button type="submit" style="background-color: red;">Logout</button>
</form>

<?php endif; ?>

