<?php

$config = require('config.php');


$db = new Database($config['database']);

$heading = "Notas";

$notes = $db->query('SELECT * FROM notes WHERE id_user = 1') ->get();

require 'views/notes/index.view.php';
