<?php
namespace App;
require_once __DIR__.'/vendor/autoload.php';

use AltoRouter;
use Controller\BOH;
use Utils\HttpResponse;
class Router extends AltoRouter{
    // protected $router;
    protected $bohController;
    
    function __construct(){
        // $this->router = new AltoRouter();
        $this->bohController = new BOH();

    }
    public function bootBOHRouter(){
        try{
            $this->map('POST','/boh',function($body){
                // return HttpResponse::success('routed successfully');
                return $this->bohController->create($body);
            });
            return $this;
        }catch(\Exception $e){
            throw $e;
        }
    }
}