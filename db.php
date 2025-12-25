<?php 
class Database{
    
    private $conn;
    public function __construct(){
       $this->conn = new PDO('mysql:host=localhost;dbname=syst_Paiement;',"root","");
    }
    
    public function getConn(){
         return $this->conn;
    }
}
?>
