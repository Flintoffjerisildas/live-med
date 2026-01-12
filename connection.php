<?php

    $database= new mysqli("localhost","root","","databasehospital");
    if ($database->connect_error){
        die("Connection failed:  ".$database->connect_error);
    }

?>