<?php
session_start();
require_once 'modele/modele.php';
require_once 'controleur/controleur.php';				
?>


<?php
$titre = 'Ajouter une question à la base diabeClic';
$meta_description = 'En 156 caractères';
$meta_keywords= 'keyword1, keyword2, keyword3';
?>

<?php ob_start();?>

<!--Section Poster une question-->
    <section id="quiz" class="questionnaire-section">
		<div class="container">
			
		<div class="row">
		<div class="col-12 col-md-8 col-md-offset-2 margin-top">
			<h3>Poster une nouvelle question</h3>
			<hr class="style-two">
			
			<form class="well form-horizontal" role="form" method="post" action="nouvellequestion_post.php">
			
				<div class="form-group">
					<label class=" col-md-3" for="question_theme">Thème de la question :</label>
					<div class="col-md-5">
					<select name="question_theme" class="form-control select select-primary" data-toggle="select" id="question_theme" required autofocus>
					   <option value="alimentation">Alimentation</option>
					   <option value="activite">Activité physique</option>
					   <option value="traitements">Traitements</option>
					   <option value="insuline">Insuline et ASG</option>
					   <option value="suivi">Suivi médical</option>
					   <option value="sexualite">Dysfonction érectile</option>
					   <option value="vie">Vie quotidienne</option>
					</select>
					</div>
				</div>
				<div class="form-group">
					<label class=" col-md-3" for="question_intitule">Intitulé de la question :</label>
					<div class="col-md-9">
						<textarea name="question_intitule" class="form-control" id="question_intitule" placeholder="Formulation de la question du quiz" required></textarea>
					</div>
				</div>
				
				<div class="form-group">
					<label class=" col-md-3" for="question_reponse">Argumentaire de la réponse :</label>
					<div class="col-md-9">
						<textarea name="question_reponse" class="form-control" id="question_reponse" placeholder="Explications sur la question abordée" rows="15" required></textarea>
						<p class="help-block">Pour insérer un lien, rédiger de la sorte : &lt;a href="Insérer le lien http" target="_blank" rel="nofollow noopener"&gt;Titre du lien&lt;&frasl;a&gt;</p>
					</div>
				</div>
				
				<div class="form-group">
					<label class=" col-md-3" for="question_bonne_reponse">Bonne réponse :</label>
					<div class="col-md-2 col-md-offset-2">
						<label class="radio"><input type="radio" name="question_bonne_reponse" value="1" id="vrai" data-toggle="radio" required>Vrai</label><!--flatUI n'a pas de radio-inline-->
						<label class="radio"><input type="radio" name="question_bonne_reponse" value="0" id="faux" data-toggle="radio">Faux</label>
					</div>
				</div>
				
				<div class="form-group">
					<label class=" col-md-3" for="question_theme">Question réservée au profil :</label>
					<div class="col-md-5">
					<select name="profil" class="form-control" id="profil">
						<option value=""></option>
					    <option value="neuropathie">Neuropathie</option>
						<option value="rapide">Insuline rapide</option>
						<option value="obesite">Obésité</option>
					</select>
					</div>
				</div>
				
				<?php
					$reponse = $bdd->query('SELECT * FROM sources ORDER BY source_nom');
					$donnees = $reponse->fetchAll();
				?>
				<div class="form-group">
					<label class=" col-md-3" for="question_theme">1e biblio :</label>
					<div class="col-md-9">
						<?php selectSource($donnees,$reponse, "id_source1", "form-control", "id_source1", true); ?>
					</div>
				</div>
				
				<div class="form-group">
					<label class=" col-md-3" for="question_theme">2e biblio :</label>
					<div class="col-md-9">
						<?php selectSource($donnees,$reponse, "id_source2", "form-control", "id_source2", false); ?>
					</div>
				</div>
				
				<div class="form-group">
					<label class=" col-md-3" for="question_theme">3e biblio :</label>
					<div class="col-md-9">
						<?php selectSource($donnees,$reponse, "id_source3", "form-control", "id_source3", false); ?>
					</div>
				</div>
				
				<div class="text-center">
				<input type="submit" class="btn btn-primary btn-wide shadow-hvr text-center ripple" value="Soumettre la question">	
				</div>
			</form>
		</div><!--col-->
			
		</div><!--row-->
		</div><!-- container-->		
	</section>

<?php $contenu=ob_get_clean();?>
<?php require 'gabarit.php'; ?>