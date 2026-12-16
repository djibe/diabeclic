<?php
session_start();
require_once 'modele/modele.php';
require_once 'controleur/controleur.php';
?>

<?php
if(isset($_GET['erreur'])){
	switch($_GET['erreur']){
	   case '400':
	   $number = 400;
	   $error = 'Échec de l\'analyse HTTP.';
	   break;
	   case '401':
	   $number = 401;
	   $error = 'Le pseudo ou le mot de passe n\'est pas correct !';
	   break;
	   case '402':
	   $number = 402;
	   $error = 'Le client doit reformuler sa demande avec les bonnes données de paiement.';
	   break;
	   case '403':
	   $number = 403;
	   $error = 'Requête interdite !';
	   break;
	   case '404':
	   $number = 404;
	   $error = 'La page n\'existe pas ou plus !';
	   break;
	   case '405':
	   $number = 405;
	   $error = 'Méthode non autorisée.';
	   break;
	   case '500':
	   $number = 500;
	   $error = 'Erreur interne au serveur ou serveur saturé.';
	   break;
	   case '501':
	   $number = 501;
	   $error = 'Le serveur ne supporte pas le service demandé.';
	   break;
	   case '502':
	   $number = 502;
	   $error = 'Mauvaise passerelle.';
	   break;
	   case '503':
	   $number = 503;
	   $error = ' Service indisponible.';
	   break;
	   case '504':
	   $number = 504;
	   $error = 'Trop de temps à la réponse.';
	   break;
	   case '505':
	   $number = 505;
	   $error = 'Version HTTP non supportée.';
	   break;
	   default:
	   $number = 1000;
	   $error = 'Erreur !';
	}
}
else {
	$number = 1000;
   $error = 'Erreur non documentée !';
}
?>

<!--VARIABLES DE LA PAGE -->
<?php
$titre = 'diabeClic - Erreur '.$number;
$meta_robots = 'noindex, follow';
$meta_description = 'La page que vous cherchez a été déplacée';
$meta_keywords= 'quiz, résultats, questions';
?>

<?php ob_start();?>
<style>
	.bandeau-quiz{background-color: #1abc9c;min-height: 20%;color: white;}
	.btn-couleur{background: #FB326F;}
	section i{color: #FB326F;}
</style>
<!--Section RESULTATS-->
    <section id="quiz" class="main">
        <div class="container-fluid">
			<div class="row bandeau-quiz">
				<div class="col-12 margin-top">
					<h3 class="quiz-intitule"><?php echo 'Erreur '.$number;?></h3>
				</div>
			</div><!--row-->
			
			<div class="row">
				<div class="col-12">
					<i class="fa fa-exclamation-triangle fa-5x" aria-hidden="true"></i>
				</div>
				<div class="col-12 col-md-8 col-md-offset-2 col-xl-6 col-xl-offset-3 resultats margin-top">
					<h4><?php echo $error;?></h4>
					<div class="col-12 text-center margin-top">
						<a href="https://www.diabeclic.com/#contact" class="btn btn-primary btn-lg shadow-hvr ripple" id="questionsuivante">Ecrivez nous</a>
					</div>
					<div class="col-12 text-center margin-top">
						<a href="https://www.diabeclic.com" class="btn btn-couleur btn-lg shadow-hvr ripple" id="questionsuivante">Retourner à l'accueil</a>
					</div>
				</div>
			</div><!--row-->
		</div><!-- container-->
    </section>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>