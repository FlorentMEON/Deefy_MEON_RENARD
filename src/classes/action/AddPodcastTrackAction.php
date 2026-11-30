<?php
declare(strict_types=1);

namespace iutnc\deefy\action;
use iutnc\deefy\render;
use iutnc\deefy\audio\tracks as AT;
use iutnc\deefy\repository\DeefyRepository; // AJOUT

class AddPodcastTrackAction extends Action{
    public function execute() : string{
        $res = ""; // AJOUT : évite une variable non définie

        if ($this->http_method === 'GET') {
            $res = <<<HTML
            <form method="post" action="?action=add-track" enctype="multipart/form-data">
                <label for="title">Titre de la piste :</label>
                <input type="text" id="title" name="title" required></br>

                <label for="userFile">Fichier audio de la piste :</label>
                <input type="file" name="userfile" id="userfile" accept=".mp3,audio/mpeg"></br>

                <label for="date">date de la piste :</label>
                <input type="text" id="date" name="date"></br>

                <label for="maker">Créateur de la piste :</label>
                <input type="text" id="maker" name="maker"></br>
                
                <label for="genre">Genre de la piste :</label>
                <label>Blues</label><input type="radio" name="group-radio1" value=0>
                <label>Classic Rock</label><input type="radio" name="group-radio1" value=1>
                <label>Country</label><input type="radio" name="group-radio1" value=2>
                <label>Dance</label><input type="radio" name="group-radio1" value=3>
                <label>Autre</label><input type="radio" name="group-radio1" value=12></br>
                
                <label for="duree">durée de la piste :</label>
                <input type="number" min="0" id="duree" name="duree"></br>

                <button type ="submit">Ajouter la piste</button>
            </form>
            HTML;
        }

        if ($this->http_method === 'POST') {
            session_start();
            $sess = "sess_counter";

            if (isset($_SESSION[$sess])){
                if (
                    isset($_FILES['userfile']) &&
                    $_FILES['userfile']['error'] === UPLOAD_ERR_OK &&
                    substr($_FILES['userfile']['name'], -4) === '.mp3' &&
                    $_FILES['userfile']['type'] === 'audio/mpeg'
                ) {
                    $nomAleatoire = uniqid() . '.mp3';
                    $destination = __DIR__ . '/../audio/' . $nomAleatoire;
                    move_uploaded_file($_FILES['userfile']['tmp_name'], $destination);

                    $p = $_SESSION[$sess];
            
                    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

                    $chemin = 'classes/audio/' . $nomAleatoire;
                    $podcast = new AT\PodcastTrack($title,$chemin);
                    $podcast->__set("date", filter_var($_POST['date'] ?? "", FILTER_SANITIZE_FULL_SPECIAL_CHARS));
                    $podcast->__set("createur", filter_var($_POST['maker'] ?? "", FILTER_SANITIZE_FULL_SPECIAL_CHARS));
                    $podcast->__set("genre", (int) filter_var($_POST['group-radio1'] ?? 0, FILTER_SANITIZE_NUMBER_INT));
                    $podcast->__set("duree", (int) filter_var($_POST['duree'] ?? 0, FILTER_SANITIZE_NUMBER_INT));

                    $p->addPiste($podcast);
                    $_SESSION[$sess] = $p;

                    // AJOUT : enregistrement en base
                    DeefyRepository::setConfig('C:\xampp\htdocs\phptest\deefy\src\classes\repository\Config.db.ini');
                    DeefyRepository::getInstance()->saveTrack($podcast, $p);

                    $renderP = render\RendererFactory::getRenderer($p);
                    $res = $renderP->render()."</br><a href=\"?action=add-track\">Ajouter encore une piste</a>";

                } else {
                    // AJOUT : message au lieu d'un else vide
                    $code = $_FILES['userfile']['error'] ?? 'aucun fichier';
                    $res = "<p>Fichier invalide ou upload échoué (code $code)</p>"
                         . "<a href=\"?action=add-track\">Réessayer</a>";
                }
            } else {$res = "<p>Playlist pas initialisée</p>";}
        }
        return $res;
    }
}