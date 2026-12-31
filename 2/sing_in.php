<?php 

// sing_in.php

require_once "session.php";

if(isset($_SESSION["errors"])){
        $errors = $_SESSION["errors"];
        foreach($errors as $value){
                echo $value;
        }
        unset($_SESSION["errors"]);

} 
?>

 


<form action="process.php" method="POST"> 
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
        <label for="username">Username</label>
        <input name="username" id="username" type="text" required>
        <label for="age">Age</label>
        <input name="age" id="age" type="number" required>
        <label for="email">Email</label>
        <input name="email" id="email" type="email" required>
        <label for="password">Password</label>
        <input name="password" id="password" type="password" required>
        <label for="confirm_password">Confirm password</label>
        <input name="confirm_password" id="confirm_password" type="password" required>

        <button type="submit" id="submit_button">Submit</button>
</form>