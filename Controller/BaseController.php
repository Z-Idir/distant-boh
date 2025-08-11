<?php
namespace Controller;
require_once __DIR__.'/../vendor/autoload.php';

use Utils\HttpResponse;
use Model\BaseModel as Model;

class BaseController {
    protected $model ;

    public function __construct($model){
        $this->model = $model;
    }
}