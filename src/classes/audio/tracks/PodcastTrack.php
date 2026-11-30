<?php
declare(strict_types=1);

namespace iutnc\deefy\audio\tracks;

// require_once 'AudioTrack.php';

class PodcastTrack extends AudioTrack{
    protected String $date = "01/01/1970";

    public function __construct(String $titre, 
                                String $path){
        parent::__construct($titre,$path);
    }

    public function __toString():String{
        return parent::__toString();
    }

    public function __get(String $at):mixed{
        return parent::__get($at);
    }

    public function __set(String $at, mixed $value):void{
        parent::__set($at, $value);
    }
}

// podcasts: titre auteur date genre duree chemin -> titre chemin