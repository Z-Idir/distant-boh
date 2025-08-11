<?php
namespace Src;

use Exception;
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class SocketServer implements MessageComponentInterface{
    protected $clients;//bussiness devs client sockets
    protected $boh;//back of the house client socket
    protected $ordersQueue;
    public function __construct()
    {
        $this->clients = new \SplObjectStorage();
        $this->ordersQueue = [];
    }

    
    public function onOpen(ConnectionInterface $conn)
    {
        //extract the http requet from the connection object
        $request = $conn->httpRequest;
        $query = [];
        parse_str($request->getUri()->getQuery(), $query);
        $this->allowBOHConnection($conn,$query);
        //this is for handling clients sending data over sockets
        // $this->clients->attach($conn);
    }
    /**
    * handle socket connection opening, only allows clients with boh authorization to connect, closes all other attempts
    *
    * @param  ConnectionInterface $conn socket connection from which the connection request originates from
    * @todo the condition to allow boh connections should have an aditional check for
    * the validity of the token included in the query under 'key' field
    * @return mixed 
    * @author   idir zeggane
    * ...
    */
    public function allowBOHConnection(ConnectionInterface $conn,$query){
        if(isset($query['type']) && $query['type']==='boh' ){
            $this->boh = $conn;
        }
        else {
            return $conn->close();
        }
    }
    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);
        if($conn === $this->boh){
            $this->boh = null;
            echo "BOH disconnected.\n";
        } else {
            echo "User disconnected: {$conn->resourceId}\n";
        }
    }
    
    public function onError(ConnectionInterface $conn, Exception $e)
    {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }
    
    public function onMessage(ConnectionInterface $from, $msg)
    {
        $this->blockMessages($from);
        //this is the old way of handling boh connection, fallback
        // if($this->blockBOHBroadcast($from)) return $from->send('hey you are the BOH so u cant send msgs sowwy');
        // $this->handleBOHConnection($from,$msg);
    }
    /**
    * blocks messages sent over the websocket as they are supposed to be hendled by http server
    *
    * @param  ConnectionInterface $conn socket connection from which the message request originates from
    * @return mixed 
    * @author   idir zeggane
    * ...
    */
    public function blockMessages($from){
        $from->send('you are not allowed to send messages over this socket');
        return $from->close();
    }

    public function saveOrdersToQueu($order){
        $this->ordersQueue[] = $order;
        // $this->ordersQueue->attach($order);
        print_r($this->ordersQueue);
    }
    /**
    * this function detects wether incoming messages originate from a registered boh, it is used to block these messages
    *
    * @param    mixed $from socket connection from which the message originates from
    * @return bool true if the message comes from an already created boh socket else false
    * @author     idir zeggane
    * ...
    */
    public function blockBOHBroadcast($from): bool {
        return $from===$this->boh;
    }



    public function isBOHConnected() {
        return $this->boh !== null;
    }

    public function sendToBOH($order) {
        if ($this->boh) {
            $this->boh->send(json_encode($order));
        }
    }

    public function sendOrder($body){
        try{
            if($this->isBOHConnected()) {
                $this->sendToBOH($body['order']);
            } else {
                $this->saveOrderToQueue($body['order']);
            }
            return true;
        }catch(Exception $e){
            return false;
        }
    }

    public function saveOrderToQueue($order) {
        $this->ordersQueue[] = $order;
        // Optionally, persist in a database
    }


}