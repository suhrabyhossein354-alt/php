<?php


//TRAININGS




// $name = "H";
// $age = 15;
// $username = "root";
// $height = 190;
// $isStudent = true;
// $numA = 20;
// $numB = 25;

// $resultSum = $numA + $numB;
// $resultSubtraction = $numA - $numB;
// $resultMultiplication = $numA * $numB;
// $resultDivision = $numA / $numB; 
// $resultRemaining = $numA % $numB;
// $resultBigger = $numA > $numB;
// $resultSmaller = $numA < $numB;
// $resultEqual = $numA === $numB;

// $score = 85;
// $operation = "multiply";

// $fullName = "        hossein programmer  ";

// echo "<h1>Hello $name!</h1>";
// echo "<h2>It seems you are $age</h2>";
// var_dump($age);
// var_dump($username);
// var_dump($height);
// var_dump($isStudent);
// echo "$resultSum, $resultSubtraction, $resultMultiplication, $resultEqual, $resultBigger, $resultSmaller, $resultDivision, $resultRemaining";
// echo "<h3>PHP Training</h3>";

// if($score <= 100 && $score >= 90) {
//     echo "A";
// } elseif($score < 90 && $score >= 75) {
//     echo "B";
// } elseif($score < 75 && $score >= 50) {
//     echo "C";
// } elseif($score < 50 && $score >= 0) {
//     echo "D";
// } else{
//     echo "invalid score";
// }


// switch ($operation) {
//     case "add":
//         echo 20 + 10;
//         break;
//     case "subtract":
//         echo 20 - 10;
//         break;
//     case "multiply":
//         echo 20 * 10;
//         break;
//     case "divide":
//         echo 20 / 10;
//         break;
//     default:
//         echo "Unknown operation";
//         break;    
// }
// echo "<br>";

// echo $fullName;

// echo "<br>";

// echo trim($fullName);

// echo "<br>";

// echo strtoupper($fullName);

// echo "<br>";

// echo str_replace("programmer", "developer", $fullName);

// echo "<br>";

// echo strtoupper(trim(str_replace("programmer", "developer", $fullName)));

// function formatName ($name) {
//     return strtoupper(trim($name));
// }

// echo "<br>";


// echo (formatName("    hossein developer2     "));


// $form = '
// <form action="process.php" method="POST">
// <input type="text" name="username">
// <input type="text" name="email">
// <button type="submit">Submit</button>
// </form>';

// echo $form





// $form = '
//     <form action="process.php" method="POST">
//         <input name="username" type="text" placeholder="username">
//         <input name="email" type="email" placeholder="email">
//         <button type="submit">SUBMITE</button>
//     </form>
// ';

// echo $form;



$user = [
    "name" => "Hossein",
    "age" => 15,
    "skill" => "php",
    "level" => "beginner"
];


echo $user["name"] . " " . $user["age"];
echo "<br>";
echo $user["level"];
echo "<br>";
$user["level"] = "high";
echo $user["level"];


foreach ($user as $key => $value) {
    echo $key . " : " . $value . "<br>";
}

$user["country"] = "Iran";
$user["skill"] = "Full Stack Development";
unset($user["age"]);

foreach ($user as $key => $value) {
    echo $key . " : " . $value . "<br>";
}

for ($i = 0; $i < 11; $i++) {
    if ($i % 2 === 0) {
    echo $i . "<br>";
    }
}

$n = 10;

while($n > 0){
    echo $n . "<br>";
    $n--; 
}


$scores = [18, 15, 20, 12, 9];

foreach ($scores as $score) {
    if ($score >= 10){
        echo "the " . $score . " passed" . "<br>";
    }else{
        echo "the " . $score . " failed" . "<br>";
    }
}

?>

