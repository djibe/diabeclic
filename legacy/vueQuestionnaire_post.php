<?php
session_start();
require_once 'modele/modele.php';
require_once 'controleur/controleur.php';
?>

<?php
$titre = 'Merci pour votre participation pour améliorer le site';
$meta_robots = 'noindex, nofollow';
$meta_description = 'Les questionnaires diabeclic servent à améliorer le contenu en permanence';
$meta_keywords= 'questionnaire, satisfaction, diabeclic';
?>

<?php ob_start();?>
<!--Section QUIZ R-->
    <section id="quiz" class="questionnaire-section">
        <div class="container-fluid">
			<div class="row bandeau-quiz">
			<style>
				.bandeau-quiz{background-color: <?php echo $_SESSION['couleur-theme'];?>;min-height: 20%;color: white;}
				.btn-couleur{background: <?php echo $_SESSION['couleur-theme'];?>;}
				<?php if ($_SESSION['theme']=='sexualite' OR $_SESSION['theme']=='traitements'){echo 'h3.quiz-intitule{color: #2A2A2A;}';}?>
			</style>
				<div class="col-12">
					<h2 class="questionnaire-titre">Merci !!!</h2>
				</div>
			</div><!--row-->
			
			<div class="row questionnaire-row">
				<div class="col-12 col-md-10 col-md-offset-1 col-md-8 col-md-offset-2 col-xl-6 col-xl-offset-3 well margin-top ">
				<h3>
				<?php
				if(!isset($_SESSION['educateur'])){
					//questionnaire patient
					if (empty($_POST['age'])){
						echo '<p>Le questionnaire est incomplet. Merci de le compléter afin de participer à ma thèse.<br>Redirection vers le questionnaire dans 5 secondes</p>';
						header('Refresh: 5;URL=/questionnaire');
					}else{
						$req = $bdd->prepare('INSERT INTO questionnaire_patient(theme, age, sexe, diabete, aspect, acces, materiel, formulation, reponses, longueur, interet, preoccupations, futur, date_questionnaire)
						VALUES(:theme, :age, :sexe, :diabete, :aspect, :acces, :materiel, :formulation, :reponses, :longueur, :interet, :preoccupations, :futur, NOW())') or die(print_r($bdd->errorInfo()));
						$req->execute(array(
						'theme' => htmlspecialchars($_SESSION['theme']),
						'age' => htmlspecialchars($_POST['age']),
						'sexe' => htmlspecialchars($_POST['sexe']),
						'diabete' => htmlspecialchars($_POST['diabete']),
						'aspect' => htmlspecialchars($_POST['aspect']),
						'acces' => htmlspecialchars($_POST['acces']),
						'materiel' => htmlspecialchars($_POST['materiel']),
						'formulation' => htmlspecialchars($_POST['formulation']),
						'reponses' => htmlspecialchars($_POST['reponses']),
						'longueur' => htmlspecialchars($_POST['longueur']),
						'interet' => htmlspecialchars($_POST['interet']),
						'preoccupations' => htmlspecialchars($_POST['preoccupations']),
						'futur' => htmlspecialchars($_POST['futur']),
						)) ;
						
						echo '<p>Le questionnaire a été correctement enregistré !<br>Merci pour votre participation</p>';
						//$_SESSION['questionnaire_fait'] = true;
						$req->closeCursor();
					}
				}else{//questionnaire éducateur
					if (empty($_POST['recommandation'])){
					echo '<p>Le questionnaire est incomplet. Merci de le compléter afin de participer à ma thèse.<br>Redirection vers le questionnaire dans 3 secondes</p>';
					header('Refresh: 5;URL=/questionnaire');
					}
					else{
					$req = $bdd->prepare('INSERT INTO questionnaire_educateur(recommandation, theme, messageoui, messagenon, contact, email, date_questionnaire)
					VALUES(:recommandation, :theme, :messageoui, :messagenon, :contact, :email, NOW())') OR die(print_r($bdd->errorInfo()));
					$req->execute(array(
					'recommandation' => htmlspecialchars($_POST['recommandation']),
					'theme' => htmlspecialchars($_SESSION['theme']),
					'messageoui' => htmlspecialchars($_POST['messageoui']),
					'messagenon' => htmlspecialchars($_POST['messagenon']),
					'contact' => htmlspecialchars($_POST['contact']),
					'email' => htmlspecialchars($_POST['email']),
					));
					
					echo 'Le questionnaire a été correctement enregistré !<br>Merci pour votre participation';
					//$_SESSION['questionnaire_fait'] = true;
					$req->closeCursor();
					}
				}?></h3>
				<p>Les résultats serviront dans un premier temps à une <strong>thèse de médecine générale</strong>.<br>
				Celle-ci cherche à évaluer l'intérêt des patients pour des outils d'<strong>éducation thérapeutique connectés</strong>.</p>
				<p>Si les résultats sont encourageants, le site sera amené à grandir.</p>
				<p>Dans tous les cas nous sommes à votre écoute, n'hésitez pas à utiliser la page Contact pour nous communiquer vos avis ou remarques.</p>
				
				<div class="text-center margin-top">
					<a href="/#quiz" class="btn btn-rose btn-lg shadow-hvr ripple">Lancer un autre quiz</a>
				</div>
				<div class="text-center margin-top">
					<a href="/" class="btn btn-couleur btn-md shadow-hvr ripple">Retourner à l'accueil</a>
				</div>
				</div>
			</div><!--row-->
		</div><!-- container-->
    </section>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>