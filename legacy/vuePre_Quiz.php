<?php 
session_start();
require_once 'theme.inc.php';
require_once 'controleur/controleur.php';
?>

<?php
$titre = 'Paramétrez votre profil pour le quiz '.$_SESSION['theme'];
$meta_robots = 'noindex, follow';
$meta_description = 'Les quiz sur le diabète ayant pour thème '.$_SESSION['theme'].' peuvent être adaptés à votre profil grâce à un petit questionnaire';
$meta_keywords= 'profil, diabétique';
?>

<?php ob_start();?>


    <section class="container-fluid main">
			<header class="row justify-content-center bandeau bg-primary">
				<div class="col-lg-9">
					<h1 class="article-titre text-center">Complétez votre profil</h1>
				</div>
			</header><!--bandeau-->
			
			<article class="row justify-content-center">
				<div class="col-lg-8 col-xl-6">
					<div class="card p-5 p-sm-3 p-md-5 card-over-top">
					<form class="m-auto" role="form" method="post" action="/quiz/<?php echo $_SESSION['theme'];?>">
						<?php
						if ($_SESSION['theme'] === 'insuline'){
							echo '
							<fieldset class="form-group">
							
							<div class="form-check pl-0">
                                <label class="form-check-label font-weight-bold">
                                    <input type="checkbox" name="profil" value="rapide" id="profil-rapide" class="form-control">
                                    J\'ai de l\'insuline rapide
                                    <span class="form-check-sign"></span>
                                </label>
                            </div>
						</fieldset>';
						}elseif ($_SESSION['theme'] === 'alimentation'){
							if(isset($_SESSION['imc'])){
								header('Location: /quiz/alimentation');
							}else{
							echo '
						<fieldset>
							<div class="form-group">
								<label class="font-weight-bold" for="poids">Votre poids</label>
								<input type="number" class="form-control" name="poids" id="poids" value="80" min="0" max="200" required>
							</div>
							<div class="form-group">
								<label class="font-weight-bold" for="taille">Votre taille</label>
								<input type="number" class="form-control" value="1.70" min="0" max="3" step="0.01" name="taille" id="taille" required>
							</fieldset>
							
							<a class="mt-3 mb-2 btn btn-secondary boxshadow-0" href="/quiz" role="button">Ou passez cette étape</a>
							';}
						}elseif ($_SESSION['theme'] === 'suivi'){
							echo'
							<fieldset class="form-group">
								<div class="form-check pl-0">
                                <label class="form-check-label font-weight-bold">
                                    <input type="checkbox" name="profil-neuropathie" value="neuropathie" class="form-control">
                                    J\'ai de la neuropathie
                                    <span class="form-check-sign"></span>
                                </label>
								</div>
							</fieldset>';
						}?>
						
						<div class="d-flex justify-content-center">
							<button type="submit" name="submit" class="btn btn-lg mt-4 shadow-hvr ripple bg-<?php echo $_SESSION['theme'];?>">Commencer le quiz</button>
						</div>
					</form> <!-- profilage -->
					</div>
				</div>
			</article><!--row-->
    </section>
	
<script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js"></script>
<script src="js/jquery.bootstrap-touchspin.js"></script>
<script>
$(function(){
	$("input[name='poids']").TouchSpin(
	{
		min: 40,
		max: 200,
		step: 1,
		postfix: 'kg',
		buttondown_class: 'btn btn-link',
		buttonup_class: 'btn btn-link'
	});
	
	$("#taille").TouchSpin({
		min: 1.4,
		max: 2.2,
		step: 0.01,
		decimals: 2,
		postfix: 'mètre',
		buttondown_class: 'btn btn-link',
		buttonup_class: 'btn btn-link'
	});
});
</script>
<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>