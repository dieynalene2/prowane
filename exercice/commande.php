<?php

// 1
$commandes = [
    0 =>[
        0 =>"12-01-2026",
        1=>0,
        2=>[
            0=>[0=>"lait",1=> 125,2=> 50,3=> 0],
            1=>[0=>"sucre",1=> 600,2=> 150,3=> 0],
            2=>[0=>"cafe",1=> 50,2=> 1000,3=> 0]
        ],
        3=>0
    ],

    1 =>[ 
        0 =>"12-03-2026",
        1=>0,
        2=>[
            0=>[0=>"lait de corp",1=> 1000,2=> 50,3=> 0],
            1=>[0=>"miel",1=> 2000,2=> 150,3=> 0]
        ],
        3=>0

    ],

    2 =>[
        0 =>"12-03-2026",
        1=>0,
        2=>[
            0=>[0=>"parfum",1=> 500,2=> 50,3=> 0],
        ],
        3=>0
    ]
];

// 2
$commandes[1][2][]=[0=>"huile de cheveux",1=> 3000,2=> 50,3=> 0];
// array_push($commandes[1][2],[0=>"huile de cheveux",1=> 3000,2=> 50,3=> 0]);

// 3
for ($indexCmde=0; $indexCmde < count($commandes); $indexCmde++) { 
    $montantStockCommande=0;
    // $commandes[$indexCmde]; : La commande a la position index
    // $commandes[$indexCmde][2]; Les produits de la commande a la position index;
    for ($indexProduit=0; $indexProduit < count($commandes[$indexCmde][2]); $indexProduit++) { 
        // $commandes[$indexCmde][2][$indexProduit]; les produits de la position index produit des produits de la commande a la position index
        $montantStockProduit = $commandes[$indexCmde][2][$indexProduit][1] * $commandes[$indexCmde][2][$indexProduit][2];
        $commandes[$indexCmde][2][$indexProduit][3] = $montantStockProduit;

        $montantStockCommande = $montantStockCommande + $montantStockProduit;
    }
    $commandes[$indexCmde][1] = $montantStockCommande;

}


// 4
    for ($indexCmde=0; $indexCmde < count($commandes); $indexCmde++) { 
        $commandes[$indexCmde][3] = count($commandes[$indexCmde][2]);
    }

    // var_dump($commandes[0]);

// 5
$produits = [];

for ($indexCmde=0; $indexCmde < count($commandes); $indexCmde++) { 
    
    for ($indexProduit=0; $indexProduit < count($commandes[$indexCmde][2]); $indexProduit++) { 
      $produits[] = $commandes[$indexCmde][2][$indexProduit];
    }

}

var_dump($produits);