<?php
declare(strict_types=1);

namespace iutnc\deefy\render;
use iutnc\deefy\audio\tracks\PodcastTrack;

class PodcastRenderer extends AudioTrackRenderer{
    public function __construct(public PodcastTrack $track){}

    protected function renderCourt():String{
        $t = $this->track;
        $res = "<p>$t->titre (".PodcastTrack::getGenreAsString($t->genre).") $t->duree secondes ". $this->track->path. "</p>";
        $res .= "<audio controls src=\"" .$this->track->path. "\"></audio>";
        return $res;
    }
    
    protected function renderLong():String{
        $t = $this->track;
        $res = "<p>$t->titre ($t->date)";

        $res .= "</p><audio controls src=\"" .$this->track->path. "\"></audio>";
        return $res;
        
    }
}