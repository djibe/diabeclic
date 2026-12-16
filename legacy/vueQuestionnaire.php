<?php
session_start();
require_once 'modele/modele.php';
require_once 'controleur/controleur.php';
?>

<?php
$titre = 'diabeClic | Questionnaire de satisfaction pour une thèse de médecine';
$meta_robots = 'noindex, nofollow';
$meta_description = 'Complétez le questionnaire en vue d\'améliorer le projet diabeClic';
$meta_keywords= 'questionnaire, satisfaction, médecine, générale';
?>

<?php ob_start();?>
<style>
	.bandeau-quiz{background-color: <?php echo $_SESSION['couleur-theme'];?>;min-height: 20%;color: white;}
	.btn-couleur{background: <?php echo $_SESSION['couleur-theme'];?>;}
	<?php if($_SESSION['theme']=='sexualite' OR $_SESSION['theme']=='traitements'){echo 'h3.quiz-intitule{color: #2A2A2A;}' ;}?>
</style>
<!--Section QUIZ R-->
    <section id="quiz" class="resultats-section">
        <div class="container-fluid">
			<div class="row bandeau-quiz">
				<div class="col-12">
					<h1 class="questionnaire-titre">Questionnaire de satisfaction</h1>
				</div>
			</div><!--row-->
			
			<div class="row questionnaire-row">
				<div class="col-12 col-md-10 col-md-offset-1 col-md-8 col-md-offset-2 col-xl-6 col-xl-offset-3 well align-left margin-top">
					<h3>Merci de compléter le questionnaire de satisfaction (nécessite environ une minute). Vos avis permettront d'améliorer ce site et son contenu.</h3>
					<!--<p>Le questionnaire, une fois complété, ne vous sera plus reproposé durant votre navigation.</p>-->
					<?php typeQuestionnaire(); ?>
				</div>
			</div><!--row-->
		</div><!--container-->
    </section>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>