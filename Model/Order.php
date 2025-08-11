<?php
namespace Model;

require_once __DIR__.'/../vendor/autoload.php';

use React\MySQL\Factory;

class Order {
    protected $db;
    public function __construct(){
        $factory = new Factory();
        $this->db = $factory->createLazyConnection(DB_URL ? DB_URL : $_ENV['DB_URL']);
    }
}