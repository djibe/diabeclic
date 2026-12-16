<?php
session_start();
?>

<?php 
$titre = 'diabeClic.com - Mentions légales';
$meta_robots= 'noindex';
$meta_description = "Mentions légales de diabeClic";
$meta_keywords= '';
?>

<?php ob_start();?>
<!--Section QUIZ R-->
    <section id="quiz" class="resultats-section">
        <div class="container-fluid">
			<div class="row bandeau">
				<div class="col-12">
					<h1 class="article-titre">Mentions légales</h1>
				</div>
			</div><!--row-->
			<div class="row mentions-row">
				<div class="col-12 col-md-10 col-md-offset-1 col-md-8 col-md-offset-2 col-xl-6 col-xl-offset-3 well align-left margin-top">
					<h3>Rédacteurs</h3>
					<p>Le site est rédigé par Jean-Baptiste FRON, spécialiste en médecine générale, dans le cadre de sa thèse de médecine générale sous la direction du Dr C. GILLOT, praticien hospitalier en endocrinologie.</p>
					<p>La relecture est effectuée par les endocrinologues de l'hôpital de Béthune et 4 membres de la Fédération Française des Diabétiques (AFD).</p>
					<p>Pour nous contacter : <a href="/#contact" target="_blank">Envoyez nous un message</a></p>
					<h3>Hébergement du site</h3>
					<p>Le site d'information www.diabeclic.com est hébergé par OVH<br>
					2 rue Kellermann – 59100 ROUBAIX – France<br>
					Pour contacter cet hébergeur, rendez-vous à l’adresse <a href="http://www.ovh.com/fr/support/" target="_blank">http://www.ovh.com/fr/support/</a></p>
					<h3>Justification du site</h3>
					<p>Le site a été conçu pour transmettre les connaissances validées de façon scientifique sur le diabète. Les informations délivrées ne se substituent en aucun cas à l'entretien avec son médecin traitant.</p>
					<h3>Reproduction</h3>
					<p>Toute reproduction totale ou partielle du contenu de ce site sur quelque support que ce soit est interdite sans l'autorisation écrite préalable aux auteurs de diabeClic.com. Le formulaire de <a href="/#contact" target="_blank">contact</a> est disponible à cet effet.</p>
					<h3>Politique de confidentialité</h3>
					<p>Les informations éventuellement laissées par un visiteur lorsqu'elles sont confidentielles et privées ne sont pas enregistrées sur le site. Aucune donnée personnelle n'est conservée sur le site, que ce soit à des fins statistiques ou autres. Le site respecte les exigences légales de la protection des données personnelles et des informations médicales. Le serveur du site www.diabeclic.com n'utilise pas de cookies.<br>
					Google Analytics est utilisé sur le site.</p>
					<h3>Financement</h3>
					<p>Le financement du site est d'ordre privé. Il est réalisé à 100 % par son auteur son ses fonds propres.</p>
					<h3>Publicité</h3>
					<p>Le site n'affiche aucune publicité et son financement ne dépend d'aucun revenu de type publicitaire. Le site n'accepte aucun revenu de ce type.</p>
					<h3>Conflits d'intérêts</h3>
					<p>Les auteurs de diabeClic n'ont pas de lien d'intérêt avec les laboratoires pharmaceutiques.</p>
				</div>
			</div><!--row-->
		</div><!-- container-->
    </section>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>