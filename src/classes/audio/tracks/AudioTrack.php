<?php
declare(strict_types=1);

namespace iutnc\deefy\audio\tracks;
use iutnc\deefy\exception as ecpt;

// require_once 'InvalidPropertyNameException.php';
// require_once 'InvalidPropertyValueException.php';

abstract class AudioTrack{
    protected String $createur = "Jhon Doe";
    protected int $genre = SELF::AUTRE;
    protected int $duree = 0;

    const BLUES = 0; // Blues 
    const CLASSIC_ROCK = 1; // Classic Rock
    const COUNTRY = 2; // Country
    const DANCE = 3; // Dance
    const AUTRE = 12; // Autre

    public function __construct(protected String $titre, 
                                protected String $path){}

    public function __toString():String{
        return json_encode(get_object_vars($this));
    }

    public function __get(String $at):mixed{
        if (property_exists($this,$at)){
            if (isset($this->$at)) return $this->$at;
            else return null;

        }
        throw new ecpt\InvalidPropertyNameException("invalid property: $at");
    }

    public function __set(String $at, mixed $value):void{
        if (property_exists($this,$at) && $at !== "titre" && $at !== "path") {
            if ($at === 'duree' && $value < 0){
                throw new ecpt\InvalidPropertyValueException("valeur inférieur à 0");
            }
            $this->$at = $value;
        } else {
            throw new ecpt\InvalidPropertyNameException("invalid property: $at");
        }
    }

    public static function getGenreAsString(int $g): String{
        $res;
        switch($g){
            case SELF::BLUES:
                $res = "Blues";
                break;

            case SELF::CLASSIC_ROCK:
                $res = "Classic Rock";
                break;

            case SELF::COUNTRY:
                $res = "Country";
                break;

            case SELF::DANCE:
                $res = "Dance";
                break;

            default:
                $res = "Autre";
        }
        return $res;
    }
}

// track:    titre artiste album annee numero (dans l'album) genre duree chemin -> titre chemin album numero
// podcasts: titre auteur date genre duree chemin -> titre chemin

// commun: titre artiste/auteur (createur) genre duree chemin -> titre chemin

// je vais pas faire les 128 genres défini, je prend que les 4 premiers et Autre