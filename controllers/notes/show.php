<?php

$config = require('config.php');


$db = new Database($config['database']);

$heading = "Nota";
$currentUserId = 1;
$id = $_GET['id'];

$notes = $db->query('SELECT * FROM notes WHERE idNotes = :id',['id' => $id]) ->findOrFail();

authorize($notes['id_user'] === $currentUserId, Response::FORBIDDEN);

require 'views/notes/show.view.php';
