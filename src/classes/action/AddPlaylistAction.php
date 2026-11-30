<?php
declare(strict_types=1);

namespace iutnc\deefy\action;
use iutnc\deefy\render;
use iutnc\deefy\audio\tracks as AT;
use iutnc\deefy\audio\lists as AL;
use iutnc\deefy\repository as AR;


class AddPlaylistAction extends Action{
    public function execute() : string{
        if ($this->http_method === 'GET') {
            $res = <<<HTML
            <form method="post" action="?action=add-playlist">
                <label for="name">Nom de la playlist :</label>
                <input type="text" id="name" name="name" required>
                <button type ="submit">Créer la playlist</button>
            </form>
            HTML;
        }

        if ($this->http_method === 'POST') {
            session_start();

            $name = filter_var($_POST['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $sess = "sess_counter";
            $p = new AL\Playlist($name);
            AR\DeefyRepository::setConfig('C:\xampp\htdocs\phptest\deefy\src\classes\repository\Config.db.ini');
            $r =AR\DeefyRepository::getInstance();
            $r->saveEmptyPlaylist($p);
            $_SESSION[$sess] = $p;

            $renderP = render\RendererFactory::getRenderer($p);
            $res = $renderP->render()."</br><a href=\"?action=add-track\">Ajouter une piste</a>";

        }
        return $res;
    }
}