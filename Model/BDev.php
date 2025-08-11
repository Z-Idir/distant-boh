<?php
namespace Model;

require_once __DIR__.'/../vendor/autoload.php';

use Model\BaseModel;

class BDev extends BaseModel{
    
    public function __construct(){
        parent::__construct();
    }
    public function registerUser($firstname,$lastname,$passwordHash,$email){
        try{
        $query = 'INSERT INTO `bdev` (`firstname`,`lastname`,`passwordHash`,`email`) VALUES (?,?,?,?)';
        return $this->db->query(($query),[$firstname,$lastname,$passwordHash,$email])
            ->then(
                function(){
                    return true;
                },
                function(\Exception $e){
                    echo "Error during insert: ".$e->getMessage()."\n";
                    return false;
                }
            );
        }catch(\Exception $e){
             echo $e;
        }
            
    }
    public function getUserByEmail($email){
        $query = 'SELECT * FROM `bdev` WHERE `email`=?';
        return $this->db->query($query,[$email])->then(function ($result){
            // print_r($result->resultRows[0] );
            return $result->resultRows[0] ?? null;
        },function(\Exception $e){
            if(APP_ENV==='development'){
                echo "Error during select: ".$e->getMessage()."\n";
            }
            return false;
        });
    }
}