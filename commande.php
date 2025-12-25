<?php 
class Commande{
  private $conn;
  public function __construct($conn){
      $this->conn = $conn;
  }
  
  public function insertCommande($clientID,$montant_total,$statut){
      $sql = 'INSERT INTO commande ( clientID,montant_total,statut)  values (:clientID,:montant_total,:statut)';
      $stmt = $this->conn->prepare($sql);
      $stmt->bindParam(':montant_total',$montant_total);
      $stmt->bindParam(':statut',$statut);
      $stmt->bindParam(':clientID',$clientID);
      $stmt->execute();
  }
}
?>