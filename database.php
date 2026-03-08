<?php

class Database
{

    //this is to simulate the database storage function of the refresh token.
    //In production, you would store the refresh token in a 
    //database and associate it with the user, and check it 
    //when refreshing the JWT token.

    private static $stored_refresh_token = "13d251e6dace826a6eb7bb0b6ea12652de438e8c52beaed650122d9822920532";
    private static $username = "admin";

    public static function getStoredRefreshToken()
    {
        return self::$stored_refresh_token;
    }
    public static function getUsername()
    {
        return self::$username;
    }
}
