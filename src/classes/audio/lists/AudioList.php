<?php
declare(strict_types=1);

namespace iutnc\deefy\audio\lists;
use \iutnc\deefy\exception as ecpt;
use iutnc\deefy\audio\tracks\AudioTrack;

// require_once 'InvalidPropertyNameException.php';

class AudioList implements \Iterator{
    protected int $nbPiste = 0;
    protected int $dureeTotale = 0;
    protected $position = 0;

    function __construct(protected String $nom, protected ?array $tabPiste = []){
        $this->recount();
    }

    protected function recount():void{
        if (!empty($this->tabPiste)){
            $this->dureeTotale = 0;
            foreach ($this->tabPiste as $key => $val){
                $this->dureeTotale += $val->duree;
            }
        }
        $this->nbPiste = count($this->tabPiste);
        
    }

    public function __get(String $at):mixed{
        if (property_exists($this,$at)){
            if (isset($this->$at)) return $this->$at;
            else return null;

        }
        throw new ecpt\InvalidPropertyNameException("invalid property: $at");
    }

    public function rewind(): void {
        $this->position = 0;
    }

    public function current(): AudioTrack{
        return $this->tabPiste[$this->position];
    }

    public function key(): int {
        return $this->position;
    }

    public function next(): void {
        ++$this->position;
    }

    public function valid(): bool {
        return isset($this->tabPiste[$this->position]);
    }
}