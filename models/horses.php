<?php
require_once 'Database.php';

class Horse{
    private $pdo;

    public function __construct(){
        $this->pdo =  (new Database())->connect();
    }

    public function getAll(){
        $stmt = $this->pdo->query("SELECT * FROM horses");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){
        $stmt = $this->pdo->prepare("SELECT * FROM horses WHERE id = :id");
        $stmt->bindValue(':id',$id,PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getRandom($count){
        $stmt = $this->pdo->prepare("SELECT * FROM horses ORDER BY RAND() LIMIT :count");
        $stmt->bindValue(':count',$count,PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}