<?php

require('Validator.php');

$heading = "Criar Nova Nota";

$config = require('config.php');

$db = new Database($config['database']);

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $errors = [];

    if(! Validator::string($_POST['body'],1,1000)){
        $errors['body'] = 'A body is too long, try another smaller than 1000 characters';
    }

    if (!Validator::string($_POST['body'])){
        $errors['body'] = 'A body is required';
    }



    if(empty($errors)){
        $db->query("INSERT INTO notes(body, id_user) VALUES (:body, :id_user)", [
            ':body' => $_POST['body'],
            ':id_user' => 1
        ]);
    }


}


require('views/notes/create.view.php');