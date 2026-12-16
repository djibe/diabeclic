<?php
session_start();
require_once 'controleur/controleur.php';
?>

<?php 
$titre = 'Suivi du diabète et plan de soins du patient diabétique';
$meta_robots= 'index, follow';
$meta_description = "Connaître le suivi médical optimal du diabète : cholestérol, hypertension, hémoglobine glyquée, vaccins. Le suivi est calculé d'après les dernières recommandations";
$meta_keywords= 'suivi,diabète,prévention,cardiovasculaire,HbA1C,LDL,cholestérol,statine';
?>

<?php ob_start();?>
    <article class="" id="suivi">
		<header class="bandeau">
			<div class="container">
			  <div class="row justify-content-center">
				<div class="col-lg-10 col-xl-9 mt-5">
				  <h1 class="typography-headline-2">Le suivi du diabète et du patient diabétique</h1>
				  <h2 class="font-weight-light typography-title">Le suivi optimal du <strong>diabète</strong> de votre patient d'après les dernières recommandations des sociétés savantes.</h2>
				  <p class="text-black-secondary">Dernière mise à jour le <time datetime="2020-01-03">3 janvier 2020</time> par JB.</p>
				</div>
			  </div>
			</div>
		</header>
		
		<section class="container">
			<div class="row justify-content-center" id="suivi-diabete">
			
				<?php if (isset($_POST['age'])){
						require 'vueResultatsSuivi.php';
					}else{
					echo '
				<div class="col-lg-10 col-xl-9">
					<div class="jumbotron card-over-top">
							<h2 class="lead mb-3">Calculer le suivi personnalisé du diabète</h2>
							<p>Complétez le questionnaire pour connaître le plan personnalisé de soins. Cela prend 1 minute maximum.<br>
							Cet assistant est réservé à l\'évaluation de la personne atteinte de diabète type 2.</p>
							<p><strong>Mise en garde : l\'outil n\'a bénéficié d\'aucune validation académique.</strong></p>
							<p class="mb-0 text-muted">Pour avoir une "appli" sur smartphone, sous Chrome faites Menu -> Ajouter à l\'écran d\'accueil.</p>
					</div>	
				</div>';}?>
				
				<div class="col-lg-10 col-xl-9 mb-2 mb-lg-5">
				<form method="post" id="form-prevention">
				</form>
				</div><!--col-->
			
			</div><!--row-->
		
		</section><!-- container-->
	</article>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-touchspin@4.2.5/dist/jquery.bootstrap-touchspin.min.js"></script>


<script>
$(function(){	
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
      "@id": "https://www.diabeclic.com/suivi-du-diabete",
      "name": "Calculer un plan de soins personnalisé pour le patient diabétique"
    }
  }]
}
</script>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>