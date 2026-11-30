<?php
declare(strict_types=1);

namespace iutnc\deefy\action;
use iutnc\deefy\render;
use iutnc\deefy\audio\tracks as AT;
use iutnc\deefy\audio\lists as AL;
use iutnc\deefy\repository as R;
use iutnc\deefy\repository\DeefyRepository;

class AddUserAction extends Action{
    public function execute() : string{
        if ($this->http_method === 'GET') {
            $res = <<<HTML
            <form method="post" action="?action=add-user">
                <label for="name">Nom :</label>
                <input type="text" id="name" name="name" required>
                </br>
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required>
                </br>
                <label for="age">Âge :</label>
                <input type="number" min="0" id="age" name="age" required>
                </br>
                <button type ="submit">Connexion</button>
            </form>
            HTML;
        }

        if ($this->http_method === 'POST') {
            $nom = filter_var(
                $_POST['nom'] ?? '',
                FILTER_SANITIZE_FULL_SPECIAL_CHARS
            );

            $email = filter_var(
                $_POST['email'] ?? '',
                FILTER_SANITIZE_FULL_SPECIAL_CHARS
            );

            $age = filter_var(
                $_POST['age'] ?? '',
                FILTER_SANITIZE_FULL_SPECIAL_CHARS
            );


            R\DeefyRepository::setConfig('C:\xampp\htdocs\phptest\deefy\src\classes\repository\Config.db.ini');
            $r =R\DeefyRepository::getInstance();
            $res = $r->getIdPlaylist($nom);
            $res=$res->fetch(\PDO::FETCH_ASSOC);
            var_dump($res);     
            echo($res);
        }
        return $res;
    }
}