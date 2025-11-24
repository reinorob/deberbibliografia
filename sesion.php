<?php
$servername = "sql210.infinityfree.com"; 
$username = "if0_40492959";        
$password = "MqNmLdfOiWCig";            
$dbname = "if0_40492959_login_db"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

?>