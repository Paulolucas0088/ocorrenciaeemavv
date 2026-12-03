<?php
// Estabelecendo a conexão com o banco de dados
require "conexao.php";

if (!$conexao) {
    die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
}

// Verificando se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Coletando os dados do formulário
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha = mysqli_real_escape_string($conexao, $_POST['senha']);

    // Query para buscar o usuário no banco de dados
    $verifica = "SELECT nome, email, senha FROM login WHERE nome = ? AND email = ? AND senha = ?";

    // Preparando a consulta
    if ($stmt = mysqli_prepare($conexao, $verifica)) {
        // Vinculando os parâmetros
        mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $senha);
        
        // Executando a consulta
        mysqli_stmt_execute($stmt);
        
        // Armazenando o resultado
        mysqli_stmt_store_result($stmt);

        // Verificando se encontrou o usuário
        if (mysqli_stmt_num_rows($stmt) > 0) {
            echo "<script>
                    alert('Logado com sucesso!');
                    window.location.href='registro.html';
                  </script>";
        } else {
            echo "<script>
                    alert('Usuário ou senha inválidos!');
                    window.location.href='index.html';
                  </script>";
        }

        // Fechando a declaração
        mysqli_stmt_close($stmt);
    } else {
        echo "Erro ao preparar a consulta.";
    }
} else {
    // Se o formulário não foi enviado via POST
    header("Location: index.html");
    exit();
}

// Fechando a conexão
mysqli_close($conexao);
?>
