<?php
declare(strict_types=1);

namespace iutnc\deefy\render;

// require_once 'Renderer.php';

abstract class AudioTrackRenderer implements Renderer{

    public function render(int $selector):String{
        $res = "";
        switch ($selector){
        case 1:
            $res = $this->renderCourt();
            break;
        case 2:
            $res = $this->renderLong();
            break;
        }
        return $res;
    }

    abstract protected function renderCourt():String;
    abstract protected function renderLong():String;


}
