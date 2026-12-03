<?php
include 'conexao.php';
$nome=$_POST['nome'];
$turma=$_POST['turma'];
$motivo=$_POST['motivo'];
$outro=$_POST['outro'];
$email=$_POST['email'];
$salvar="insert into tb_ocorrencia(nome,turma,motivo,outro,email) values('".$nome."','".$turma."','".$motivo."','".$outro."','".$email."')";
if (mysqli_query($conexao, $salvar)) {
  
  header("location:exibicao.php");
} 
    else {echo "Erro: " . $salvar . "<br>" . $conexao->error; }
    ?>