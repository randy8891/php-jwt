<?php
require 'vendor/autoload.php';
require 'database.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;

class Authenticate
{
    private static $secret_key = "fsldkfjashdlfuweroefsldkfjashdlfuweroefsldkfjashdlfuweroefsldkfjashdlfuweroe";

    public function __construct()
    {
        //TBD
    }

    public function login($username, $password)
    {
        // Code to authenticate user and generate JWT token
        if ($username === USERNAME && $password === PASSWORD) {
            $payload = [
                'username' => $username,
                'iat' => time(),
                'exp' => time() + 900 // token expires in 15 mint
            ];

            $jwt = JWT::encode($payload, Authenticate::$secret_key, 'HS256');

            $refresh_token = bin2hex(random_bytes(32)); // generate a random refresh token

            return [
                'jwt' => $jwt,
                'refresh_token' => $refresh_token
            ];
        } else {
            throw new Exception("Invalid username or password.");
        }
    }

    public function isAuthenticated($jwt, $refresh_token)
    {
        // Code to check if the user is authenticated, such as checking session or token validity
        try {
            JWT::decode($jwt, new Key(Authenticate::$secret_key, 'HS256'));
            return [
                'authenticated' => true,
                'message' => "You are authenticated."
            ];
        } catch (ExpiredException $e) {
            // Token has expired, try to refresh it using the refresh token

            try {
                $fresh_tokens = $this->refresh($jwt, $refresh_token);
                $new_jwt = $fresh_tokens['jwt'];
                $new_refresh_token = $fresh_tokens['refresh_token'];

                return [
                    'authenticated' => true,
                    'new_jwt' => $new_jwt,
                    'new_refresh_token' => $new_refresh_token,
                    'message' => "Your session has been refreshed."
                ];
            } catch (Exception $refresshException) {
                error_log($refresshException->getMessage());
                return [
                    'authenticated' => false,
                    'message' => "Your session has expired. Please log in again."
                ];
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
            return [
                'authenticated' => false,
                'message' => "Invalid token. Please log in again."
            ];
        }
    }

    protected function refresh($jwt, $refresh_token)
    {

        // Code to refresh JWT token using the refresh token
        // This is a placeholder implementation, you should implement actual refresh token logic
        $stored_refresh_token = Database::getStoredRefreshToken();

        if ($refresh_token === $stored_refresh_token) {

            $payload = [
                'username' => Database::getUsername(),
                'iat' => time(),
                'exp' => time() + 900 // token expires in 15 minutes
            ];
            $jwt = JWT::encode($payload, Authenticate::$secret_key, 'HS256');
            $refresh_token = bin2hex(random_bytes(32)); // generate a new random refresh token
            return [
                'jwt' => $jwt,
                'refresh_token' => $refresh_token
            ];
        } else {
            throw new Exception("Invalid refresh token.");
        }
    }

    public function getSecretKey()
    {
        return Authenticate::$secret_key;
    }
}
