<?php

if(isset($_POST['email'])){
	$email = htmlspecialchars($_POST['email']);
}if(isset($_POST['message'])){
	$message = htmlspecialchars($_POST['message']);
}if(isset($_POST['g-recaptcha-response'])){
	$captcha = $_POST['g-recaptcha-response'];
}

if(!$captcha){
	echo '<h2>Merci de compléter le captcha</h2>';
	header('Refresh: 3;URL=/');
	exit;
}

$secretKey = "6Le9XiITAAAAAPu4TBfWedtUe0unylSF_n9vJ17N";
$ip = $_SERVER['REMOTE_ADDR'];
$response=file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secretKey."&response=".$captcha."&remoteip=".$ip);
$responseKeys = json_decode($response,true);
if(intval($responseKeys["success"]) !== 1) {
	echo '<h2>Vous vous êtes trompés. Merci de bien vouloir re-valider le captcha</h2>';
}else{
	//Envoie mail
	$emailTo = 'djibe89@neuf.fr';
    $subject = 'Nouveau message à propos de DiabeClic de '.$email;
    $body = utf8_decode($message);
	
	// Always set content-type when sending HTML
	$headers .= "Reply-To: The Sender <". $email .">\r\n";
	$headers .= "Return-Path: The Sender <". $email .">\r\n";
	$headers .= "From: ". $email; 
  
	$headers .= "Organization: Utilisateur diabeclic\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/plain; charset=iso-8859-1\r\n";
	$headers .= "X-Priority: 3\r\n";
	$headers .= "X-Mailer: PHP". phpversion() ."\r\n" 
	
    if (mail($emailTo, $subject, $body, $headers)){
		echo '<h2>Merci de votre intérêt.</h2>
		<p>Le mail est bien parti. Je vous répondrai dès que possible.<br>
		Merci encore.</p>';
		header('Refresh: 3;URL=/');
	}else{
		echo '<p>Oups, le mail n\'est pas parti ! Essayez de recommencer.</p>';
	}

}
 ?>