<?php
include 'conexaoLume.php';
$vnome=$_POST['txtnome'];
$vemai=$_POST['email'];
$vsenh=$_POST['senha'];
$vsexo=$_POST['rdsexo'];
$vdtna=$_POST['datan'];
$cadastrar=$cmd->query("insert into tbcadastro(nome_t,emai_t,senh_t,sexo_t,dtna_t) values('$vnome', '$vemai', '$vsenh', '$vsexo', '$vdtna')");

echo "<script language='JavaScript'>
        alert('Dados cadastrados com sucesso!!! ');
        location.href='CadastroLume.html';
    </script>";    
?>