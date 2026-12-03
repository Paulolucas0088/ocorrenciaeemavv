<?php
require "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha= $_POST['senha'];

// Corrigindo a consulta SQL
$sel = "SELECT nome, email, senha FROM login WHERE nome = '".$nome."' AND email = '".$email."'";

// Executando a consulta
$exec = mysqli_query($conexao, $sel);

// Verificando se a consulta foi bem-sucedida
if (!$exec) {
    echo "<script>alert('Erro ao executar a consulta!');window.location.href='cadastro.html';</script>";
    exit();
}

// Verificando se o usuário já existe
if (mysqli_num_rows($exec) > 0) {
    echo "<script>alert('Esse usuário já existe!');window.location.href='cadastro.html';</script>";
} else {
    // Preparando o comando de inserção
    $save = "INSERT INTO login (nome, email, senha) VALUES ('".$nome."', '".$email."', '".$senha."')";

    // Executando a inserção
    if (mysqli_query($conexao, $save)) {
        echo "<script>alert('Cadastro realizado com sucesso!');window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Houve algum erro ao cadastrar!'); window.location.href='cadastro.html';</script>";
    }
}

// Fechando a conexão com o banco
$conexao->close();
?>

