<?php
declare(strict_types=1);

namespace iutnc\deefy\audio\lists;
use iutnc\deefy\exception as ecpt;
use iutnc\deefy\audio\tracks\AudioTrack;

// require_once 'AudioList.php';
// require_once 'AudioTrack.php';
// require_once 'InvalidPropertyValueException.php';
// require_once 'IndexOutOfBoundException.php';

class Playlist extends AudioList{
    /*public function __construct(protected String $nom, protected ?array $tabPiste = []) {
        parent::__construct($nom,$tabPiste);
    }*/
    protected ?int $id = null;
    public function addPiste(AudioTrack $piste):void{
        if (in_array($piste,$this->tabPiste)){
            throw new ecpt\InvalidPropertyValueException("piste déjà présente dans la playlist");
        } else {
            array_push($this->tabPiste, $piste);
            $this->recount();
        }
    }
    
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function delPiste(int $index):void{
        if (key_exists($index-1, $this->tabPiste)){
            array_splice($this->tabPiste,$index-1,1);
            $this->recount();
        } else {
            throw new ecpt\IndexOutOfBoundException("l'index n'est pas dans la liste");
        }
    }

    public function addMultiplePistes(array $tab):void{
        foreach ($tab as $key => $val){
            $this->addPiste($val);
        }
    }

    public function __get(String $at):mixed{
        return parent::__get($at);
    }
}