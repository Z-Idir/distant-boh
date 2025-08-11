<?php
namespace App;
require_once __DIR__.'/vendor/autoload.php';
use Dotenv\Dotenv;
use Exception;

/**
    * This class is responsible for initial app settings
    * @author     idir zeggane
    * ...
    */
class Config {
    /**
    * This function loads the env variables and assigns them to constant variables matching theire definitions in the .env file
    * EX: APP_ENV in the .env file is accessible in runtime as APP_ENV
    * @return bool true if the all env variables are loaded
    * @throws Exception this function fails and throws an exception signaling the calling layer, variable loading is not reinitialised meaning that it has side effects even after failing
    * @author     idir zeggane
    * @todo add constant declaration unsetting aka : when the function fails it should remove all declared constants thus eliminating side effects
    * ...
    */
    public static function loadEnv(){
        
        try{
        $dotenv = Dotenv::createImmutable(__DIR__);
        
        $dotenv->load();
        
        $envVars = [];
        
        foreach($_ENV as $key=>$value){
            define($key,$value);
            $envVars[$key] = $value;
        }
        return true;
        }catch(Exception $e){
            throw $e;
        }
    }
}
