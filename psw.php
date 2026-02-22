<?php

require('index.php');


function checkPassword() {

    $maxTentativi = 3;
    $count = 0;

    do {
        if ($count < $maxTentativi) {
            echo "Tentativo --> " . ($count + 1) . "\n";
            $password = readline("Inserisci la tua password: ");
            $count++;
        }

        if ($count == $maxTentativi) {
            break;
        }

    } while (!Result($password));
    
    if ($count === $maxTentativi && !Result($password)) {
        echo "Hai superato il numero massimo di tentativi. \n";
    }
}


checkPassword();















/*
$count = 0;

do {
    if ($count < 3) {
        $password = readline("Inserisci la tua password: ");
        echo "Tentativo --> " . ($count + 1) . "\n";
        $count++;
    }
    
    // Interrompe il ciclo se raggiunti 3 tentativi
    if ($count === 3) {
        break;
    }
    
} while (!Result($password));
*/