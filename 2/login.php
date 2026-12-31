<?php

// login.php

require_once "session.php";

if(isset($_SESSION["login_errors"])){
        $login_errors = $_SESSION["login_errors"];
        foreach($login_errors as $error){
                echo $error;
        }
        unset($_SESSION["login_errors"]);
}
 


?>




<form action="login_procces.php" method="POST"> 
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">
        <label for="email">Email</label>
        <input name="email" id="email" type="email" required>
        <label for="password">Password</label>
        <input name="password" id="password" type="password" required>
        

        <button type="submit" id="submit_button">Submit</button>
</form> 

<a href="sing_in.php">don't have acount? create one.</a>