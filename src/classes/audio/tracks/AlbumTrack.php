<?php
declare(strict_types=1);

namespace iutnc\deefy\audio\tracks;

// require_once 'AudioTrack.php';

class AlbumTrack extends AudioTrack{
    protected int $annee = 1970;

    public function __construct(String $titre, 
                                String $path, 
                                protected String $album, 
                                protected int $num){
        parent::__construct($titre,$path);
    }

    public function __toString():String{
        return parent::__toString();
    }

    public function __get(String $at):mixed{
        return parent::__get($at);
    }

    public function __set(String $at, mixed $value):void{
        if ($at !== "album" && $at !== "num") parent::__set($at, $value);
    }
}

// track:    titre artiste album annee numero (dans l'album) genre duree chemin -> titre chemin album numero