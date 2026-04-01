<?php
$pdo = new PDO("mysql:host=localhost;dbname=school_tournament","root","");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>