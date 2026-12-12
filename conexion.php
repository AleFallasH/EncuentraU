<?php
$host='127.0.0.1'; $usuario='root'; $clave='';
try { $db=new PDO("mysql:host=$host;dbname=encuentrau;charset=utf8mb4",$usuario,$clave,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); }
catch(PDOException $e){ http_response_code(503); exit('No se pudo conectar a MySQL. Revise conexion.php e importe encuentrau.sql.'); }
