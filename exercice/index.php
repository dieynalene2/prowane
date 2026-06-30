<?php
//1 - Definir un tableau de notes
$notes = [];
$notes1 = array();

//2 - Initialisation de 5 valeurs
$notes[0] = 10;
$notes[1] = 20;
$notes[2] = 15;
$notes[3] = 17;
$notes[4] = 20;

$notes1[] = 10;
$notes1[] = 20;
$notes1[] = 15;
$notes1[] = 17;
$notes1[] = 20;

// 3 - Ajouter deux valeurs avec une fonction php

array_push($notes,10,11);
// var_dump($notes);


// 4 - c'est un tableau numérique car les index sont des entiers
// 5 - 

$annuaire = [
            0=>[0=>'samb',1=>'ouze',2=>'771001010'],
            1=>['faye','assane','781001111'],
            2=>['sall','moussa','782202020']
            ];

//6 -

// echo($annuaire[1][0]."\n");

// 7 -

$annuaire[0][2] = '781053571';
var_dump($annuaire);

// 8 -

$annuaire1 = [
            0=>[0=>'samb',1=>'ouze',2=>['773003030','774004040']],
            1=>['faye','assane',['775005050']],
            2=>['sall','moussa',['776006060']]
            ];

// 9 -

$annuaire1[1][2][] = '777007070';

// 10 - 

array_shift($annuaire1[0][2]);
var_dump($annuaire1);

?>