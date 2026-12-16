<?php
session_start();
include 'controleur/controleur.php';
?>

<?php 
$titre = "Test fiable d'apnée du sommeil avec le questionnaire STOP-BANG";
$meta_robots= 'index, follow';
$meta_description = "Tester le risque d'apnées du sommeil avec le questionnaire STOP BANG qui est le meilleur score prédictif. Il permet de détecter 9 malades sur 10.";
$meta_keywords= 'score,STOP,BANG,questionnaire STOP-BANG,test,fiable,apnée,apnées,sommeil,apnées du sommeil,diabète';
$meta_canonical = 'https://www.diabeclic.com/questionnaire-stop-bang';
$meta_ogimage = 'og-stopbang.png';
$meta_ogwidth = '1200';
$meta_ogheight = '600';
?>

<?php

// Calcul du score STOP-BANG : http://stopbang.ca/translation/pdf/frenchbe.pdf
function scoreSTOPBANG() {
	$score = 0;
	$scoreAlternatif = 0;
	
	if (isset($_POST['checkbox-ronflement'])) {
		$score++;
		$scoreAlternatif++;
	}
	
	if (isset($_POST['checkbox-fatigue'])) {
		$score++;
		$scoreAlternatif++;
	}
	
	if (isset($_POST['checkbox-observation'])) {
		$score++;
		$scoreAlternatif++;
	}
	
	if (isset($_POST['checkbox-hta'])) {
		$score++;
		$scoreAlternatif++;
	}
	
	if (calculerIMC($_POST['poids'], $_POST['taille']) > 35) {
		$score++;
	}
	
	if (isset($_POST['checkbox-age'])) {
		$score++;
	}
	
	if (isset($_POST['checkbox-cou'])) {
		$score++;
	}
	
	if ($_POST['sexe'] === 'Homme'){
		$score++;
	}
	
	if ($score >= 5
		OR ($scoreAlternatif >= 2 AND $_POST['sexe'] === 'Homme')
		OR ($scoreAlternatif >= 2 AND $_SERVER['imc'] > 35)
		OR ($scoreAlternatif >= 2 AND isset($_POST['checkbox-cou'])) )
	{
		return 'eleve';
	}elseif ($score >= 3 AND $score <= 4){
		return 'moyen';
	}else {
		return 'faible';
	}
}
// End of function

function conclusionSTOPBANG() {
	$pubApnees = '<p class="text-muted">Pour en savoir plus sur les apnées du sommeil, vous pouvez consulter notre page consacrée aux apnées (à venir).</p>';
	
	if (isset($_POST['sexe'])){
		switch (scoreSTOPBANG()){
			case 'eleve':
				echo '<div class="d-flex text-danger my-4"><i class="fa fa-5x fa-exclamation-triangle mt-2 mr-4" aria-hidden="true"></i><p class="h3">Votre risque de présenter des apnées du sommeil est élevé !</p></div>
				<hr role="presentation">
				<p class="text-block">Il est impératif que vous en reparliez avec votre médecin afin qu’il vous oriente vers un <strong>centre de médecine du sommeil</strong>. Le diagnostic d’apnées du sommeil est très probable et doit être écarté du fait des complications qu’il peut engendrer.<br>
				<strong>Toutefois, le diagnostic n’est pas certain, seule l’étude de votre sommeil permettra de conclure</strong>.<br>
				En effet, si le questionnaire STOP-BANG permet de dépister 9 personnes sur 10 qui ont des apnées du sommeil <span class="text-muted">(il est très sensible)</span>, 4 personnes sur 10 ayant un score positif au questionnaire ne souffrent pas d’apnées du sommeil en ont réellement <span class="text-muted">(il est peu spécifique)</span>.
				<br>Donc l’hypothèse d’apnées du sommeil doit être écartée chez vous, elle est très probable mais pas certaine. Les complications des apnées du sommeil imposent d’étayer le diagnostic (hypertension artérielle, accidents de la route, altération de la qualité de vie, ...).
				</p>';
				echo $pubApnees;
				break;
			case 'moyen':
				echo '<div class="d-flex text-warning my-4"><i class="fa fa-5x fa-exclamation-circle mt-2 mr-4" aria-hidden="true"></i><p class="h3">Votre risque de présenter des apnées du sommeil est moyen.</p></div>
				<hr role="presentation">
				<p class="text-block">Réévaluez avec votre médecin l’ensemble de vos symptômes afin qu’il puisse vous orienter si besoin vers un centre de médecine du sommeil.<br>
				C\'est important pour votre santé et votre qualité de vie !</p>';
				echo $pubApnees;
				break;
			case 'faible':
				echo '<div class="d-flex text-success my-md-4"><i class="fa fa-5x fa-check-square-o mt-2 mr-4" aria-hidden="true"></i><p class="h3">Votre risque de présenter des apnées du sommeil est faible.</p></div>
				<hr role="presentation">
				<p class="text-block">Néanmoins, vous pouvez souffrir d\'autres troubles du sommeil !<br>
				Si vous avez une fatigue ou une somnolence persistante, consultez votre médecin traitant afin d’identifier et d’explorer d’autres causes de ces symptômes.<br>
				Vous pourrez ensemble évaluer l\'opportunité de consulter un médecin du sommeil</p>';
				echo $pubApnees;
				break;
			default:
				echo '<p class="h3 text-warning">Erreur dans le calcul, veuillez recommencer</p>';
		}
	}
}
?>

