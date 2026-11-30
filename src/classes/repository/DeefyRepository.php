<?php
namespace iutnc\deefy\repository;
use iutnc\deefy\audio as a;
use iutnc\deefy\audio\tracks\AlbumTrack;
use iutnc\deefy\audio\tracks\PodcastTrack;

class DeefyRepository
{
 private \PDO $pdo;
 private static ?DeefyRepository $instance = null;
 private static array $config = [];
 
 private function __construct(array $conf) {
 $this->pdo = new \PDO($conf['dsn'], $conf['user'], $conf['pass'],
 [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
 }

 public function getAllPlaylists(): array
 {
     $stmt = $this->pdo->query("SELECT idplayliste, nomplayliste FROM playliste");
     $playlists = [];
 
     while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
         $pl = new a\lists\Playlist($row['nomplayliste']);
         $pl->setId((int) $row['idplayliste']);
         $playlists[] = $pl;
     }
 
     return $playlists;
 }

 public static function getInstance(){
 if (is_null(self::$instance)) {
 self::$instance = new DeefyRepository(self::$config);
 }
 return self::$instance;
 }




 public static function setConfig(string $file) {
 $conf = parse_ini_file($file);
 if ($conf === false) {
 throw new \Exception("Error reading configuration file");
 }
 self::$config = [
    'dsn' => "{$conf['driver']}:host={$conf['host']};dbname={$conf['database']}",
    'user' => $conf['username'],
    'pass' => $conf['password']];
}
public function getPlaylistById(int $id): ?a\lists\Playlist
{
    $stmt = $this->pdo->prepare(
        "SELECT idplayliste, nomplayliste FROM playliste WHERE idplayliste = :id"
    );
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(\PDO::FETCH_ASSOC);
    if ($row === false) {
        return null;
    }

    $pl = new a\lists\Playlist($row['nomplayliste']);
    $pl->setId((int) $row['idplayliste']);

    $stmt = $this->pdo->prepare(
        "SELECT m.titre, m.createur, m.genre, m.duree, m.chemin
         FROM musique m
         JOIN jointure j ON m.idmusique = j.idmusique
         WHERE j.idplayliste = :id
         ORDER BY m.idmusique"
    );
    $stmt->execute(['id' => $id]);

    while ($m = $stmt->fetch(\PDO::FETCH_ASSOC)) {
        $track = new PodcastTrack($m['titre'], $m['chemin']);
        $track->__set('createur', $m['createur'] ?? 'Jhon Doe');
        $track->__set('genre', (int) $m['genre']);
        $track->__set('duree', (int) $m['duree']);
        $pl->addPiste($track);
    }

    return $pl;
}

public function saveEmptyPlaylist(a\lists\Playlist $pk): a\lists\Playlist
{
    $query = "INSERT INTO playliste (nomplayliste) VALUES (:nomplayliste)";
    $stmt = $this->pdo->prepare($query);
    $stmt->execute(['nomplayliste' => $pk->nom]);
    $pk->setId((int) $this->pdo->lastInsertId());
    return $pk;
}
public function getIdPlaylist(string $nom): ?int
{
    $stmt = $this->pdo->prepare("SELECT idplayliste FROM playliste WHERE nomplayliste = :nom");
    $stmt->execute(['nom' => $nom]);
    $id = $stmt->fetchColumn();
    return $id === false ? null : (int) $id;
}
public function saveTrack(PodcastTrack $t, a\lists\Playlist $pl): void
{
    $stmt = $this->pdo->prepare(
        "INSERT INTO musique (titre, createur, genre, duree, chemin)
         VALUES (:titre, :createur, :genre, :duree, :chemin)"
    );
    $stmt->execute([
        'titre'    => $t->titre,
        'createur' => $t->createur,
        'genre'    => $t->genre,
        'duree'    => $t->duree,
        'chemin'   => $t->path,
    ]);
    $idMusique = (int) $this->pdo->lastInsertId();

    $stmt = $this->pdo->prepare(
        "INSERT INTO jointure (idplayliste, idmusique) VALUES (:pl, :m)"
    );
    $stmt->execute(['pl' => $pl->id, 'm' => $idMusique]);

    $stmt = $this->pdo->prepare(
        "UPDATE playliste SET nbpiste = :nb, dureetot = :d WHERE idplayliste = :pl"
    );
    $stmt->execute(['nb' => $pl->nbPiste, 'd' => $pl->dureeTotale, 'pl' => $pl->id]);
}
}