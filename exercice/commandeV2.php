<?php

$commandes = [
    0 =>[
        "date" =>"12-01-2026",
        "montant"=>0,
        "produits"=>[
            0=>["nom"=>"lait","prix"=> 125,"qte"=> 50,"montant"=> 0],
            1=>["nom"=>"sucre","prix"=> 600,"qte"=> 150,"montant"=> 0],
            2=>["nom"=>"cafe","prix"=> 50,"qte"=> 1000,"montant"=> 0]
        ],
        "nbr"=>0
    ]

];

$commandes[0]["produits"][]=["nom"=>"huile de cheveux","prix"=> 3000,"qte"=> 50,"montant"=> 0];

for ($indexCmde=0; $indexCmde < count($commandes); $indexCmde++) { 
    $montantStockCommande=0;
    // $commandes[$indexCmde]; : La commande a la position index
    // $commandes[$indexCmde][2]; Les produits de la commande a la position index;
    for ($indexProduit=0; $indexProduit < count($commandes[$indexCmde]["produits"]); $indexProduit++) { 
        // $commandes[$indexCmde][2][$indexProduit]; les produits de la position index produit des produits de la commande a la position index
        $montantStockProduit = $commandes[$indexCmde]["produits"][$indexProduit]["prix"] * $commandes[$indexCmde]["produits"][$indexProduit]["qte"];
        $commandes[$indexCmde]["produits"][$indexProduit]["montant"] = $montantStockProduit;

        $montantStockCommande = $montantStockCommande + $montantStockProduit;
    }
    $commandes[$indexCmde]["montant"] = $montantStockCommande;

}