<?php

include 'conexao.php'; // Incluindo o arquivo de conexão

// Verifica se existe uma requisição de exclusão
if (isset($_GET['id_excluir'])) {
    $id_excluir = $_GET['id_excluir'];
    
    // Realiza a exclusão no banco de dados
    $sql_excluir = "DELETE FROM tb_ocorrencia WHERE id = ?";
    $stmt = $conexao->prepare($sql_excluir);
    $stmt->bind_param("i", $id_excluir);
    
    if ($stmt->execute()) {
        echo "<script>alert('Ocorrência excluída com sucesso!')
         window.location.href='exibicao.php';</script>";
    } else {
        echo "<script>alert('Erro ao excluir a ocorrência.')
         window.location.href='exibicao.php';</script>";
    }
    $stmt->close();
}

// Consulta para exibir os dados da tabela
$sql = "SELECT id, nome, turma, motivo, outro, email FROM tb_ocorrencia";
$result = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Lista de Ocorrências</title>
    <style>
        /* Resetando margens e preenchimento para todos os elementos */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Estilo geral do corpo */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    color: #333;
    padding: 20px;
}

/* Estilo para o título principal */
h1 {
    text-align: center;
    color: #333;
    font-size: 2em;
    margin-bottom: 20px;
}

/* Estilo para o botão de voltar */
button {
    background-color: #4c82af;
    color: white;
    padding: 10px 15px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    display: block;
    margin: 0 auto 20px auto;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #457ba0;
}

/* Centraliza e estiliza o formulário */
.center {
    text-align: center;
    margin-top: 30px;
}

/* Estilo para as tabelas */
table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background-color: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Estilo das células da tabela */
th, td {
    padding: 12px;
    text-align: left;
    border: 1px solid #ddd;
}

/* Estilo para cabeçalhos da tabela */
th {
    background-color: #4c82af;
    color: white;
    font-weight: bold;
}

/* Estilo das linhas alternadas da tabela */
tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* Estilo para inputs de texto e selects */
input[type="text"], select {
    width: 80%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
}

/* Estilo para o botão de envio do formulário */
input[type="submit"] {
    background-color: #6caad3;
    color: white;
    padding: 20px 40px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    width: 200px;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #457fa0;
}

/* Estilo para os títulos de seções dentro do formulário */
h4 {
    font-size: 18px;
    margin-bottom: 8px;
}

/* Estilo para os campos de texto em pequenos dispositivos */
@media (max-width: 768px) {
    table {
        width: 100%;
    }

    input[type="text"], select, input[type="submit"] {
        width: 100%;
    }

    h1 {
        font-size: 1.5em;
    }

    h4 {
        font-size: 16px;
    }
}

    </style>
</head>
<body>
    <button onclick="location.href='registro.html'">Voltar para a Página Inicial</button>

    <h1>Lista de Ocorrências</h1>
    
    <table>
        <tr>
            
            <th>Nome</th>
            <th>Turma</th>
            <th>Motivo</th>
            <th>Outro</th>
            <th>Email</th>
            <th>Enviar</th>
            <th>Excluir</th>
        </tr>
        <?php
        if (!$result) {
            die("Erro na consulta: " . $conexao->error);
        }

        if ($result->num_rows > 0) {
            // Saída de cada linha da tabela
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <form action='enviar.php' method='POST'>
                            
                            <td>" . $row["nome"] . "</td>
                            <td>" . $row["turma"] . "</td>
                            <td>" . $row["motivo"] . "</td>
                            <td>" . $row["outro"] . "</td>
                            <td>" . $row["email"] . "</td>
                            <td>
                                <input type='hidden' name='nome' value='" . $row["nome"] . "'>
                                <input type='hidden' name='turma' value='" . $row["turma"] . "'>
                                <input type='hidden' name='motivo' value='" . $row["motivo"] . "'>
                                <input type='hidden' name='outro' value='" . $row["outro"] . "'>
                                <input type='hidden' name='email' value='" . $row["email"] . "'>
                                <button type='submit'>Enviar</button>
                            </td>
                        </form>
                        <td>
                            <a href='?id_excluir=" . $row["id"] . "'><button>Excluir</button></a>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>Nenhuma ocorrência encontrada</td></tr>";
        }

        $conexao->close(); // Fechando a conexão
        ?>
    </table>
</body>
</html>