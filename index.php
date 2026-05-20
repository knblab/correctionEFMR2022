<?php

// Ex 1 :

// 5! = 5x4x3x2x1 =

function fact($n = 3) {
    $f = 1;
    for($i = $n; $i > 1; $i--) {
        $f = $f * $i;
    }
    return $f;
}

// Ex2 :

function example() {
    $name = "Yassine";

    return "Bonjour $name"; // end function

    echo "Hello ...";
}

function capital(string $pays) {
    switch($pays) {
        case 'France': return 'Paris';
        case 'Maroc': return 'Paris';
        default : return 'Inconnu';
    }
}

function capital2(string $pays) {
    $capital = '';
    switch($pays) {
        case 'France': $capital = 'Paris'; break;
        case 'Maroc': $capital = 'Rabat'; break;
        default : $capital = 'Inconnu'; 
    }

    return $capital;
}


// Ex3 : 


?>