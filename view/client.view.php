<?php

// feat2: Lister les clients qui n'ont pas de commandes
function listerClientsSansCommande(array $clients, array $commandes): void {
    foreach ($clients as $index => $client) {
        $aUneCommande = false;
        foreach ($commandes as $commande) {
            if ($commande['client'] === $index) {
                $aUneCommande = true;
                break;
            }
        }
        if (!$aUneCommande) {
            echo "Nom: {$client['nomPrenom']}\n";
        }
    }
}