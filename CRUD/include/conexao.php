<?php
define ('host', 'localhost');
define ('user', 'root');
define ('pass', '');
define ('db', 'empresa');

$conn = mysqli_connect(host, user, pass, db);

if(!$conn){
    die("Falha na conexão: " . mysqli_connect_error());
}
?>