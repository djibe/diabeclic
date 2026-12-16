<?php
	//verification d'ouverture de la base
	//OVH
	$host = 'localhost'; //SERVEUR
	$base = 'diabeclic' ;//Nom de la base 
	$login = 'root'; //Utilisateur
	$password= ''; //Mot de passe
	$port= 3308;

	try
	{
		//connexion bdd MySQL avec verification
		$bdd = new PDO('mysql:host='.$host.';dbname='.$base.';port='.$port.';charset=utf8', $login, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
		//echo 'connexion faite sans erreur';
	}
		//message en cas d'erreur de connexion à la bdd
	catch (PDOException $e)
	{
		die('Erreur : '.$e->getMessage());
	}
?>