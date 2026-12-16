<?php
if (isset($_GET['theme']))
{
	$_SESSION['theme'] = htmlspecialchars($_GET['theme']);
	
	switch($_SESSION['theme'])
	{
		// $_SESSION['couleur-theme'] = "#9b59b6";
		// $_SESSION['bg-theme'] = "bg-random";
	case "alimentation":
		$_SESSION['titre'] = "Alimentation équilibrée";
		$_SESSION['soustitre'] = "Une alimentation équilibrée et le régime diabétique";
		$_SESSION['description'] = "Testez vos connaissances sur l'alimentation au cours du diabète de type 2";
		$_SESSION['icone-theme'] = "fa-cutlery";
		//redirige vers profilage
		break;
	case "activite":
		$_SESSION['titre'] = "Activité physique";
		$_SESSION['soustitre'] = "Diabète de type 2 et activité physique : ils sont liés";
		$_SESSION['icone-theme'] = "fa-bicycle";
		break;
	case "traitements":
		$_SESSION['titre'] = "Traitements médicamenteux";
		$_SESSION['soustitre'] = "Les médicaments pour soigner le diabète";
		$_SESSION['icone-theme'] = "fa-plus-square";
		break;
	case "insuline":
		$_SESSION['titre'] = "Insuline et auto-surveillance glycémique";
		$_SESSION['soustitre'] = "L'insuline et ses injections dans le diabète de type 2";
		$_SESSION['icone-theme'] = "fa-eyedropper";
		break;
	case "suivi":
		$_SESSION['titre'] = "Suivi médical recommandé";
		$_SESSION['soustitre'] = "Le suivi de la maladie chronique";
		$_SESSION['titre-liste'] = "Vie quotidienne et travail avec un&nbsp;diabète";
		$_SESSION['soustitre-liste'] = "Connaître la <strong>réglementation</strong> et ses <strong>droits</strong> dans la vie de tous les jours ou au travail.";
		$_SESSION['icone-theme'] = "fa-heartbeat";
		break;
	case "random":
		$_SESSION['titre'] = "Questions au hasard";
		$_SESSION['titre-liste'] = "Questions au hasard sur le diabète";
		//no vueListe
		$_SESSION['icone-theme'] = "fa-question-circle";
		break;
	case "sexualite":
		$_SESSION['titre'] = "Impuissance";
		$_SESSION['titre-liste'] = "Troubles sexuels de l'homme";
		$_SESSION['soustitre-liste'] = "Ce que disent les traités médicaux sur l'<strong>impuissance</strong> et les <strong>troubles de l'érection</strong>.";
		$_SESSION['icone-theme'] = "fa-mars";
		break;
	case "vie":
		$_SESSION['titre'] = "Vie quotidienne et travail avec un diabète";
		$_SESSION['titre-liste'] = "Vie quotidienne et travail avec un&nbsp;diabète";
		$_SESSION['soustitre-liste'] = "Connaître la <strong>réglementation</strong> et ses <strong>droits</strong> dans la vie de tous les jours ou au travail.";
		$_SESSION['icone-theme'] = "fa-users";
		break;
	}
}
?>