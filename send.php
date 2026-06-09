<?php
/* Здесь проверяется существование переменных */
if (isset($_POST['name'])) {$name = $_POST['name'];}
if (isset($_POST['mail'])) {$mail = $_POST['mail'];}
if (isset($_POST['message'])) {$message = $_POST['message'];}
 
/* Сюда впишите свою эл. почту */
$myaddres  = "precisionltd.hk@gmail.com"; // кому отправляем
 
/* А здесь прописывается текст сообщения, \n - перенос строки */
$mes = "Message from the website precision.ltd.hk: \n Name: $name \n Еmail: $mail \n Text:\n $message" ;
 
/* А эта функция как раз занимается отправкой письма на указанный вами email */
$sub='Message from the website precision.ltd.hk'; //сабж
$email='From'; // от кого
$send = mail ($myaddres,$sub,$mes,"Content-type:text/plain; charset = utf-8\r\nFrom:$email");
 
ini_set('short_open_tag', 'On');
header('Refresh: 3; URL=index.html');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="HandheldFriendly" content="true" />
    <link rel="icon" href="/images/favicon.ico" type="image/x-icon">
    <title>PRECISION LIMITED</title>
    <link rel="stylesheet" href="style.css">
</head>




<body>
<div class="container">

   <div id="header">
    <div class="title">
				
	    <h2>Thank you for your massage!</h2>
		<h2>We will get in touch shortly</h2>
		</div>			
	</div>
</div>
</body>
</html>