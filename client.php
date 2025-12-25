<?php 
class Client {
    private $conn;
    public function __construct($conn){
        $this->conn = $conn;
    }
    
    public function insertClient($nom,$email){
       $sql = 'INSERT INTO clients (nom,email) VALUES (:nom,:email)';
       $stmt = $this->conn->prepare($sql);
       $stmt->bindParam(':nom',$nom);
       $stmt->bindParam(':email',$email);
       $stmt->execute();
    }
    
    public function getClients(){
        $sql = 'SELECT * FROM clients';
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    
}
?>

