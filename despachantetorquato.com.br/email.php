<?php

if(isset($_POST['email']) && !empty($_POST['email'])){

$nome = addslashes($_POST['name']);
$email = addslashes($_POST['email']);
$telefone = addslashes($_POST['telefone']);
$interest = addslashes($_POST['interest']);

$to = "contato@despachantetorquato.com.br";
$subject= "Despachante Torquato";
$body = "Nome: ".$nome. "\r\n".
        "Email: ".$email. "\r\n".
        "Telefone: ".$telefone. "\r\n".
        "interest:  ".$interest. "\r\n".
$header = "from:wel_tec@hotmail.com"."\r\n".
          "Reply-To:".$email."\r\n".
          "X-Mailer:PHP/".phpversion();

if(mail($to,$subject,$body,$header)){
    
    echo('email enviado com sucesso!');
    header('Location: index.html');

}else{
    echo('O email não pode ser enviado');
    header('Location: index.html');
}
}
?>
