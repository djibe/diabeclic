	<?php
session_start();
require_once 'controleur/controleur.php';
?>

<?php 
$titre = 'Calculer son risque de diabète avec le score FINDRISC';
$meta_robots= 'index, follow';
$meta_description = "Le score FINDRISC est recommandé pour dépister les personnes à risque de diabète de type 2 (Finnish Diabetes Risk Score ou Findrisk).";
$meta_keywords= 'findrisc, findrisk, finnish, association, diabete, risc, score, risque, diabète';
$meta_canonical = 'https://www.diabeclic.com/findrisc';
//$css= 'findrisc';
?>
<!-- IDf 2017 - Recommandations for managing diabetes. Test + > diagnostic bio. Neg > findrisc/3. Si prediabete > GAJ 1/an + lifestyle 5-7% + physical 150min + ETP/simple adive
control food portions, avoid snacking, soda, sugar, portions imposées : (https://www.hsph.harvard.edu/nutritionsource/healthy-eating-
plate/ +  (http://www.whyiexercise.com/cooper-test.html
500-600 Kcal/j
-->
<?php ob_start();?>
<article class="bg-gris" id="findrisc">
	<header class="bg-primary bandeau">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<h1>Calculer mon risque de diabète à 10 ans avec Findrisc</h1>
					<h2>Le score <strong>Findrisc</strong> (ou Findrisk), vous permet de calculer votre <strong>risque de développer un diabète</strong> (de type 2) au cours des 10 prochaines années.</h2>
					<p class="text-muted">Dernière mise à jour le <time datetime="2020-11-16">16 novembre 2020</time> par JB</p>
				</div>
			</div>
		</div>
	</header>
	
	<div class="container">
		<div class="row">
			<div class="col-lg-10 col-xl-8 mx-auto">
		
			<?php if (!isset($_POST['sexe'])){
			echo '
				<header class="card card-body card-over-top mb-2">
					<h3 class="lead">Le score Findrisc a été établi par l\'Association Finlandaise du Diabète <span lang="en" class="font-weight-light text-muted">(FInnish Diabetes RIsk SCore)</span>.</h3>
					<p class="lead">Il s\'agit du score le mieux validé *. Son utilisation est recommandée par la <a href="//www.has-sante.fr/portail/jcms/c_2012494/fr/prevention-et-depistage-du-diabete-de-type-2-et-des-maladies-liees-au-diabete" target="_blank" rel="nofollow noopener">Haute Autorité de Santé</a> pour repérer les sujets à risque de diabète.</p>
					<p>C\'est pourquoi DiabeClic vous propose gratuitement de <strong>calculer votre risque de diabète</strong> en répondant à 9 questions.</p>
					<hr>
					<p class="text-muted">* avec 85% de précision, il est aussi recommandé la Société Européenne de Cardiologie et la Fédération Internationale du Diabète</small>
				</header>
					';}?>
				
			<section class="card mb-2 <?php if ( isset($_POST['sexe']) ){echo 'card-over-top';}?> ">
				<?php if (isset($_POST['sexe'])) { echo'<p class="card-header lead">Vos résultats</p>';}?>
				
				<div class="card-body">
				<?php if (isset($_POST['sexe']))
						{
							//calcule points selon IMC
							$imc = calculerIMC($_POST['poids'],$_POST['taille']);
							
							if ($imc < 25){
								$imc_points = 0;
							}elseif ($imc >= 25 and $imc <= 30){
								$imc_points = 1;
							}elseif ($imc >= 30){
								$imc_points = 3;
							}
							
							//score final
							$score = $_POST['age'] + $imc_points + $_POST['tourtaille'] + $_POST['activite'] + $_POST['fruits'] + $_POST['HTA'] + $_POST['prediabete'] + $_POST['ATCD'];
							
							//affichage
							if ($score < 7){
								echo '<p>Votre score est de '.$score.' points. Votre risque de développer un diabète de type 2 durant les 10 prochaines années est <strong>minime</strong> (1 %).<br>
								Dans votre cas, aucune mesure spécifique n\'est nécessaire en-dehors de la poursuite d\'une alimentation équilibrée et de la pratique quotidienne d\'au-moins 30 minutes d\'activité physique.<br></p>' ;
							}elseif ($score >= 7 and $score < 12){
								echo '<p>Votre score est de '.$score.' points. Votre risque de développer un diabète de type 2 durant les 10 prochaines années est <strong>peu élevé</strong> (4 %, soit 1 chance sur 25).<br>
								Certaines mesures pourraient être bénéfiques et réduire ce sur-risque:<br></p>' ;
							}elseif ($score >= 12 and $score < 15){
								echo '<p>Votre score est de '.$score.' points. Votre risque de développer un diabète de type 2 durant les 10 prochaines années est <strong>modéré</strong> (17 %, soit 1 risque sur 6).<br>
								Il est important de mettre en place des modifications du style de vie afin d\'éviter la survenue d\'un diabète.</p>
								<br>' ;
							}elseif ($score >= 15 and $score <= 20){
								echo '<p>Votre score est de '.$score.' points. Votre risque de développer un diabète de type 2 durant les 10 prochaines années est <strong>élevé</strong> (33 %, soit 1 risque sur 3).<br>
								Une sous-estimation de la situation peut avoir des conséquences graves. Il est nécessaire de prendre rendez-vous avec votre médecin afin d\'en reparler. Il vous prescrira uncontrôle de votre glycémie à jeun afin de déterminer si vous souffrez d’un diabète asymptomatique.</p>
								<br>' ;
							}elseif ($score >= 20){
								echo '<p>Votre score est de '.$score.' points. Votre risque de développer un diabète de type 2 durant les 10 prochaines années est <strong>très élevé</strong> (50 %, soit 1 risque sur 2).<br>
								Le risque est très grand. Vous devriez consulter votre médecin rapidement afin de vérifier que le diabète n\'est pas silencieux pour l\'instant. Des modifications du style de vie sont nécessaires pour éviter les complications du diabète';
							}
							
							echo '<p>Vous ne pouvez rien faire concernant votre âge ni votre prédisposition génétique. Cependant, pour tous les autres facteurs de risque comme le surpoids, l’obésité, la sédentarité, vos habitudes alimentaires
							ou le tabagisme, là, vous pouvez réagir. Vos choix de vie peuvent totalement prévenir cette maladie ou tout au moins retarder son développement jusqu’à un âge beaucoup plus avancé.</p>
							<p>Si des membres de votre famille ont un diabète, évitez de prendre du poids au cours des années. Le surpoids et l\'obésité augmentent considérablement le risque, alors qu’un exercice physique régulier le
							diminue. Réfléchissez aussi à votre	alimentation : mangez quotidiennement beaucoup de produits riches en céréales ainsi que des légumes. Supprimez les matières grasses dures et privilégiez les
							huiles végétales (colza, noix, olive).</p>
							<ul>
								<li>Perdre 5 à 10 % de poids si vous êtes obèse</li>
								<li>Bougez au-moins 30 minutes par jour (marche rapide, gym, yoga).<br>Il est prouvé que la pratique de 30 minutes de marche rapide, 5 jours par semaine, réduit le risque de diabète de 30% (HAS 2014)</li>
								<li>Les lipides/graisses devraient représenter moins de 30 % de vos apports énergétiques</li>
								<li>Limitez les acides gras saturés (charcuterie, beurre) à moins de 10 % de vos apports énergétiques quotidiens</li>
								<li>Consommez au-moins 30 grammes de légumes, fruits et produits complets par jours (pour les fibres).</li>
							</ul>
							<p>Les quiz diabeClic sont là pour vous permettre d\'adopter un mode de vie plus sain. Ces changements ont des bénéfices prouvés sur leur capacité à repousser la survenue d\'un diabète ou à mieux le contrôler.</p>
							' ;
						}
						else{
							echo 'Complétez le questionnaire Findrisc ci-dessous pour connaître votre score';
						}
				?>
				</div>
			</section>
			<section class="card my-2">
				<?php if (isset($_POST['sexe'])){
					echo '<p class="card-header lead">Réaliser un nouveau questionnaire</p>';
				}?>
				<div class="card-body">
					<form method="post" id="form-findrisk">
						<div class="form-group">
							<label class="font-weight-bold">1) Êtes-vous&nbsp;?</label>
							<div class="btn-group btn-group-toggle" data-toggle="buttons">
								<label class="btn btn-lg btn-primary"><input type="radio" name="sexe" value="sexem" id="homme" required aria-label="Homme"><i class="fa fa-male fa-3x" aria-hidden="true" data-toggle="tooltip" title="Homme"></i></label>
								<label class="btn btn-lg btn-primary"><input type="radio" name="sexe" value="sexef" id="femme" aria-label="Femme"><i class="fa fa-female fa-3x" aria-hidden="true" data-toggle="tooltip" title="Femme"></i></label>
							</div>
						</div>
						<hr role="presentation">
						<div class="form-group">
							<label class="font-weight-bold">2) Quel âge avez-vous&nbsp;?</label>
							<div class="btn-group btn-group-toggle" data-toggle="buttons">
								<label class="btn btn-primary"><input type="radio" name="age" value="0" id="moins45" required>&lt; 45 ans</label>
								<label class="btn btn-primary"><input type="radio" name="age" value="2" id="medium45-54">45-54 ans</label>
								<label class="btn btn-primary"><input type="radio" name="age" value="3" id="medium55-64">55-63 ans</label>
								<label class="btn btn-primary"><input type="radio" name="age" value="4" id="plus64">64+ ans</label>
							</div>
						</div>
						<hr role="presentation">
						<div class="form-group">
							<label class="font-weight-bold">3) Morphologie</label>		
							<div class="form-group row align-items-center">
								<label class="col-md-3">Votre poids :</label>
								<div class="col-md-5">
									<input type="text" name="poids" id="poids" class="form-control" value="<?php remplissagePoids();?>" required aria-label="Poids">
								</div>
							</div>
							<div class="form-group row align-items-center">
								<label class="col-md-3">Votre taille :</label>
								<div class="col-md-5">
									<input type="text" name="taille" id="taille" class="form-control" value="<?php remplissageTaille();?>" required aria-label="Taille">
								</div>
							</div>
						</div>
						<hr role="presentation">
						<div class="form-group">
							<label class="font-weight-bold">4) Votre tour de taille au niveau du nombril (en centimètres)</label> 
							<div class="btn-group btn-group-toggle" data-toggle="buttons">
								<label class="btn btn-primary"><input type="radio" name="tourtaille" value="0" id="moins94" required><span id="span_moins94">&lt; 94 cm</span></label>
							   <label class="btn btn-primary"><input type="radio" name="tourtaille" value="3" id="medium94102" ><span id="span_medium94102">94 - 102 cm</span></label>
							   <label class="btn btn-primary"><input type="radio" name="tourtaille" value="4" id="plus102" ><span id="span_plus102">&gt; 102 cm</span></label>
							</div>
						</div>
						<hr role="presentation">		
						<div class="form-group">
							<label class="font-weight-bold">5) Effectuez-vous au moins 30 minutes d’activité physique par jour&nbsp;?</label>
							<div class="btn-group btn-group-toggle" data-toggle="buttons">
								<label class="btn btn-primary"><input type="radio" name="activite" value="2" id="activitenon" required>Non</label>
							   <label class="btn btn-primary"><input type="radio" name="activite" value="0" id="activiteoui">Oui</label>
							</div>
						</div>
						<hr role="presentation">
						<div class="form-group">
							<label class="font-weight-bold">6) À quelle fréquence mangez-vous des fruits, des légumes ou du pain noir (pain de seigle ou pain complet)&nbsp;?</label> 
							<div class="btn-group btn-group-toggle" data-toggle="buttons">
							   <label class="btn btn-primary"><input type="radio" name="fruits" value="0" id="fruitquotidien" required>Chaque jour</label>
							   <label class="btn btn-primary"><input type="radio" name="fruits" value="1" id="fruitnon" >Moins souvent</label>
							</div>
						</div>
						<hr role="presentation">		
						<div class="form-group">
							<label class="font-weight-bold">7) Avez-vous déjà pris des médicaments contre l'hypertension artérielle&nbsp;?</label> 
							<div class="btn-group btn-group-toggle" data-toggle="buttons">
							   <label class="btn btn-primary "><input type="radio" name="HTA" value="0" id="HTAnon" required>Non</label>
							   <label class="btn btn-primary "><input type="radio" name="HTA" value="2" id="HTAoui" >Oui</label>
							</div>
						</div>
						<hr role="presentation">		
						<div class="form-group">
							<label class="font-weight-bold">8) Avez-vous déjà eu des prises de sang avec une glycémie à jeun supérieure à 1,10&nbsp;g/L&nbsp;?</label> 
							<div class="btn-group btn-group-toggle" data-toggle="buttons">
							   <label class="btn btn-primary"><input type="radio" name="prediabete" value="0" id="prediabetenon" required>Non</label>
							   <label class="btn btn-primary"><input type="radio" name="prediabete" value="5" id="prediabeteoui">Oui</label>
							</div>
						</div>
						<hr role="presentation">		
						<div class="form-group">
							<label class="font-weight-bold">9) Y'a-t-il déjà eu des cas de diabète dans votre famille (type 1 ou 2)&nbsp;?</label>
							<div class="custom-control custom-radio d-flex">
							  <input type="radio" class="custom-control-input" name="ATCD" value="0" id="ATCDnon" required>
							  <label class="custom-control-label flex-fill" for="ATCDnon">Non</label>
							</div>
							<div class="custom-control custom-radio d-flex">
							  <input type="radio" class="custom-control-input" name="ATCD" value="3" id="ATCDoui">
							  <label class="custom-control-label flex-fill" for="ATCDoui">Oui : grand-parent, tante/oncle ou cousin(e) (ne pas inclure le père, la mère, sœur, frère ou enfant)</label>
							</div>
							<div class="custom-control custom-radio d-flex">
							  <input type="radio" class="custom-control-input" name="ATCD" value="5" id="ATCDoui+">
							  <label class="custom-control-label flex-fill" for="ATCDoui+">Oui : père, mère, frère, sœur ou votre propre enfant</label>
							</div>
						</div>
							
							<div class="text-center">
								<button type="submit" class="btn btn-primary btn-lg shadow-hvr ripple" id="envoyer"><i class="fa fa-cog fa-lg mr-2" aria-hidden="true"></i>Connaître mon score</button>
							</div>
					</form>
				</div>
			</section>
			</div>
		</div><!--row-->
	</div>
