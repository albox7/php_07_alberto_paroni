<?php

// GESTIONE PASSWORD
// --------------------------------------------------------------------
// 1. La password deve essere non deve essere inferiore a 8 caratteri √
// 2. La password deve contenere almeno un numero √
// 3. La password deve contenere almeno una lettera maiuscola √
// 4. La password deve contenere almeno un carattere speciale √
// 5. Dopo 3 tentativi impedire l'inserimento della password  



// Controllo sulla lunghezza
function checkLenght($psw) {
	if ( strlen($psw) >= 8 ) {
		return true;
	}
	return false;
}


// Controllo sul numero
function checkNumber($psw) {
	for ($i = 0; $i < strlen($psw); $i++) {
		if (is_numeric($psw[$i])) {
			return true;
		} 
	}
	return false;
}


// Controllo sulla maiuscola
function checkUpper($psw) {
	for ($i = 0; $i < strlen($psw); $i++) {
		if (ctype_upper($psw[$i])) {
			return true;
		}
	}
	return false;
}


// Controllo caratteri speciali 
function checkSpecialChars($psw) {
	$specialChars = ['_', '-', '.', '@' , '!' , '?' , '*' , '?' , '#'];

	for ($i = 0; $i < strlen($psw); $i++) {
		if (in_array($psw[$i] , $specialChars)) {
			return true;
		}
	}
	return false;
}


// Controllo globale
function Result($str) {
	if ( checkLenght($str) && checkNumber($str) && checkUpper($str) && checkSpecialChars($str) ) {
		echo "La password è valida \n";
		return true;
	} else {
		if (!checkLenght($str)) {
			echo "-> Inserisci almeno 8 caratteri. \n";
		}
		if (!checkNumber($str)) {
			echo "-> Inserisci almeno un numero. \n";
		}
		if (!checkUpper($str)) {
			echo "-> Inserisci almeno un carattere maiuscolo. \n";
		}
		if (!checkSpecialChars($str)) {
			echo "-> Inserisci almeno un carattere speciale. \n";
		}
		echo "La password NON è valida \n";
		return false;
	}
}

