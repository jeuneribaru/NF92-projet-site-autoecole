<?php
    $dbhost = 'tuxa.sme.utc';
    $dbuser = 'nf92a054';
    $dbpass = 'cW2V8WDekiiV';
    $dbname = 'nf92a054';
    $connect = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname) or die('Error connecting to mysql');

    mysqli_set_charset($connect, 'utf8');
?>

