<?php

// Increment1: Gestion des produits
// feat1: Enregistrer un produit
/*
RG1: libelle obligatoire et unique
RG2: la reference est generee suivant le format REF001, REF010, REF100
RG3: Le prix et quantite sont positifs
*/
function saveProduct(): void {
    global $products;
    do {
        $errors = [];
        $libelle = saisie("Entrez le libellé: ");
        required($libelle, $errors, ErrorMessage::LIBELLE_REQUIRED->value);
        unique($products, $libelle, $errors, ErrorMessage::LIBELLE_UNIQUE->value);
        showError($errors);
    } while (count($errors) != 0);

    $newProduct = [
        "ref" => genererReference($products),
        "libele" => $libelle,
    ];
    $products[] = $newProduct;
}

// feat2: Archiver un produit
function archiverProduit(): void {
    global $productsArchived, $products;

    $value = saisie("Veuillez renseigner le libellé \n");
    $indexArchived = getProductByLibele($products, $value);
    if ($indexArchived !== -1) {
        $productArchived = supprimerProduit($indexArchived, $products);
        $productsArchived[] = $productArchived;
    } else {
        echo "Produit non trouvé";
    }
}