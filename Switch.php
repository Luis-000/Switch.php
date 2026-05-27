<?php

$date = date("l");

//$date = "John Cena";

switch ($date) {
    case "Monday":
        echo "I hate Mondays!";
        break;
    case "Tuesday":
        echo "It's Taco Tuesday!";
        break;
    case "Wednesday":
        echo "Middle of the Week!";
        break;
    case "Thursday":
        echo "It's almost Friday!";
        break;
    case "Friday":
        echo "Finally Friday!";
        break;
    case "Saturday":
        echo "Finally I don't need to work today!";
        break;
    case "Sunday":
        echo "Can't believe I gotta go work tomorrow!";
        break;
    default:
        echo "'{$date}' is not a day!";
}
