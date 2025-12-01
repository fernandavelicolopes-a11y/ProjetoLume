<?php
$servidor="localhost";
$usuario="root";
$senha="12345678"; // a senha do servidor do banco
$banco="dblume";
$cmd=new PDO("mysql:host=$servidor;dbname=$banco",$usuario,$senha);
?>