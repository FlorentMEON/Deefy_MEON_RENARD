<?php
declare(strict_types=1);

require_once 'AlbumTrack.php';

$p1 = ['1','2','3','4','5'];
array_splice($p1,1,2);
var_dump($p1);
