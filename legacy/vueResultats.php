<?php
session_start();
require_once 'modele/modele.php';
require_once 'controleur/controleur.php';
?>

<?php
$titre = 'Vos résultats d\'un quiz diabeClic. Entrainez-vous !';
$meta_robots = 'noindex, follow';
$meta_description = 'Résultats à un quiz diabeClic avec 10 questions sur le diabète de type 2.';
$meta_keywords= 'diabeclic, quiz, résultats, questions';
?>

<?php ob_start();?>
<style>
				.bandeau-quiz{background-color: <?php echo $_SESSION['couleur-theme'];?>;min-height: 20%;color: white;}
				.btn-couleur{background: <?php echo $_SESSION['couleur-theme'];?>;}

				<?php if ($_SESSION['theme']=='sexualite' OR $_SESSION['theme']=='traitements'){echo 'h3.quiz-intitule{color: #2A2A2A;}';}?>
</style>
<!--Section RESULTATS-->
    <section id="quiz" class="resultats-section">
        <div class="container-fluid">
			<div class="row bandeau-quiz">
				<div class="col-12 flex-vertical flex-center">
					<div class="flex-vertical-center hidden-xs">
						<i class="fa-stack fa-3x hvr-grow hidden-xs">
							<i class="fa fa-circle fa-stack-2x icon-background"></i>
							<i class="fa <?php echo $_SESSION['icone-theme'];?> fa-stack-1x"></i>
						</i>
					</div>
					<div>
						<h1 class="article-stitre">FIN DU QUIZ<br>
							Vous avez terminé ce quiz avec <em><?php if ($_SESSION['score'] < 11){echo $_SESSION['score'];} else{echo "Erreur du décompte des réponses";}?></em> bonnes réponses<br>(sur un total de 10 questions)</h1><!--section h1-->
					</div>
				</div>
			</div><!--row-->
			
			<div class="row">
				<div class="col-12 col-md-8 col-md-offset-2 col-xl-6 col-xl-offset-3 resultats margin-top">
					<p class="lead"><?php appreciation($_SESSION['score']);?></p>
					<p>Nous espérons que vous avez apprécié ce quiz.<br>
					N'hésitez pas à découvrir et re-découvrir tous les thèmes.</p>
					<p>Les questions sont nombreuses afin que vous puissiez participer régulièrement.</p>
					
					<div class="col-12 text-center margin-top">
						<a href="/#quiz" class="btn btn-couleur btn-lg shadow-hvr ripple"><i class="fa fa-question-circle fa-lg"></i>&nbsp;&nbsp;Faire un autre quiz</a>
					</div>

				</div>
			</div><!--row-->
		</div><!-- container-->
    </section>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>