<?php ob_start();?>
<section class="bg-gris" id="findrisc">
	<header class="bg-primary bandeau">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<h1>Connaître mon risque de faire des apnées du sommeil avec STOP BANG</h1>
					<h2>Le <strong>questionnaire STOP-BANG</strong> permet de savoir si vous êtes à risque d'avoir des <strong> apnées pendant votre sommeil</strong>.</h2>
					<h3 class="lead">Il s'agit du score le plus efficace pour dépister les personnes à risque d'apnée du sommeil en seulement 8 questions.</h3>
					<p class="text-muted font-weight-normal text-small">Dernière mise à jour le <time datetime="2020-12-09">9 décembre 2020</time> par JB.</p>
				</div>
			</div>
		</div>
	</header>
	
	<div class="container">
		<div class="row d-flex justify-content-center">
		<div class="col-lg-10 col-xl-8">
			<?php if ( isset($_POST['sexe']) ){
				echo '<div class="card card-body card-over-top shadow-lg animated fadeInUp">';
				conclusionSTOPBANG();
				echo '</div>';
				echo '
				<div class="container-fluid mb-lg-4">
				<div class="row">
					<div class="col-12">
						<p class="text-muted">À lire égalemment</p>
					</div>
					<div class="col-sm d-flex">
						<div class="card card-body flex-fill">
							<h4 class="card-title text-primary">Questionnaire IPAQ</h4>
							<p class="card-text">Automesure du niveau d\'activité physique.</p>
							<a href="/activite-physique-ipaq" class="stretched-link"></a>
						</div>
					</div>
					<div class="col-sm d-flex">
						<div class="card card-body flex-fill">
							<h4 class="card-title text-primary">Score Findrisc</h4>
							<div><p class="card-text">Automesure du risque de survenue de diabète.</p>
							<a href="/findrisc" class="stretched-link"></a></div>
						</div>
					</div>
					<div class="col-sm d-flex">
						<div class="card card-body flex-fill">
							<h4 class="card-title text-primary">Suivi du diabète</h4>
							<p class="card-text">Plan personnalisé de soins pour la personne diabétique.</p>
							<a href="/suivi-du-diabete" class="stretched-link"></a>
						</div>
					</div>
				</div>
			</div>';
				}
			?>
			<div class="card
				<?php if (!isset($_POST['sexe'])){echo 'card-over-top';}?>
				">
				
				<div class="card-body">
					<?php if (isset($_POST['sexe'])){
					echo '<h4 class="text-secondary mb-5">Remplir un nouveau questionnaire STOP-BANG</h4>';
					}?>
					<form method="post" id="form-stopbang">
						<div class="row">							
							<div class="col-sm">
								<p class="font-weight-bold">1) Vous êtes&nbsp;?</p>
							</div>
							<div class="col-sm d-flex justify-content-center">
								<div class="btn-group btn-group-toggle" data-toggle="buttons">
									<label class="btn btn-primary waves-attach"><input type="radio" name="sexe" value="Homme" id="sexem" required aria-label="Homme"><i class="fa fa-male fa-3x" aria-hidden="true" data-toggle="tooltip" title="Homme"></i></label>
									<label class="btn btn-primary waves-attach"><input type="radio" name="sexe" value="Femme" id="sexef" aria-label="Femme"><i class="fa fa-female fa-3x" aria-hidden="true" data-toggle="tooltip" title="Femme"></i></label>
								</div>
							</div>
						</div>	
						<hr role="presentation">
						<div class="row">
							<div class="col-sm">
								<p class="font-weight-bold">2) Vous avez 50 ans ou plus&nbsp;?</p>
							</div>
							<div class="col-sm d-flex justify-content-center">
								<input type="checkbox" name="checkbox-age" data-toggle="switch" data-on-color="primary" data-on-text="OUI" data-off-text="NON" aria-label="Âge">
							</div>
						</div>
						<hr role="presentation">
						<div class="row">
							<div class="col-sm">
								<p><span class="font-weight-bold">3) Ronflez</span>-vous <span class="font-weight-bold">fort</span>&nbsp;?</p>
								<p class="font-weight-light text-small">Suffisamment fort pour qu'on vous entende à travers une porte fermée
								ou que votre partenaire vous donne des coups de coude parce que vous ronflez la nuit.</p>
							</div>
							<div class="col-sm d-flex justify-content-center">
								<input type="checkbox" name="checkbox-ronflement" data-toggle="switch" data-on-color="primary" data-on-text="OUI" data-off-text="NON" aria-label="Ronflement">
							</div>
						</div>
						<hr role="presentation">
						<div class="row">
							<div class="col-sm">
								<p><span class="font-weight-bold">4)</span> Vous sentez-vous souvent <span class="font-weight-bold">fatigué<span class="text-feminin d-none">e</span>, épuisé<span class="text-feminin d-none">e</span> ou somnolent<span class="text-feminin d-none">e</span></span> pendant la journée&nbsp;?</p>
								<p class="font-weight-light text-small">Comme par exemple s'endormir au volant.</p>
							</div>
							<div class="col-sm d-flex justify-content-center">
								<input name="checkbox-fatigue" type="checkbox" data-toggle="switch" data-on-color="primary" data-on-text="OUI" data-off-text="NON" aria-label="Fatigué">
							</div>
						</div>
						<hr role="presentation">
						<div class="row">
							<div class="col-sm">
								<p>5) Quelqu'un a-t-il <span class="font-weight-bold">observé</span> que vous <span class="font-weight-bold">arrêtiez de respirer</span> ou que vous <span class="font-weight-bold">vous étouffiez/suffoquiez</span> pendant votre sommeil&nbsp;?</p>
							</div>
							<div class="col-sm d-flex justify-content-center">
								<input name="checkbox-observation" type="checkbox" data-toggle="switch" data-on-color="primary" data-on-text="OUI" data-off-text="NON" aria-label="Pauses respiratoires">
							</div>
						</div>
						<hr role="presentation">
						<div class="row">
							<div class="col-sm">
								<p>6) Êtes-vous atteint<span class="text-feminin d-none">e</span> d'<span class="font-weight-bold">hypertension artérielle</span> ou êtes-vous traité<span class="text-feminin d-none">e</span> pour ce problème&nbsp;?</p>
							</div>
							<div class="col-sm d-flex justify-content-center">
								<input name="checkbox-hta" type="checkbox" data-toggle="switch" data-on-color="primary" data-on-text="OUI" data-off-text="NON" aria-label="Hypertension artérielle">
							</div>
						</div>
						<hr role="presentation">
						<div class="form-group">
							<p class="font-weight-bold">7) Morphologie</p>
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
						<div class="row">
							<div class="col-sm">
								<p class="">8) Votre <span class="font-weight-bold">tour de cou</span> est-il supérieur ou égal à <span id="cou-taille">43</span> cm&nbsp;?</p>
								<p class="font-weight-light text-small text-muted">Mesuré au niveau de la pomme d'Adam, en centimètres.</p>
							</div>
							<div class="col-sm d-flex justify-content-center">
								<input name="checkbox-cou" type="checkbox" data-toggle="switch" data-on-color="primary" data-on-text="OUI" data-off-text="NON" aria-label="Tour de cou">
							</div>
						</div>
						<div class="text-center mt-3 my-lg-5">
							<button type="submit" class="btn btn-primary btn-lg shadow-hvr" id="envoyer" aria-label="Connaître mon score">
								<i class="fa fa-cog fa-lg mr-2" aria-hidden="true"></i>Connaître mon score
							</button>
						</div>
					</form>
				</div>
			</div>
			<div class="card card-body">
				<p class="lead">Pourquoi STOP-BANG ?</p>
				<p>STOP-BANG est l'acronyme (anglais) de <span lang="en">Snoring - Tired - Observed - Pressure - BMI - Age - Neck size - Gender</span>, toutes les questions auxquelles vous venez de répondre.</p>
				<hr role="presentation">
				<h4 class="lead mt-0">Bibliographie des tests du sommeil</h4>
				<ol class="text-small">
					<li class="mb-1"><a href="http://www.stopbang.ca/" hreflang="en-us" target="_blank" rel="nofollow noopener">Le site officiel de recherche sur le questionnaire STOP-BANG</a></li>
					<li class="mb-1"><a href="http://www.stopbang.ca/translation/pdf/frenchbe.pdf" target="_blank" rel="nofollow noopener">Questionnaire STOP-BANG mis à jour officiel en version française</a></li>
					<li class="mb-1" lang="en-us">Adapté de Chung F et al. Anesthesiology 2008; 108:812-21, Chung F et al Br J Anaesth 2012; 108:768–75, Chung F et al  J Clin Sleep Med Sept 2014</li>
					<li class="mb-1"><a href="https://ieeexplore.ieee.org/document/8331635" target="_blank" rel="nofollow noopener">Behar JA et al. Sleep Questionnaires in Screening for Obstructive Sleep Apnea</a></li>
					<li class="mb-1"><a href="https://www.ncbi.nlm.nih.gov/pmc/articles/PMC5971053/" hreflang="en-us" target="_blank" rel="nofollow noopener">Amra B et al. Screening Questionnaires for Obstructive Sleep Apnea: An Updated Systematic Review. Oman Med J. mai 2018;33(3):184-92.</a></li>
					<li><a href="https://linkinghub.elsevier.com/retrieve/pii/S1087079216301277" hreflang="en-us" target="_blank" rel="nofollow noopener">Chiu H-Y et al. Diagnostic accuracy of the Berlin questionnaire, STOP-BANG, STOP, and Epworth sleepiness scale in detecting obstructive sleep apnea: A bivariate meta-analysis. Sleep Med Rev. déc 2017;36:57-70.</a></li>
				</ol>
			</div>
		</div>
		</div><!--row-->
	</div>
</section>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js"></script>
<script>
$(function() {
	// Affiche un texte adapté selon le sexe
  $('[name="sexe"]').on('change', function() {
	  if ($(this).val() === 'Homme'){$('.text-feminin').addClass('d-none');$('#cou-taille').text('43');}
	  else {$('.text-feminin').removeClass('d-none');$('#cou-taille').text('41');}
  });
	
	// Initialise les Switchs
	$('[data-toggle="switch"]').bootstrapSwitch();
	$('#poids').TouchSpin({postfix: 'kg',min: 10,max: 200,//postfix_extraclass: 'bg-primary',
		buttondown_class: "btn btn-secondary",buttonup_class: "btn btn-secondary"
    });
	$('#taille').TouchSpin({postfix:'cm',min:40,max: 250,buttondown_class: "btn btn-secondary",buttonup_class: "btn btn-secondary"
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
      "@id": "https://www.diabeclic.com/questionnaire-stop-bang",
      "name": "STOP BANG: test fiable du risque d'apnée du sommeil"
    }
  }]
}
</script>
<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>