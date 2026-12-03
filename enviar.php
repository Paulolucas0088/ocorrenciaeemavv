<?php
header('Content-Type: text/html; charset=utf-8'); // Definir o charset como UTF-8



$nome = addslashes($_POST['nome']);
$turma = addslashes($_POST['turma']);
$motivo = addslashes($_POST['motivo']);
$outro = addslashes($_POST['outro']);
$email = addslashes($_POST['email']);
 





// Destinatários
$to = $email; // E-mail do destinatário
$subject = "Registro de Ocorrencia";
echo $message = "Olá,O(a) aluno(a): ".$nome.",da turma: ".$turma." está recebendo a ocorrência pelo motivo: ".$motivo.".Obs: ".$outro.".Atenciosamente,Equipe EEMAVV.";

set_time_limit(300); 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // ajuste o caminho se necessário

$mail = new PHPMailer(true);

try {
    // Configurações do servidor
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'eemavv2024@gmail.com';
    $mail->Password = 'ianl kpra xzie aerp'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Destinatários
    $mail->setFrom("eemavv2024@gmail.com","EEMAVV");
    $mail->addAddress($email);

    // Conteúdo
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $message;

    $mail->send();
    echo "<script>alert('E-mail enviado com sucesso!')
         window.location.href='exibicao.php';</script>";
} catch (Exception $e) {
    echo "<script>alert('Houve um erro ao enviar o E-mail!')
         window.location.href='exibicao.php';</script>";
}

?>
