<?php
declare(strict_types=1);

namespace iutnc\deefy\action;
use iutnc\deefy\render;
use iutnc\deefy\repository\DeefyRepository;

class DisplayPlaylistAction extends Action{
    public function execute() : string{
        session_start();
        $sess = "sess_counter";

       
        if (isset($_GET['id'])) {
            DeefyRepository::setConfig('C:\xampp\htdocs\phptest\deefy\src\classes\repository\Config.db.ini');
            $pl = DeefyRepository::getInstance()->getPlaylistById((int) $_GET['id']);

            if ($pl === null) {
                return "<p>Playlist introuvable</p>";
            }
            $_SESSION[$sess] = $pl;
        }

       
        if (!isset($_SESSION[$sess])) {
            return "<p>Aucune playlist courante. Choisissez-en une dans « Mes playlists ».</p>";
        }

        $renderer = render\RendererFactory::getRenderer($_SESSION[$sess]);
        return $renderer->render()
            . "<br><a href=\"?action=add-track\">Ajouter une piste</a>";
    }
}