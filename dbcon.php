<?php

    define("hostname","localhost");
    define("username","root");
    define("password","");
    define("database","crud-operation");

    $connection = mysqli_connect(hostname,username,password,database);

    if(!$connection){
        die('failed connection');
    }
    // else{
    //     echo"database connected succesfully";
    // }

?>