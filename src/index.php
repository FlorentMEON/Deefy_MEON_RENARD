<?php
declare(strict_types=1);
namespace iutnc\deefy;  
use iutnc\deefy\dispatch as DP;
use iutnc\deefy\action as AC;
use iutnc\deefy\action\DisplayPlaylistAction;


$loader = require __DIR__.'/../vendor/autoload.php';
$loader->addPsr4('iutnc\\deefy\\', __DIR__."/classes");

$dis = new DP\Dispatcher();

$dis->addRoute('default', AC\DefaultAction::class)
    ->addRoute('playlist', AC\DisplayPlaylistAction::class)
    ->addRoute('add-playlist', AC\AddPlaylistAction::class)
    ->addRoute('add-track', AC\AddPodcastTrackAction::class)
    ->addRoute('list-playlists', AC\DisplayAllPlaylistsAction::class)
    ->addRoute('add-user', AC\AddUserAction::class)
    ->addRoute('display-playlist', AC\DisplayPlaylistAction::class);
    
$dis->run();
