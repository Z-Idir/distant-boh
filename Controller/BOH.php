<?php
namespace Controller;
require_once __DIR__.'/../vendor/autoload.php';

use Model\BOH as Model;
use Utils\HttpResponse;
use Controller\BaseController;

class BOH extends BaseController {

    public function __construct(){
        parent::__construct(new Model());
    }
    public function create($body){
        // print_r($body);
        $username = $body['username'];
        // echo $username;
        $location = $body['location'];
        $passwordHash = password_hash($body['password'],PASSWORD_DEFAULT);
        if(!$location || !$username || !$passwordHash){
            return HttpResponse::badRequest('Il manque des champs dans le corps de la requête',$body);
        }
        if($this->model->create($username,$location,$passwordHash)){
            return HttpResponse::success('BOH créé avec succès');
        }
    }
}