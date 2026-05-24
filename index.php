<?php


//Inizio- crea classe

class Vertebrate {
    //Costruttore
public function __construct()
{
    $this->printVertebrate();
}
protected function printVertebrate(){
    echo "Sono un animale Vertebrato" ;
}
}

$animale = new Vertebrate();