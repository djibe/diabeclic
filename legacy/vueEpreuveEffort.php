<?php
session_start();
include 'controleur/controleur.php';
?>

<?php 
$titre = "Epreuve effort";
$meta_robots= 'index, follow';
$meta_description = "Descr";
$meta_keywords= '';
$meta_canonical = 'https://www.diabeclic.com/XXX';
$meta_ogimage = 'og-stopbang.png';
$meta_ogwidth = '1200';
$meta_ogheight = '600';
?>

<?php ob_start();?>
<section class="" id="epreuveEffort">
	<header class="bg-primary bandeau pb-3">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<h1>Indications à l'épreuve d'effort en&nbsp;2019</h1>
					<h2>Présentation des <strong>recommandations 2018</strong> de cardiologie de la <abbr data-toggle="tooltip"
							title="Société Française de Cardiologie">SFC</abbr> pour réaliser une épreuve d'effort (ou test d'effort).
					</h2>
					<p class="text-muted font-weight-normal text-small">Dernière mise à jour le <time datetime="2019-04-26">26
							avril 2019</time> par JB.</p>
				</div>
			</div>
		</div>
	</header>

	<div class="container my-4">
		<div class="row d-flex justify-content-center">
			<div class="col-lg-10 col-xl-8">
				<h3 class="text-block">Profils de patients nécessitant la réalisation d'une épreuve d'effort pour la recherche
					de cardiopathie ischémique sous-jacente.</h3>
					<small class="text-muted">Abbréviations :  CPET (Cardio-pulmonary Exercise Test)</small>

				<div class="w-50 form-group mt-3">
					<input id="searchinput" class="form-control" type="search" placeholder="Rechercher un profil">
				</div>
				<ul class="list-group mt-2" id="searchlist">
					<li class="list-group-item">
						<h4 class="h5">Cardiomyopathie hypertrophique <span class="invisible">CMH</span></h4>
						<p class="text-54">Évaluation initiale et suivi (par CPET)</p>
					</li>
					<li class="list-group-item">
						<h4 class="h5">Hypertension artérielle pulmonaire <span class="invisible">HTAP</span></h4>
						<p class="text-54">Évaluation initiale et suivi, aggravation des symptômes</p>
					</li>
					<li class="list-group-item">
						<h4 class="h5">Artériopathie oblitérante des membres inférieurs <span class="invisible">AOMI</span></h4>
						<p class="text-54">Objective la claudication, mesure l'ischémie et la capacité fonctionnelle, guide la
							prescription d'activité physique adaptée</p>
					</li>
					<li class="list-group-item">
						<h4 class="h5">Hypertension artérielle <span class="invisible">HTA</span></h4>
						<p class="mb-0">- Angor avec ECG de repos normal <span class="text-muted">(dépistage de la
								cardiopathie ischémique)</span></p>
						<p>- Chez tous les hypertendus pour établir le pronostic et guider la prescription
							d'activité physique adaptée.</p>
					</li>
					<li class="list-group-item">
						<h4 class="h5">Diabète <span class="invisible">diabétique type 1 ou type 2</span></h4>
						<p class="mb-0">- Angor avec ECG de repos normal et interprétable</p>
						<p>- Personne sédentaire. Dépiste un angor d'effort et guide la prescription d'activité
							physique adaptée adaptée.</p>
					</li>
					<li class="list-group-item">
						<h4 class="h5">Chirurgie vasculaire programmée</h4>
						<p class="mb-0">Considérer l'intérêt de CPET, surtout si patient limité à des efforts faibles à modérés <span class="text-muted">(&lt; 4 METs)</span> OU risque cardio-vasculaire <abbr data-toggle="tooltip" title="Systematic Coronary Risk Estimation, score préconisé pour le dépistage du risque cardio-vasculaire">SCORE</abbr> élevé.</p>
						<p>- À revoir</p>
					</li>
					<li class="list-group-item">
						<h4 class="h5">Femmes <span class="invisible"></span></h4>
						<p>Angor chez &gt; 50 ans avec ECG de repos normal</p>
					</li>
					<li class="list-group-item">
						<h4 class="h5">Athlètes <span class="invisible">sportif</span></h4>
						<p class="mb-0">- avec angor voulant poursuivre des activités intenses <span class="text-muted">(> 6 METs)</span> ou compétition.</p> 
						<p>- Considérer chez athlète asymptomatique avec risque cardio-vasculaire élevé ou très élevé voulant poursuivre des activités physiques intenses</p>
						<p class="font-weight-bold">N'est pas recommandé chez athlète asymptomatique avec risque cardio-vasculaire bas.</p>
					</li>
					<li class="list-group-item">
						<h4 class="h5">Personnes asymptomatiques <span class="invisible">population générale</span></h4>
						<p class="mb-0">Considérer chez personnes avec <strong>risque cardio-vasculaire modéré</strong> et &ge; 1 parmi:</p>
						<p class="mb-0">- activités à risque  (pompier, militaire, policier, pilote, etc.)</p>
						<p>- voulant débuter une activité physique intense</p>
					</li>
					<li class="list-group-item">
						<h4 class="h5">Cardiopathie congénitale (adulte et enfant) <span class="invisible">pédiatrie</span></h4>
						<p class="text-54 "></p>
					</li>
				</ul>
				<div class="card card-body shadow-none border mt-4">
					<h4 class="lead mt-0">Sources</h4>
					<ol class="text-small">
						<li class="mb-1"><a href="//www.sfcardio.fr/sites/default/files/Groupes/GERS/RECOMMANDATIONS/2018-05-recos_sfc_tests_deffort_2_version_anglaise.pdf" target="_blank" rel="nofollow noopener">Marcadet D-M, et al. French Society of Cardiology guidelines on exercice tests (part 2): Indications for exercise tests in cardiac diseases. Arch Cardiovasc Dis (2018)</a></li>
					</ol>
				</div>
			</div>
		</div>
		<!--row-->
	</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js"></script>
<script src="js/bootstrap-list-filter.js"></script>
<script>
	$(function () {
		$("#searchinput").on("keyup blur click", function () {
			let value = $(this).val().toLowerCase();
			$("#searchlist li").filter(function () {
				$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
			});
		});
	});
</script>
<script type="application/ld+json">
	{
		"@context": "http://schema.org",
		"@type": "BreadcrumbList",
		"itemListElement": [{
			"@type": "ListItem",
			"position": 1,
			"item": {
				"@type": "WebSite",
				"@id": "https://www.diabeclic.com#outils",
				"name": "Les outils du diabète",
				"image": "https://www.diabeclic.com/img/android-chrome-512x512.png"
			}
		}, {
			"@type": "ListItem",
			"position": 2,
			"item": {
				"@type": "WebPage",
				"@id": "https://www.diabeclic.com/questionnaire-stop-bang",
				"name": "Connaitre mon risque de faire des apnées du sommeil"
			}
		}]
	}
</script>
<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>