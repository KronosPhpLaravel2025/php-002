<?php

//$nome = "Francesco";
//echo $nome;


// $a = 5;
// $b = 5;

// if ($a > $b) {
//     echo "$a Maggiore di $b";
// } elseif ($a < $b) {
//     echo "$a minore di $b";
// } else {
//     echo "$a uguale di $b";
// }

//ciclo for
// for ($start; $condizione; $iterazione) {
// }

//stampare i numeri da 1 a 100 con una echo del tipo§
// Numero 1, Numero 2
// $array = [1, 2, 3, 4, 5];
// echo "Numero: " . $array[0] . "\n";
// echo "Numero: " . $array[1] . "\n";
// echo "Numero: " . $array[2] . "\n";
// echo "Numero: " . $array[3] . "\n";
// echo "Numero: " . $array[4] . "\n";


// for ($i = 1; $i <= 100; $i++) {
//     if ($i == 22) {
//         echo "Oggi è $i Ottobre";
//     } else {
//         echo "Numero: " . $i . "\n";
//     }
// }


$students = [
    [
        'name' => 'Marco',
        'age' => 51,
    ],
    [
        'name' => 'Maria',
        'age' => 16,
    ],
    [
        'name' => 'Jack',
        'age' => 24,
    ],
    [
        'name' => 'Carlo',
        'age' => 102,
    ],
];


//Chiedo alla persone eta
//Ascolto eta ($eta)
//Confronto $eta con 18 (costante)
//Se eta maggiore o uguale di 18 allora stampa Maggiorenne
//Se eta minore di 18 allora stampa Minorenne

//print_r($students[0]['name']);
const MAX = 18;

for ($i = 0; $i <= 2; $i++) {

    echo $students[$i]['name'] . " ha " . $students[$i]['age'] . "\n";
    if ($students[$i]['age'] >= MAX) {
        echo "Maggiorenne\n";
    } else {
        echo "Minorenne\n";
    }
    echo "-----\n";
}
// echo "Marco ha 51 anni";
// echo "Maria ha 16 anni";
// echo "Jack ha 24 anni";


foreach ($students as $student) {

    echo $student['name'] . " ha " . $student['age'] . "\n";
    if ($student['age'] >= MAX) {
        echo "Maggiorenne\n";
    } else {
        echo "Minorenne\n";
    }
    echo "-----\n";
}
