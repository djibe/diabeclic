<?php
session_start();
require_once 'modele/modele.php';
require_once 'controleur/controleur.php';
?>
<?php
$titre = 'Correction de la question du quiz diabète diabeClic';
$meta_robots = 'noindex, nofollow';
$meta_description = mb_strimwidth($_SESSION['correction'], 0, 160, "...");
$meta_keywords= 'diabeclic, diabète, correction';
?>
<?php ob_start();?>

<!--Section QUIZ R-->
<section class="container-fluid main">
	<header class="row justify-content-center bandeau bg-<?php echo $_SESSION['theme'];?>">
		<div class="col-lg-3 col-xl-2 d-flex flex-column justify-content-center align-items-center">
			<p class="badge badge-light">
				Question <span class="text-120"><?php echo $_SESSION['numeroquestion'] - 1; ?></span>
				<span class="text-muted">/ 10</span>
			</p>
			<i class="fa-stack fa-3x hvr-grow d-none d-lg-inline-block">
				<i class="fa fa-circle fa-stack-2x icon-background"></i>
				<i class="fa <?php echo $_SESSION['icone-theme'];?> fa-stack-1x text-<?php echo $_SESSION['theme'];?>"></i>
			</i>
		</div>
		<div class="col-lg-9 col-xl-6">
			<h1 class="text-intitule"><?php echo $_SESSION['intitule'];?></h1><!--SECTION H1-->
		</div>
	</header><!--row-->
	<div class="row justify-content-center">
		<div class="col-md-10 col-lg-9 col-xl-5 d-flex flex-column align-items-center">
			<div class="card card-body card-over-top">
				<p class="lead text-center">Vous avez répondu "<strong><?php reponseUtilisateur();?></strong>"</p>
				<p class="lead text-center <?php
					if ($_POST['radioreponse'] == $_SESSION['bonne_reponse']){
						echo ' vrai"><i class="text-success fa fa-check-square fa-2x"></i> Bonne réponse ! <i class="text-success fa fa-smile-o fa-2x"></i>';
						//stocke la réponse à la question dans la bdd pour compter
						$enreg = $bdd->prepare('UPDATE questions SET compteur = :compteur, compteur_bonne_reponse = :compteur_bonne_reponse WHERE id_question = :id_question');
						$enreg->execute(array(
						'compteur' => (htmlspecialchars($_SESSION['compteur']) + 1),
						'compteur_bonne_reponse' => ($_SESSION['compteur_bonne_reponse'] + 1),
						'id_question' => htmlspecialchars($_SESSION['id_question']),
						)) ;
						$enreg->closeCursor();
						$_SESSION['score'] ++;
					}else if ($_POST['radioreponse'] == 2){
						switch($_SESSION['bonne_reponse']){
							case 0:
								$saispas = 'faux';
								break;
							case 1:
								$saispas = 'vrai';
								break;
						}
						echo ' "">La bonne réponse était : '.$saispas.' &nbsp;&nbsp;<i class="text-warning fa fa-meh-o fa-2x"></i>';
					}else{
						echo ' "faux"><i class="text-danger fa fa-times-circle-o fa-2x"></i> Réponse fausse <i class="text-danger fa fa-frown-o fa-2x"></i>';
					}
					//stocke la réponse à la question dans la bdd pour compter
						$enreg = $bdd->prepare('UPDATE questions SET compteur = :compteur WHERE id_question = :id_question');
						$enreg->execute(array(
						'compteur' => (htmlspecialchars($_SESSION['compteur']) + 1),
						'id_question' => htmlspecialchars($_SESSION['id_question']),
						));
						$enreg->closeCursor();?>
						</p>
						<hr>
						<article>
							<?php echo '<p class="lead">'.str_replace('\n', '<br>', nl2br($_SESSION['correction'])).'</p>';?>
						</article>
						<hr>
						<p class="lead">Sources</p>
						<ol>
							<li><a href="<?php echo $_SESSION['source_http1'];?>" target="_blank" rel="external nofollow noopener"><?php echo $_SESSION['source_nom1'];?></a></li>
								<?php if (isset($_SESSION['source_nom2'])){
									echo '<li><a href="'.$_SESSION['source_http2'].'" target="_blank" rel="external nofollow noopener">'.$_SESSION['source_nom2'].'</a></li>';
								}
								if (isset($_SESSION['source_nom3'])){
									echo '<li><a href="'.$_SESSION['source_http3'].'" target="_blank" rel="external nofollow noopener">'.$_SESSION['source_nom3'].'</a></li>';
								}
								?>
						</ol>
						<p class="text-center">Dernière modification le <time><?php echo date("d/m/Y", strtotime($_SESSION['date_modification']));?></time></p>
					</div>
			<?php questionSuivante();?>
			<a href="<?php echo $href;?>" class="btn btn-couleur btn-lg shadow-hvr ripple mb-4" title="Affiche la question suivante" id="questionsuivante"><?php echo $lien;?></a>
		</div>	
	</div><!--row-->
</section>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>