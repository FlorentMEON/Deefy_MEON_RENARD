<?php
declare(strict_types=1);

namespace iutnc\deefy\action;
use iutnc\deefy\repository\DeefyRepository;

class DisplayAllPlaylistsAction extends Action{
    public function execute(): string{
        DeefyRepository::setConfig('C:\xampp\htdocs\phptest\deefy\src\classes\repository\Config.db.ini');
        $playlists = DeefyRepository::getInstance()->getAllPlaylists();

        if (empty($playlists)) {
            return "<p>Aucune playlist.</p>";
        }

        $res = "<h2>Toutes les playlists</h2><ul>";
        foreach ($playlists as $pl) {
            $res .= "<li><a href=\"?action=display-playlist&id={$pl->id}\">{$pl->nom}</a></li>";
        }
        return $res . "</ul>";
    }
}