<?php

// Quattro variabili, una per tipo
$intero = 10;
$decimale = 3.14;
$stringa = "Ciao";
$booleano = true;

// Mostro a schermo il tipo di ciascuna variabile
var_dump($intero);
var_dump($decimale);
var_dump($stringa);
var_dump($booleano);

// Costante
define("nome", "Donato");
echo nome;

// Provo a modificare la costante: PHP segnala un errore,
// perché una costante non può cambiare valore
define("nome", "Marco");
echo nome;
