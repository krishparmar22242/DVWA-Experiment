<?php

header("X-XSS-Protection: 0");

if (!empty($_GET['name'])) {

    $userInput = $_GET['name'];

    $sanitizedInput = htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');

    $greeting = "Hello there, {$sanitizedInput}!";


    echo "<p>{$greeting}</p>";
}

?>