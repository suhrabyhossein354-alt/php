<?php


//TRAININGS 



// if(
//     isset($_POST["username"], $_POST["email"]) 
//     && trim($_POST["username"]) !== "" 
//     && filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))
//     {
//     $username = $_POST["username"];
//     $email = $_POST["email"];
//     echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
//     echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
// } else{
//     echo "invalid inputs";
// }





if (
    isset($_POST["username"], $_POST["email"])
    && trim($_POST["username"]) !== "" 
    && strlen(trim($_POST["username"])) > 4
    && filter_var($_POST["email"], FILTER_VALIDATE_EMAIL) ) 
    {
        $username = $_POST["username"];    
        $email = $_POST["email"];   
        echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); 
        echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); 
    }
    else{
        echo "invalid inputs (username or email)";
    }

?>