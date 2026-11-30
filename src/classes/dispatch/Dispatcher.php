<?php
declare(strict_types=1);

namespace iutnc\deefy\dispatch;
use iutnc\deefy\action as AC;

class Dispatcher{
    private $action;
    private array $route = [];

    public function __construct(){
        $this->action = $_GET['action'] ?? 'default';
    }

    public function run(): void{
        $class = $this->route[$this->action] ?? AC\DefaultAction::class;
        $this->test = $class;
        $act = new $class();
        $html = $act->execute();
        $this->renderPage($html);
    }
    
    private function renderPage(String $html): void{
        $page = <<<HTML
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <title>Deefy</title>
            </head>
            <body>
                <header>
                    <h1>Deefy</h1>

                    <nav>
                            <ul>
                                <li><a href="?action=default">Accueil</a></li>
                                <li><a href="?action=list-playlists">Mes playlists</a></li>
                                <li><a href="?action=add-playlist">Créer une playlist vide</a></li>
                                <li><a href="?action=display-playlist">Afficher la playlist courante</a></li>
                            </ul>
                        </nav>
                </header>

                <main>
                    $html
                </main>
            </body>
            </html>
        HTML;

        echo $page;
    }

    public function addRoute(String $action, String $class): self{
        $this->route[$action] = $class;
        return $this;
    }
}