
<?php 
include 'db.php';
include 'client.php';
include 'commande.php';
include 'myFunction.php';
$db = new Database();
$conn = $db->getConn();
$client = new Client($conn);
$commande = new Commande($conn);
// $client->insertClient("Khalid", "khalid@email.com");
// $commande->insertCommande("100");

do{ 
    echo "\nMAIN_MENU\n";
    echo "************************\n";
    echo "1.Créer un client\n";
    echo "2.Créer une commande\n";
    echo "3.Payer une commande\n";
    echo "4.Afficher les commandes\n";
    echo "5.Quitter\n";
    $choix = lire("entrer votre choix? : ");
   switch($choix) {
        case "1":
            AjouterClient($client);
            break;
        case "2":
            CreerCommande($client,$commande);
            break;
        case "3":
            PayerCommande();
            break;
       }
} while(true);
?>
