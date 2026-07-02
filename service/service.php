<?php

// Menu principal : orchestre les appels aux différentes fonctionnalités
function afficherMenu(): void {
    global $products, $productsArchived, $clients, $commandes;

    do {
        echo "\n===== MENU =====\n";
        echo "1. Ajouter un produit\n";
        echo "2. Archiver un produit\n";
        echo "3. Lister les produits archivés\n";
        echo "4. Ajouter un client\n";
        echo "5. Lister les clients sans commande\n";
        echo "0. Quitter\n";
        $choix = saisie("Votre choix: ");

        switch ($choix) {
            case '1':
                saveProduct();
                break;
            case '2':
                archiverProduit();
                break;
            case '3':
                listerProduits($productsArchived);
                break;
            case '4':
                saveClient();
                break;
            case '5':
                listerClientsSansCommande($clients, $commandes);
                break;
            case '0':
                echo "Au revoir !\n";
                break;
            default:
                echo "Choix invalide\n";
        }
    } while ($choix !== '0');
}