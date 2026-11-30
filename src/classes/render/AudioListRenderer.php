<?php
declare(strict_types=1);

namespace iutnc\deefy\render;
use iutnc\deefy\audio\lists\AudioList;
use iutnc\deefy\audio\tracks\PodcastTrack;

// require_once 'Renderer.php';
// require_once 'AudioList.php';
// require_once 'PodcastRenderer.php';
// require_once 'AlbumTrackRenderer.php';


class AudioListRenderer implements Renderer{
    public function __construct(public AudioList $al){}

    public function render(int $selector = 1):String{
        $res = "<p></br>{$this->al->nom}</p>";
        foreach ($this->al->tabPiste as $key => $val){
            $rend = RendererFactory::getRenderer($val);
            $res .= $rend->render(RENDERER::COMPACT);
        }
        $res .= "\n<p>{$this->al->nbPiste}</br>{$this->al->dureeTotale}</p>";
        return $res;
    }
}