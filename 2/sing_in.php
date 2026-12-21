<?php 

// sing_in.php



?>




<form action="process.php" method="POST"> 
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