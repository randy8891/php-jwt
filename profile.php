<?php

//this is the profile resource, which requires a valid JWT token to access.

require 'vendor/autoload.php';
require 'authenticate.php';

$auth = new Authenticate();
$headers = new stdClass();

$secret_key = $auth->getSecretKey();
$jwt = readline("Enter your JWT token: ");
$refresh_token = readline("Enter your Refresh token: ");

$isAuth = $auth->isAuthenticated($jwt, $refresh_token);

if (!$isAuth['authenticated']) {
    echo $isAuth['message'] . "\n";
    exit;
}

echo "Welcome to your profile !\n";
echo $isAuth['message'] . "\n";
echo !empty($isAuth['new_jwt']) ? "Your new JWT token: " . $isAuth['new_jwt'] . "\n" : "";
echo !empty($isAuth['new_refresh_token']) ? "Your new Refresh token: " . $isAuth['new_refresh_token'] . "\n" : "";
