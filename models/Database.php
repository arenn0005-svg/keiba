<?php
class Database{
    private $host = 'localhost';
    private $dbname = 'keiba';
    private $username = 'root';
    private $password = 'root';
    
    public function connect(){
        try{
            $dsn = "mysql:host={$this->host}; dbname={$this->dbname}; charset=utf8mb4";
            $connection = new PDO($dsn,$this->username ,$this->password);
            $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $connection;

        }catch(PDOException $e){
            echo"エラー:".$e->getMessage();
            exit;
        }
    }
}