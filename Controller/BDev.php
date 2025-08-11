<?php
namespace Controller;
require_once __DIR__.'/../vendor/autoload.php';

use Model\BDev as Model;
use Utils\HttpResponse;
use Controller\BaseController;

class BDev extends BaseController {

    public function __construct(){
        parent::__construct(new Model());
    }
    public function registerUser($body){
        try{
        $firstName = $body['firstName'] ?? null;
        $lastName = $body['lastName'] ?? null;
        // $password = $body['password'];
        $email = $body['email'] ?? null;
        $password = $body['password']??null;
        $passwordConfirm = $body['passwordConfirm']??null;
        if($password !== $passwordConfirm){
            return HttpResponse::badRequest('Les mots de passe ne correspondent pas');
        }
        // echo $username;
        $passwordHash = password_hash($password ?? null,PASSWORD_DEFAULT) ?? null;
        if( !$firstName || !$email || !$passwordHash){
            return HttpResponse::badRequest('Il manque des champs dans le corps de la requête',$body);
        }
        if($this->model->registerUser($firstName,$lastName,$passwordHash,$email)){
            return HttpResponse::success('Utilisateur bdev créé avec succès');
        }
        return HttpResponse::error(new \Exception('Erreur lors de la création de l\'utilisateur'));
        
        }catch(\Exception $e){
            return HttpResponse::error($e);
        }
    }
    public function loginUser($body){
        try{
            $email = $body['email'] ?? null;
            $password = $body['password']??null;
            if(!$email || !$password){
                return HttpResponse::badRequest('Il manque des champs dans le corps de la requête',$body);
            }
            return $this->model->getUserByEmail($email)
            ->then(function ($user) use ($password) {
                if (!$user) {
                    return HttpResponse::badRequest('Utilisateur non trouvé');
                }

                // Validate password (assuming you hash passwords)
                if (!password_verify($password, $user['passwordHash'])) {
                    return HttpResponse::unauthorized('Mot de passe incorrect');
                }
                return HttpResponse::success($user);
            })
            ->otherwise(function (\Exception $e) {
                return HttpResponse::error($e);
            });
        }catch(\Exception $e){
            return HttpResponse::error($e);
        }
    }
}