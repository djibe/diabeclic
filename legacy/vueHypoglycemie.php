<?php
session_start();
//require_once 'controleur/controleur.php';
?>

<?php 
$titre = 'Diabète, le point sur les hypoglycémies avec le questionnaire validé';
$meta_robots= 'index, follow';
$meta_description = "Les hypoglycémies dégradent la qualité de vie des diabétiques. Ce questionnaire vous aide à faire le point";
$meta_keywords= '';
?>

<?php ob_start();?>

<section class="bg-light">
	<header class="bandeau bg-primary">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-sm-10 col-xl-8">
					<h1 class="text-white">Parler des hypoglycémies avec mon médecin</h1>
					<h2 class="text-white">Les hypoglycémies sont à l'origine d'une dégradation de la <strong>qualité de vie</strong> de la personne diabétique et de son entourage.</h2>
					<p class="lead font-weight-light text-white">Il est donc recommandé d'en reparler <strong>à chaque consultation</strong> avec son médecin. DiabeClic vous aide ainsi à faire le point.</p>
				</div>
			</div>
		</div>
	</header><!--row-->
			
	<article class="container">
		<div class="row justify-content-center">
			<div class="col-sm-10 col-xl-8">
				<div class="card card-over-top">
					<div class="card-body">
						<h3 class="lead">Le questionnaire pour faire le point sur les hypoglycémies</h3>
						<p class="">Les hypoglycémies, il faudrait en reparler systématiquement avec son médecin, pour revoir avec lui les signes hypoglycémiques, comment réagir et comprendre la cause de ces hypoglycémies.</p>
						<p class="">C'est pourquoi nous vous proposons cet auto-questionnaire, recommandé par l'Association Américaine du Diabète (ADA) et ici adapté au diabète de type 2. <br>Il vous permet de faire de revenir sur vos épisodes hypoglycémiques, il ne reste ensuite qu'à l'imprimer pour en discuter en consultation avec votre médecin.</p>
						<hr>
							
						<form method="post" id="form-hypoglycemie">
							<p class="my-2" id="date"></p>
							<div class="form-group">
								<label>1) Lorsque votre glycémie est basse, à quelle fréquence le ressentez vous ?</label>
								<div class="btn-group  btn-group-toggle" data-toggle="buttons">
									<label class="btn btn-secondary"><input type="radio" name="ressenti" value="0" id="ressentijamais" required>Jamais</label>
									<label class="btn btn-secondary"><input type="radio" name="ressenti" value="2" id="ressentirarement">Rarement</label>
									<label class="btn btn-secondary"><input type="radio" name="ressenti" value="3" id="ressentiparfois">Parfois</label>
									<label class="btn btn-secondary"><input type="radio" name="ressenti" value="3" id="ressentitoujours">Toujours</label>
								</div>
							</div>
							<div class="form-group">
								<label>2) Au cours d'une semaine classique, combien de fois mesurez-vous une glycémie &le; 0,7 g/L ?</label>
								<div class="input-group">
									<input type="number" name="frequence" id="frequence" class="form-control" min="0" required>
									<div class="input-group-addon">fois</div>
								</div>
							</div>
							
							<div class="form-group">
								<label for="cause">3) Quand vous constatez une hypoglycémie, quelle est la cause habituelle de sa survenue ?</label> 
								<textarea class="form-control" id="cause" rows="3"></textarea>
							</div>
							
							<div class="form-group">
								<label>4) Combien de fois avez-vous eu une hypoglycémie sévère (resucrage ayant nécessité l'intervention d'un tiers) ?</label> 
								<div>
								<div class="form-group row">
									<label class="col-md-6">Depuis la dernière visite :</label>
									<div class="col-md-3">
										<div class="input-group">
											<input type="number" name="severevisite" id="severevisite" class="form-control" min="0" required>
											<div class="input-group-addon">fois</div>
										</div>
									</div>
								</div>
								
								<div class="form-group row">
									<label class=" col-12 col-md-6" for="severeannee">Depuis l'année dernière :</label>
									<div class="col-12 col-md-3">
										<div class="input-group">
										<input type="number" name="severeannee" id="severeannee" class="form-control" min="0" required>
										<div class="input-group-addon">fois</div>
										</div>
									</div>
								</div>
								</div>
							</div>
							
							<!-- div form-group fait bugger-->
							<label>5) Combien de fois avez-vous eu une hypoglycémie modérée (troubles de concentration, des mouvements avec arrêt des activités en cours mais resucrage effectué personnellement) ?</label> 
							<div>
							<div class="row form-group">
								<label class="col-md-6" for="modereevisite">Depuis la dernière visite :</label>
								<div class="col-md-3">
									<div class="input-group">
										<input type="number" name="modereevisite" id="modereevisite" class="form-control" min="0" required>
										<div class="input-group-addon">fois</div>
									</div>
								</div>
							</div>
							<div class="row form-group">
								<label class="col-md-6" for="modereeannee">Depuis l'année dernière :</label>
								<div class="col-md-3">
									<div class="input-group">
										<input type="number" name="modereeannee" id="modereeannee" class="form-control" min="0" required>
									<div class="input-group-addon">fois</div>
									</div>
								</div>
							</div>
							</div>
							
							<!-- div form-group fait bugger 5)-->
							<label>6) À quelle fréquence emportez-vous avec vous des doses de resucrage ?</label>
							<div class="btn-group  btn-group-toggle" data-toggle="buttons">
								<label class="btn btn-secondary"><input type="radio" name="doses" id="moins45" required>Jamais</label>
								<label class="btn btn-secondary"><input type="radio" name="doses" id="medium45-54">Rarement</label>
								<label class="btn btn-secondary"><input type="radio" name="doses" id="medium55-64">Parfois</label>
								<label class="btn btn-secondary"><input type="radio" name="doses" id="dosessouvent">Souvent</label>
								<label class="btn btn-secondary"><input type="radio" name="doses" id="plus64">Presque toujours</label>
							</div>
							
							<label class="mt-2">7) À quel seuil de glycémie vous resucrez-vous ?</label> 
							<div class="form-group row">
									<label class="col-md-6">Moins de :</label>
									<div class="col-md-3">
										<div class="input-group">
											<input type="number" name="seuil" id="seuilvaleur" class="form-control" min="0" required>
											<div class="input-group-addon">g/L</div>
										</div>
									</div>
							</div>
							<!-- div form-group fait bugger 7)-->
							<label>8) Contrôlez-vous votre glycémie avant de conduire ?</label>
							<div class="btn-group  btn-group-toggle" data-toggle="buttons" id="conduire">
									<label class="btn btn-secondary"><input type="radio" name="conduire" id="ATCDnon" required>Oui, toujours</label>
									<label class="btn btn-secondary"><input type="radio" name="conduire" id="ATCDoui">Oui, parfois</label>
									<label class="btn btn-secondary"><input type="radio" name="conduire" id="ATCDoui+">Non</label>
							</div>
							
							<div class="form-group mt-2">
							<label class="">9) À quel seuil de glycémie vous dites-vous qu'il n'est plus prudent de conduire ?</label>
							<div class="col-10 col-offset-1 col-md-4 col-md-offset-4">
								<div class="input-group">
								<input type="number" name="prudence" id="prudence" class="form-control" min="0" required>
								<div class="input-group-addon">g/L</div>
								</div>
							</div>
							</div>
							
							<label class="">10) Combien de fois avez-vous conduit avec une glycémie &le; 0,7 g/L ?</label> 
							<div>
							<div class="form-group row">
									<label class=" col-md-6" for="conduitvisite">Depuis la dernière visite :</label>
									<div class="col-md-3">
										<div class="input-group">
										<input type="number" name="conduitvisite" id="conduitvisite" class="form-control" min="0" required>
										<div class="input-group-addon">fois</div>
										</div>
									</div>
								</div>
							<div class="form-group row">
									<label class="col-md-6" for="conduitannee">Depuis l'année dernière :</label>
									<div class="col-md-3">
										<div class="input-group">
										<input type="number" name="conduitannee" id="conduitannee" class="form-control" min="0" required>
										<div class="input-group-addon">fois</div>
										</div>
									</div>
							</div>
							</div>
						
							<div class="text-center d-print-none my-4">
								<button type="submit" onclick="javascript:window.print()" class="btn btn-primary btn-lg shadow-hvr ripple" id="envoyer">
									<i class="fa fa-print fa-lg mr-2" aria-hidden="true"></i>Imprimer pour ma consultation
								</button>
							</div>
							</form>
							
							<hr>
							<h3 class="lead">Bibliographie utilisée pour vous parler des hypoglycémies</h3>
							<ol>
								<li><a href="//care.diabetesjournals.org/content/diacare/early/2013/04/12/dc12-2480.full.pdf" target="_blank" rel="nofollow noopener">American Diabetes Association. Hypoglycemia and Diabetes. April 15, 2013 (Anglais)</a>
								<li><a href="//www.idf.org/managing-type2-diabetes" target="_blank" rel="nofollow noopener">International Diabetes Federation. Recommendations For Managing Type 2 Diabetes In Primary Care. 2017 (Anglais)</a>
								<li><a href="//www.em-consulte.com/showarticlefile/79612/index.pdf" target="_blank" rel="nofollow noopener">Alfediam. L'hypoglycémie du patient diabétique. 1997 (Certaines informations ne sont plus à jour)</a>
							</ol>
						</div>
					</div>
			</div><!--col-->
		</div>
	</article><!--row-->
</section><!-- container-->
<script>
let maintenant = new Date();
let jour = maintenant.getDate();
let mois = maintenant.getMonth()+1;
let an = maintenant.getFullYear();
document.getElementById('date').innerHTML = 'Questionnaire complété le ' + jour + '/' + mois + '/' +an;
</script>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>