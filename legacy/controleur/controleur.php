<?php
include 'modele/modele_localhost.php'; 

// Calcul de l'IMC
function calculerIMC($poids, $taille) {
	$tailleEnMetres = $taille / 100;
	$imc = $poids / ($tailleEnMetres * $tailleEnMetres);
	$_SERVER['imc'] = $imc;
	$_SERVER['poids'] = $poids;
	$_SERVER['taille'] = $taille;
	return $imc;
}

// Remplissage des champs avec poids et taille
function remplissagePoids() {
	if (isset($_SERVER['poids']) AND ($_SERVER['poids'] > 0) ){
		echo $_SERVER['poids'];
	}else{
		echo 70;
	}
}

function remplissageTaille() {
	if (isset($_SERVER['taille']) AND ($_SERVER['taille'] > 0) ){
		echo $_SERVER['taille'];
	}else{
		echo 170;
	}
}

//calculIMC
function calculImc($poids,$taille){
	global $imc;
	$imc = $poids / ($taille * $taille);
	return $imc;
}

function compteurQuiz() {
// Compteur des questions, redirige vers la page de resultats puis le questionnaire après le quiz. Sauf si déjà fait.
						if (!isset($_SESSION['numeroquestion'])){
							$_SESSION['numeroquestion'] = 1;
							//initialise le score
							$_SESSION['score'] = 0;
							//remet à zéro les variables sessions du quiz
							echo 'Question <span class="font-size-bold">'.$_SESSION['numeroquestion'].'</span> / 10</span>';
							$_SESSION['numeroquestion']++;
						}elseif (isset($_SESSION['numeroquestion']) AND $_SESSION['numeroquestion'] <= 10 ){
							echo '<span class="badge badge-light">question <span class="text-120">'.$_SESSION['numeroquestion'].'</span> <span class="text-muted">/ 10</span></span>';
							$_SESSION['numeroquestion']++;
						}elseif (($_SESSION['numeroquestion']) > 10 AND (!isset($_SESSION['questionnaire_fait']))){
							header('Location: /questionnaire');
							unset($_SESSION['numeroquestion']);
						}elseif (($_SESSION['numeroquestion']) > 10 AND (isset($_SESSION['questionnaire_fait']))){
							unset($_SESSION['numeroquestion']);
							header('Location: /');
						}
}

//nouvelle question : récupère la biblio
function selectSource($donnees,$reponse,$name, $classCss, $id, $required){
	if ($required){
		echo '<select name="'.$name.'" class="'.$classCss.'" id="'.$id.'" required autofocus>';
	}else{
		echo '<select name="'.$name.'" class="'.$classCss.'" id="'.$id.'" autofocus>';
		echo '<option value=""> </option>';
	}
		//boucle d'affichage de la liste des sources
		foreach($donnees as $row){
			echo '<option value="'.$row['id_source'].'">'.$row['source_nom'].'</option>';
			}
		$reponse->closeCursor();
		
	echo '</select>';
}

//questionnaire : détermine le type de questionnaire selon la session_cache_expire
function typeQuestionnaire(){
	if (!isset($_SESSION['educateur']) OR ($_SESSION['educateur'] != true)){
		require 'questionnaire_patient.inc.php'; 
	}else{
		require 'questionnaire_educateur.inc.php'; 
	}
}

//résultats questionnaires : calcule en pourcentage les résultats
function statistiques($nom_champs, $total){
	$pourcentage = round($nom_champs/$total*100 , 2);
	echo $nom_champs.' ('.$pourcentage.'%)';
}

//reponses : réaffiche le choix de l'utilisateur vrai ou faux
function reponseUtilisateur(){
	if ($_POST['radioreponse'] == 1){
		echo "Vrai.";
	}elseif ($_POST['radioreponse'] == 2){
		echo "Je ne sais pas";
	}elseif ($_POST['radioreponse'] == 0){
		echo "Faux.";
	}else{
		echo "Je n'ai pas compris votre réponse";
	}
}

function questionSuivante()
//reponses : détermine le lien vers la page suivante en bas des pages de correction
{
	global $lien;
	global $href;
	//bouton avec lien de bas de page de correction
	if ($_SESSION['numeroquestion'] > 10){
		$lien = "Voir le bilan du quiz";
		$href = '/resultats';
	}
	else{
		$lien = "Passer à la question suivante";
		$href = '/quiz';
	}
	return $lien;
	return $href;
}

function proposerQuestionnaire()
//propose le questionnaire sur la page des resultats si pas déjà fait
{
	global $lien;
	global $href;
	//lien de bas de page
	if((isset($_SESSION['questionnaire_fait'])) AND ($_SESSION['questionnaire_fait'] == true)){
		$lien = "Retourner à l'accueil";
		$href = '/';
	}else{
		$lien = "Compléter le questionnaire de satisfaction";
		$href = '/questionnaire';
	}
	return $lien;
	return $href;
}

function appreciation($score){
	if ($score < 5){
		echo "C'est un bon début. Le diabète nécessite d'acquérir beaucoup de notions et diabeClic est là pour ça.";
	}elseif($score >= 5 AND $score <8){
		echo "Vous avez de bonnes connaissances. N'hésitez pas à ré-essayer les différents thèmes puisque de nombreuses questions vous attendent encore.";
	}else{
		echo "Vous avez de solides connaissances. Des dizaines de questions sont encore là pour vous documenter.";
	}
}