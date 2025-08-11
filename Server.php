<?php
namespace App;
require_once __DIR__.'/vendor/autoload.php';

use AltoRouter as Router;
use App\Config;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use React\EventLoop\Loop;
use React\Socket\SocketServer as ReactSocketServer;
use Exception;
use Src\SocketServer;
use Utils\HttpResponse;


use Controller\BOH;
use Controller\BDev;

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    if(Config::loadEnv()!=true) {
        exit('Failed to load ENV variables');
    }

    $loop = Loop::get();
    $socketServer = new SocketServer();
    $webSocket = new WsServer($socketServer);
    $server = new IoServer(
        new HttpServer($webSocket),
        new ReactSocketServer('0.0.0.0:8080', [], $loop),
        $loop
    );

    $httpServer = new \React\Http\HttpServer($loop, function ($request) use ($socketServer) {
        try {
            $bohController = new BOH();
            $bdevController = new BDev();
            $router = new Router();
            $uri = $request->getUri()->getPath();
            $method = $request->getMethod();
            $body = json_decode((string)$request->getBody(), true);
            echo "Received ".$method." request to:   " . $uri . "\n";
            // echo 'body start';
            // print_r($body);
            // echo 'body end';
            

            $router->map('POST','/boh',function()use($body,$bohController){
                return $bohController->create($body);
            });
            $router->map('POST','/users/register',function()use($body,$bdevController){
                // return HttpResponse::success('routtetetette');
                return $bdevController->registerUser($body);
            });
            $router->map('POST','/users/login',function()use($body,$bdevController){
                return $bdevController->loginUser($body);
            });
            $router->map('POST','/order',function()use($body,$socketServer){
                
                // Debug logging
                echo "Received body: " . json_encode($body) . "\n";
                
                if(!isset($body['order'])) {
                    return HttpResponse::badRequest('Order is required');
                }
                if($socketServer->sendOrder($body)){
                    return HttpResponse::success('Order sent to BOH');
                }
            });
            $match = $router->match($uri,$method);
            if($match){
                $target = $match['target'];
                $params = $match['params'];
                if(is_callable($target)){
                    return $target($params,$body);
                }else if(is_string($target)){
                    //put later the handling for resolvable function calls like 'boh::create()'
                }
            }
            
            // Debug logging
            
            // if($uri === '/order' && $method === 'POST') {
            //     $body = json_decode((string)$request->getBody(), true);
                
            //     // Debug logging
            //     echo "Received body: " . json_encode($body) . "\n";
                
            //     if(!isset($body['order'])) {
            //         return HttpResponse::badRequest('Order is required');
            //     }
            //     if($socketServer->sendOrder($body)){
            //         return HttpResponse::success('Order sent to BOH');
            //     }
            // }
            return HttpResponse::notFound('Invalid request');
        } catch (Exception $e) {
            // Log the error to server console
            echo "Error processing request: " . $e->getMessage() . "\n";
            echo "Stack trace: " . $e->getTraceAsString() . "\n";
            
            // Return error response to client
            return HttpResponse::error($e);
        }
    });

    $http = new ReactSocketServer('0.0.0.0:8081', [], $loop);
    $httpServer->listen($http);

    echo "WebSocket server running on ws://127.0.0.1:8080\n";
    echo "HTTP server running on http://127.0.0.1:8081\n";

    $loop->run();
    
} catch(Exception $e) {
    // Log the error to server console
    echo "Fatal error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    
    HttpResponse::error($e);
}