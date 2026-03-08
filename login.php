<?php

require 'vendor/autoload.php';
require 'authenticate.php';


//get username and password from user input, and create the 
//jwt token and refresh token if the username and password are correct

const USERNAME = "admin";
const PASSWORD = "a";

$username = readline("Enter username: ");
$password = readline("Enter password: ");

$auth = new Authenticate();

try {
    $tokens = $auth->login($username, $password);
    echo "Login successful!\n";
    echo "JWT Token: " . $tokens['jwt'] . "\n";
    echo "Refresh Token: " . $tokens['refresh_token'] . "\n";
} catch (Exception $e) {
    echo "Login failed: "  . $e->getMessage() .  "\n";
}
