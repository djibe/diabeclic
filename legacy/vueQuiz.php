<?php 
session_start();
require_once 'theme.inc.php';
require_once 'modele/modele.php';
require_once 'controleur/controleur.php';

if(isset($_POST['profil'])){
	$_SESSION['profil'] = htmlspecialchars($_POST['profil']);
}else{
	unset ($_SESSION['profil']);
}

//pour alimentation, mets question obésité ou non
if ($_SESSION['theme'] === 'alimentation'){
	if(!isset($_SESSION['imc'])){
		if(isset($_POST['poids']) AND isset($_POST['taille']))
		{
			calculImc(htmlspecialchars($_POST['poids']),htmlspecialchars($_POST['taille']));
			$_SESSION['imc'] = $imc;
			if($_SESSION['imc'] >= 30){
				$_SESSION['profil'] = 'obesite';
			}else{
				$_SESSION['profil'] = false;
			}
		}
	}else{
		if($_SESSION['imc'] >= 30){
				$_SESSION['profil'] = 'obesite';
			}else{
				$_SESSION['profil'] = false;
		}
	}
}

//META SONT SITUEES PLUS BAS
?>

<?php
$requete = 'SELECT id_question, theme, intitule, correction, vf, bonne_reponse, compteur, compteur_bonne_reponse, profil, date_modification,
					sources1.source_nom as source_nom1, sources1.source_http as source_http1, 
					sources2.source_nom as source_nom2, sources2.source_http as source_http2,
					sources3.source_nom as source_nom3, sources3.source_http as source_http3
					FROM questions
					LEFT JOIN sources as sources1 ON questions.id_source1=sources1.id_source
					LEFT JOIN sources as sources2 ON questions.id_source2=sources2.id_source
					LEFT JOIN sources as sources3 ON questions.id_source3=sources3.id_source 
					';

if($_SESSION['theme'] != 'random'){					
	$requete .= " WHERE theme = :session_theme ";
}else{
	$requete .= " AND profil = '' ";
}

if(isset($_SESSION['profil'])){
	$requete .= " AND ( profil = '" .$_SESSION['profil']. "' OR profil = '')";
}	

if(isset($_SESSION['questions_faites']) AND count($_SESSION['questions_faites']) > 0){
	$questions_faites = implode(", ", $_SESSION['questions_faites']);
	$requete .= ' AND NOT id_question in (' .$questions_faites. ')';
}

$requete .= ' ORDER BY RAND() LIMIT 0,1';
$reponse = $bdd->prepare($requete);
$reponse->execute(array(
':session_theme' => $_SESSION['theme']
));

$nbrReponse = 0;
while ($donnees = $reponse->fetch())
	{
		$nbrReponse = 1;
		$_SESSION['id_question'] = $donnees['id_question'];
		$_SESSION['questions_faites'][] = $donnees['id_question']; //enregistre question comme faite
		$_SESSION['intitule'] = $donnees['intitule'];
		$_SESSION['correction'] = $donnees['correction'];
		$_SESSION['vf'] = $donnees['vf'];
		$_SESSION['bonne_reponse'] = $donnees['bonne_reponse'];
		$_SESSION['compteur'] = $donnees['compteur'];
		$_SESSION['compteur_bonne_reponse'] = $donnees['compteur_bonne_reponse'];
		$_SESSION['source_nom1'] = $donnees['source_nom1'];
		$_SESSION['source_http1'] = $donnees['source_http1'];
		$_SESSION['source_nom2'] = $donnees['source_nom2'];
		$_SESSION['source_http2'] = $donnees['source_http2'];
		$_SESSION['source_nom3'] = $donnees['source_nom3'];
		$_SESSION['source_http3'] = $donnees['source_http3'];
		$_SESSION['date_modification'] = $donnees['date_modification'];
	}
$reponse->closeCursor();

