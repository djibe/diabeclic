<?php
	//verification d'ouverture de la base
	//OVH
	$host = 'diabeclidrdjibe8.mysql.db'; //SERVEUR
	$login = 'diabeclidrdjibe8'; //Utilisateur
	$base = 'diabeclidrdjibe8' ;//Nom de la base 
	$password= 'ADN7qnzd'; //Mot de passe

	try
	{
		//connexion bdd MySQL avec verification
		$bdd = new PDO('mysql:host='.$host.';dbname='.$base.';charset=utf8', $login, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
		//echo 'connexion faite sans erreur';
	}
		//message en cas d'erreur de connexion à la bdd
	catch (Exception $e)
	{
		die('Erreur : '.$e->getMessage());
	}
?>