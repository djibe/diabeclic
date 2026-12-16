<?php
session_start();
//require_once 'controleur/controleur.php';
?>

<?php 
$titre = 'Diabétique, faire le point sur ses hypoglycémies avec l\'auto-questionnaire validé';
$meta_robots= 'index, follow';
$meta_description = "Les hypoglycémies dégradent la qualité de vie des diabétiques. Le questionnaire de l'Association Américaine du Diabète vous aide à faire le point";
$meta_keywords= 'ADA, auto-questionnaire, hypoglycémie, diabète';
?>

<?php ob_start();?>

<section class="">
	<header class="bandeau bg-primary">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-sm-10 col-xl-8">
					<h1 class="text-white">Les Cancers en France en 2019, le paradoxe français</h1>
					<h2 class="text-white">État des lieux des cancers en France en 2018 : distinguer le bruit des médias et les enjeux.</h2>
				</div>
			</div>
		</div>
	</header><!--row-->
			
	<article class="container">
		<div class="row justify-content-center">
			<div class="col-sm-10 col-xl-8">
				<div class="">
					<div class="">
						<p class="lead my-5">Avant de commencer, savez-vous quelle est la 1<sup>re</sup> cause de cancer en France ? Sauriez-vous citer les 3 cancers de la femme qui tuent le plus ?<br>
						Vous trouverez toutes les réponses plus bas, bonne lecture ...</p>
						<hr class="my-5">
						<h3>1. Les français et le dépistage généralisé des cancers</h3>
						<p class="text-block">Le dépistage généralisé d'un cancer est remboursé en totalité par l'Assurance Maladie pour toutes les personnes à risque.<br>
						Pourtant, comme on peut le constater ci-dessous, <strong>plus un cancer tue, moins les français participent au dépistage</strong>.</p>
						
						<p class="text-block">Ainsi, le dépistage du cancer du côlon-rectum, responsable de <strong>17.684 décès par an, n'est réalisé que par 33,5%</strong> des français concernés,
						alors que le dépistage du cancer du col de l'utérus <span class="text-muted">(réalisé par frottis cervico-vaginal)</span> atteint <strong>55% des femmes concernées pour 1084 décès</strong> annuels.</p>
						
						<p class="text-block">Ainsi, le dépisatge le mieux suivi <span class="text-muted">(cancer du col de l'utérus)</span> atteint à peine 55% de taux de participation.
						Dans tous les cas, ces taux s'avèrent très insuffisant, loins des 80% attendus pour les objectifs de santé publique.</p>
						<figure>
						  <img src="image.jpg" alt="GRAPHIQUE">
						  <figcaption>
							Participation aux dépistages généralisés en 2017, en pourcentage de la population concernée par rapport au nombre de morts estimés pour la même année.<br>
							Les barres représentent le nombre de morts pour ce cancer par an, la ligne dessine le taux de participation au dépistage de ce cancer.
							<h4>Sources</h4>
							<ul>
								<li>Santé Publique France. Projection de l'incidence et de la mortalité par cancer en France métropolitaine en 2017. Déc 2017</li>
							</ul>
						  </figcaption>
						</figure>
					</div>
				</div>
			</div><!--col-->
		</div>
	</article><!--row-->
</section><!-- container-->
<script>
</script>
<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>