if ($nbrReponse == 0){
	$requete = 'SELECT id_question, theme, intitule, correction, vf, bonne_reponse, compteur, compteur_bonne_reponse, profil, date_modification,
					sources1.source_nom as source_nom1, sources1.source_http as source_http1, 
					sources2.source_nom as source_nom2, sources2.source_http as source_http2,
					sources3.source_nom as source_nom3, sources3.source_http as source_http3
					FROM questions
					LEFT JOIN sources as sources1 ON questions.id_source1=sources1.id_source
					LEFT JOIN sources as sources2 ON questions.id_source2=sources2.id_source
					LEFT JOIN sources as sources3 ON questions.id_source3=sources3.id_source 
					WHERE theme = :session_theme';

	if(isset($_SESSION['profil'])){
		$requete .= ' AND profil = ' .$_SESSION['profil'];
	}	
	
	$requete .= ' ORDER BY RAND()
					LIMIT 0,1';

	$reponse = $bdd->prepare($requete);
	$reponse->execute(array(
	':session_theme' => $_SESSION['theme']
	));

	$nbrReponse = 0;
	while ($donnees = $reponse->fetch())
		{
			$nbrReponse = 1;
			$_SESSION['id_question'] = $donnees['id_question'];
			$_SESSION['questions_faites'][] = $donnees['id_question']; //enregistre question comme faite
			$_SESSION['intitule'] = $donnees['intitule'];
			$_SESSION['correction'] = $donnees['correction'];
			$_SESSION['vf'] = $donnees['vf'];
			$_SESSION['bonne_reponse'] = $donnees['bonne_reponse'];
			$_SESSION['compteur'] = $donnees['compteur'];
			$_SESSION['compteur_bonne_reponse'] = $donnees['compteur_bonne_reponse'];
			$_SESSION['source_nom1'] = $donnees['source_nom1'];
			$_SESSION['source_http1'] = $donnees['source_http1'];
			$_SESSION['source_nom2'] = $donnees['source_nom2'];
			$_SESSION['source_http2'] = $donnees['source_http2'];
			$_SESSION['source_nom3'] = $donnees['source_nom3'];
			$_SESSION['source_http3'] = $donnees['source_http3'];
			$_SESSION['date_modification'] = $donnees['date_modification'];
		}
	$reponse->closeCursor();
}
?>

<?php
$titre = 'Les quiz diabète, recommandations médicales pour '.$_SESSION['titre'];
$meta_robots = 'noindex, follow';
$meta_description = mb_strimwidth($_SESSION['intitule'], 0, 162, "...");
$meta_keywords = 'diabeclic, quiz, diabète, question, réponse';
?>

<?php ob_start();?>
<!--Section QUIZ Q-->
    <section class="container-fluid main">
			<div class="row justify-content-center bandeau bg-<?php echo $_SESSION['theme'];?>">
				<div class="col-lg-3 col-xl-2 d-flex flex-column justify-content-center align-items-center">
					<p class="quiz-compteur"><?php compteurQuiz();?><p>
						
					<i class="fa-stack fa-3x hvr-grow d-none d-lg-inline-block">
						<i class="fa fa-circle fa-stack-2x icon-background"></i>
						<i class="fa <?php echo $_SESSION['icone-theme'];?> fa-stack-1x text-<?php echo $_SESSION['theme'];?>"></i>
					</i>
				</div>
				
				<div class="col-lg-9 col-xl-6">
					<h1 class="text-intitule"><?php echo $_SESSION['intitule'];?></h1><!--SECTION H1-->
				</div>
			</div><!--bandeau-->
			
			<div class="row justify-content-center">
				<div class="col-md-9 col-lg-7 col-xl-5">
					<div class="card card-body card-over-top">
						<form method="post" action="/reponse"><!--  -->

								<p class="lead font-weight-normal">Votre réponse</p>
								
								<div class="container-fluid mt-4">
									<div class="row">
									<div class="col-auto mx-auto">
									<div class="form-group">
										<div class="custom-control custom-radio">
										  <input type="radio" name="radioreponse" id="vrai" value="1" class="custom-control-input" required>
										  <label class="custom-control-label" for="vrai">Vrai</label>
										</div>
									</div>
									<div class="form-group">
										<div class="custom-control custom-radio">
										  <input type="radio" name="radioreponse" id="faux" value="0" class="custom-control-input">
										  <label class="custom-control-label" for="faux">Faux</label>
										</div>
									</div>
									<div class="form-group">
										<div class="custom-control custom-radio">
										  <input type="radio" name="radioreponse" id="nesaispas" value="2" class="custom-control-input">
										  <label class="custom-control-label" for="nesaispas">Je ne sais pas</label>
										</div>
									</div>
									</div>
									</div>
								</div>
								
								<div class="d-flex justify-content-center mt-4">
									<input type="submit" class="btn btn-primary btn-lg shadow-hvr ripple" id="envoyer" value="Voir la réponse">
								</div>
						</form>
					</div>
				</div>
			</div>
    </section>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>