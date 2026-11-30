<?php
declare (strict_types=1);
namespace iutnc\deefy\render;
use iutnc\deefy\audio\tracks as AT;
use iutnc\deefy\audio\lists as AL;

class RendererFactory{
    public static function getRenderer(AT\AudioTrack|AL\AudioList $audio): Renderer{
        if ($audio instanceof AT\AudioTrack){
            if ($audio instanceof AT\PodcastTrack) $rend = new PodcastRenderer($audio);
            else $rend = new AlbumTrackRenderer($audio);
        } else {
            $rend = new AudioListRenderer($audio);
        }
        return $rend;
    }
}