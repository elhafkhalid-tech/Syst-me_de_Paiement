<?php
function lire($msg)
{
    echo $msg;
    $choix = trim(fgets(STDIN));
    return $choix;
}

function AjouterClient($client)
{
    $nom = lire("entrer votre nom : ");
    $email = lire("entrer votre email : ");
    $client->insertClient($nom, $email);
    echo "client ajouté avec succès\n";
}

function afficherClients($client)
{
    $clients = $client->getClients();
    echo "\n************************\n";
    echo "List des clients : \n";
    echo "************************\n";

    foreach ($clients as $c) {
        echo 'ID : ' . $c['id'];
        echo ' |nom : ' . $c['nom'];
        echo ' |email : ' . $c['email'];
        echo PHP_EOL;
    }
}

function CreerCommande($client, $commande)
{
    afficherClients($client);
    $idClient = lire("\nentrer id de client : ");
    $montant_total = lire("entrer le mantant_total? : ");
    $statut = "en-attente";
    if($idClient){
        $commande->insertCommande($idClient,$montant_total,$statut);
        echo "commande ajouté avec succès\n";
    }
}

function PayerCommande(){
    
}