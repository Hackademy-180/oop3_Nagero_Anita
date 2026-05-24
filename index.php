<?php

//ESERCIZIO: crea una struttura a classi sfruttando l’ereditarieta' e seguendo queste semplici regole:

// le classi non devono avere attributi;
// ogni classe avra' un metodo specifico protected per stampare la sua specializzazione;
// non puoi realizzare metodi definiti public per stampare il risultato;
// l’unico metodo public ammesso e' il costrutture.
//Inizio- crea classe

class Vertebrate {
    //Costruttore che inizializza; parent::__construct() serve quando vuoi riusare l’inizializzazione
public function __construct()
{
    $this->printVertebrate();
}
protected function printVertebrate(){
    echo "Sono un animale Vertebrato \n" ;
}
}

// $animale = new Vertebrate();

class WarmBlooded extends Vertebrate{
    public function __construct(){



    parent:: __construct();


    $this->printWarmBlooded();
    }


//protected significa che il metodo non può essere chiamato dall’esterno



    protected function printWarmBlooded(){

    echo "Sono un animale di Sangue Caldo \n";
    }
}


// $caldo = new WarmBlooded();



class ColdBlooded extends Vertebrate{
    public function __construct(){


    parent::__construct();

    $this->printColdBlooded();
    }

    protected function printColdBlooded(){

    echo "Sono un animale di sangue freddo \n";

    }
}



//per i mammiferi

class Mammal extends WarmBlooded{


public function __construct(){
parent::__construct();
    this->printMammal();

}

protected function printMammal(){

    echo  " Sono un animale Mammifero \n";

}
}


//per i volanti

class Bird extends WarmBlooded{

public function __construct(){

parent::__construct();
$this->printBirtd();
}

//stamap di brid

protected function printBird(){

echo "Sono nei volatili e son uccello \n";
}

}




class Fish extends ColdBlooded{
    
    public function __construct(){  

    parent::__construct();
    $this->printFish();  
    }
    protected function printFish(){
        
        echo "Splash! \n";
        }
}



class Reptile extends ColdBlooded{
    public function __construct(){

    parent::__Construct();

    $this->printReptile();
    }


    protected function printReptile(){

    echo "Sono un Rettile e faccio parte dei rettili; \n";
    }
}


class Amhibian extends ColdBlooded{
    public function __Construct(){


    parent::__construct();

    $this->printAmphibian();
    }



//ultimo per stampa come da traccia richiesta

protected function printAmphibian(){

echo "Sono un anfibio \n";
}}



//come da traccia richiesta:
$magikarp = new Fish();




//OUT PUT RICHIESTO :
//$magikarp = new Fish();
//Nel terminale visaulizzerete:
// Sono un animale Vertebrato
// Sono un animale a Sangue Freddo
// Splash!