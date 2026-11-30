<?php
declare(strict_types=1);

namespace iutnc\deefy\render;
use iutnc\deefy\audio\tracks\AlbumTrack;

// require_once 'AlbumTrack.php';
// require_once 'AudioTrackRenderer.php';

class AlbumTrackRenderer extends AudioTrackRenderer{
    public function __construct(public AlbumTrack $track){}

    protected function renderCourt():String{
        $t = $this->track;
        $res = "<p>$t->titre - from $t->album (".AlbumTrack::getGenreAsString($t->genre).")</p>";
        $res .= "<audio controls src=\"$this->track->path\"></audio>";
        return $res;
    }

    protected function renderLong():String{
        $t = $this->track;
        $res = "<p>$t->num-$t->titre - from $t->album ($t->annee)";
        $res .= "</p><audio controls src=\"$this->track->path\"></audio>";
        return $res;
    }


}