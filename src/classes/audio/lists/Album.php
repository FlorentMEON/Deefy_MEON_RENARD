<?php
declare(strict_types=1);

namespace iutnc\deefy\audio\lists;
use \iutnc\deefy\exception as ecpt;

// require_once 'AudioList.php';

class Album extends AudioList{
    function __construct(String $nom, array $tabPiste, protected String $artiste, protected String $dateSortie){
        parent::__construct($nom,$tabPiste);
    }

    public function __get(String $at):mixed{
        return parent::__get($at);
    }

    public function __set(String $at, mixed $val):void{
        if (property_exists($this,$at)){
            if ($at === "artiste" || $at === "dateSortie"){
                $this->$at = $val;
            } else {
                throw new ecpt\InvalidPropertyNameException("invalid property: $at n'est pas obtenable via getter");
            }

        } else {
             throw new ecpt\InvalidPropertyNameException("invalid property: $at");
        }
    }
}