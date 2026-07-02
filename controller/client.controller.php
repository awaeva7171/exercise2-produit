<?php

// Increment2: Gestion des clients
// feat1: Enregistrer un client
/*
RG1: telephone est obligatoire et unique
RG2: nom prenom est obligatoire
*/
function saveClient(): void {
    global $clients;
    do {
        $errors = [];
        $nom = saisie("Entrer votre nom:");
        required($nom, $errors, ErrorMessage::NOM_REQUIRED->value, "nom");
        $telephone = saisie("Entrer le telephone: ");
        required($telephone, $errors, ErrorMessage::TEL_REQUIRED->value, "tel");
        unique($clients, $telephone, $errors, ErrorMessage::TEL_UNIQUE->value, "tel");
        $adress = saisie("Entrer votre address");
        showError($errors);
    } while (count($errors) != 0);

    $newClient = [
        'nomPrenom' => $nom, 'tel' => $telephone, 'address' => $adress
    ];

    $clients[] = $newClient;
}