## Esercizio1
Data una costante chiamata BUDGET di 1000 euro, scrivere un algoritmo che prenda una cifra espressa in euro.

Gestire:

- Che la cifra non sia superiore a 1000 euro;
- In caso sia inferiore o uguale, dovrete dividere la cifra inserita in 3 RATE di pagamento e stampare in console un messaggio: “Paga in 3 comode rate da: $valore_calcolato Euro";

TIPS: Dopo la divisione vi uscirà un numero float con tutta la parte decimale, per gestirla e limitare a 2 le cifre dopo la virgola, potete utilizzare la built-in function [**round()**](https://www.php.net/manual/en/function.round.php) in questo modo: **round($valore_calcolato, 2);**


## Esercizio 2
Scrivere un algoritmo che prenda un anno di nascita (numero intero composto da 4 cifre, solo anno senza specificare giorno o mese) e calcolare l’età effettiva con una sottrazione (ad es. : 2022 - 1992 = 30 ) .

Gestire:

- Caso in cui l’età calcolata sia un numero negativo, visualizzare un messaggio di errore “Il numero da te inserito non può essere elaborato";
- Se l’età ha un valore **compreso** tra 0 e 3, voglio visualizzare il messaggio: “Troppo piccolo per scrivere a macchina. ";
- Se l’età ha un valore **di 4 o superiore** , voglio visualizzare il messaggio: “Il nostro sistema ha calcolato che hai: Hai $variabile_eta_calcolata anni";

- ## Esercizio 3
- Presi tutti i numeri da 1 a 10, scrivere un programma che calcoli la somma di tutti i numeri pari tralasciando quelli dispari;

TIPS: Per verificare se un numero è pari o dispari, dovete controllare se il resto della divisione per 2 sia 0 (FALSE) o 1 (TRUE).

```php
2 Diviso 2 = 1 (con resto 0)  // Numero Pari

3 Diviso 2 = 1 (con resto 1)  // Numero Disapri

13 Diviso 2 = 6 (con resto 1) // Numero Disapri
```

In php potete utilizzare l’operatore **modulo** **%** per ottenere il resto della divisione, in questo modo**:**

```php
(2 % 2) == 0  // True perche da resto 0 = Numero Pari

(3 % 2) == 0  // False perche da resto 1 = Numero Disapri

(13 % 2) == 0  // False perche da resto 1 = Numero Disapri
```

## Esercizio 4

Utilizzando la logica appena appresa con l’operatore Modulo, scrivere un programma che stampi in console tutti i numeri da 1 a 30.

- Se il numero e’ multiplo di 3 deve stampare “PHP”;
- Se multiplo di 5 deve stampare “JAVASCRIPT”;
- Se multiplo di 3 e 5 (15) deve stampare “Kronos”;

```php
//Risultato

1,2,PHP,4,Javascript,PHP,7,8,PHP,Javascript,11,PHP,13,14,Kronos,16,17,PHP,19,Javascript,PHP,22,23,PHP,Javascript,26,PHP,28,29,Kronos
```

## Esercizio 5

## **ESERCIZIO 6**

Dato il seguente Array:

```php
$arrays = [
  [
    'name' => 'Marco',
    'gender' => 'M',
  ],
  [
    'name' => 'Vanessa',
    'gender' => 'F',
  ],
  [
    'name' => 'Jack',
    'gender' => 'M',
  ],
  [
    'name' => 'Mari*',
    'gender' => '',
  ],
];
```

realizzare un ciclo **foreach** che:

- Se il genere e’ M stampare “Buongiorno Sig. $nome”
- Se e’ F stampare “Buongiorno Sig.ra $nome” .
- Se non è definito Stampare “$nome ha preferito non specificare."