</article>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js"></script>
<script>
$(function() {
  $('#homme').on('change', function() {
	  if ( $(this).is(':checked') && $(this).val() === 'sexem' ){
		$('#span_moins94').html('&lt; 94 cm');
		$('#span_medium94102').html('94 - 102 cm');
		$('#span_plus102').html('&gt; 102 cm');
	  }
  });
   $('#femme').on('change', function() {
	  if ( $(this).is(':checked') && $(this).val() === 'sexef' ){
		$('#span_moins94').html('&lt; 80 cm');
		$('#span_medium94102').html('80 - 88 cm');
		$('#span_plus102').html('&gt; 88 cm');
	  }
	});
	
	$('[data-toggle="switch"]').bootstrapSwitch();
	$('#poids').TouchSpin({
        postfix: 'kg',
		min: 10,
		max: 200,
		//postfix_extraclass: 'bg-primary',
		buttondown_class: "btn btn-secondary",
        buttonup_class: "btn btn-secondary"
    });
	$('#taille').TouchSpin({
        postfix: 'cm',
		min: 40,
		max: 250,
		buttondown_class: "btn btn-secondary",
        buttonup_class: "btn btn-secondary"
    });
});
</script>
<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
  {
    "@type": "ListItem",
    "position": 1,
    "item": {
	  "@type": "WebSite",
      "@id": "https://www.diabeclic.com#outils",
      "name": "Les outils du diabète",
	  "image": "https://www.diabeclic.com/img/android-chrome-512x512.png"
    }
  },{
    "@type": "ListItem",
    "position": 2,
    "item": {
	  "@type": "WebPage",
      "@id": "https://www.diabeclic.com/findrisc",
      "name": "Calculer mon risque de diabète à 10 ans"
    }
  }]
}
{	"@context": "http://schema.org",
	"@type": "Article",
	"headline": "Calculer mon risque de diabète à 10 ans",
	"mainEntityOfPage": "True",
	"articleSection": "Outils",
	"author": "JB",
	"publisher": {
		"@type": "Organization",
		"name": "DiabeClic",
		"logo": {
			"@type": "imageObject",
			"url": "https://www.diabeclic.com/img/android-chrome-192x192.png"
		}
	},
	"about": "risque de diabète Findrisk",
	"inLanguage": "fr",
	"keywords": "calculer risque diabète 10 ans",
	"url": "https://www.diabeclic.com/findrisc",
	"datePublished": "2017-02-07",
	"dateCreated": "2017-02-07",
	"dateModified": "2019-03-20",
	"articleBody": "Le score Findrisc (ou Findrisk), vous permet de calculer votre risque de développer un diabète (de type 2) au cours des 10 prochaines années. Le score Findrisc a été établi par l'Association Finlandaise du Diabète (FInnish Diabetes RIsk SCore). Il s'agit du score le mieux validé *. Son utilisation est recommandée par la Haute Autorité de Santé pour repérer les sujets à risque de diabète. C'est pourquoi DiabeClic vous propose gratuitement de calculer votre risque de diabète en répondant à 9 questions.",
	"image": {
		"@type": "imageObject",
		"url": "https://www.diabeclic.com/img/activite-physique-small-min.jpg",
		"height": "533",
		"width": "800"
	}
}
</script>
</script>
<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>