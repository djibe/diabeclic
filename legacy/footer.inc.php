<?php
include_once 'modele/modele.php';

if(!isset($_SESSION['compteur_questions'])){
	$requete = $bdd->query('SELECT COUNT(id_question) as nb FROM questions');
	$data = $requete->fetch();
	$_SESSION['compteur_questions'] = $data['nb'];
	$requete->closeCursor();
}
if(!isset($_SESSION['compteur_biblio'])){
	$requete = $bdd->query('SELECT COUNT(id_source) as nb FROM sources');
	$data = $requete->fetch();
	$_SESSION['compteur_biblio'] = $data['nb'];
	$requete->closeCursor();
}
?>
<!-- Section FOOTER-->
<footer class="container-fluid text-white text-center d-print-none">
	<div class="row bg-gris py-lg-4" id="antefooter">
		<div class="col">
			<p class="lead text-dark">Portail d'information, sans conflits d'intérêts, développé par un médecin généraliste et les diabétologues du CH Béthune (62)</p>
		</div>
	</div>
			
	<div class="row bg-marron d-none d-md-flex pt-3">
		<div class="col">
			<ul class="list-unstyled">
				<li class="lead">Mises à jour</li>
				<li>Consultez notre page <a href="https://www.facebook.com/diabeclic" target="_blank" rel="external nofollow noopener">Facebook</a> pour suivre nos mises à jour</li>
			</ul>
		</div>
		<div class="col">	
			<ul class="list-unstyled">
				<li class="lead">Liens utiles</li>
				<li><a href="https://www.mangerbouger.fr/Manger-Mieux/Vos-outils/Fabrique-a-menus" target="_blank" rel="external nofollow noopener" data-toggle="tooltip"  title="La Fabrique à Menus du Ministère de la Santé permet de concocter un menu équilibré pour la semaine.">Composer des menus équilibrés</a></li>
				<li><a href="https://www.ajd-diabete.fr/le-diabete/tout-savoir-sur-le-diabete/" target="_blank" rel="external nofollow noopener" data-toggle="tooltip"  title="Le diabète type 1 par l'Association d'Aide aux Jeunes Diabétiques" rel="nofollow noopener">Le diabète type 1 (AJD)</a></li>
				<li><a href="http://www.indigo-diabete.fr/quatre/index.html" target="_blank" rel="external nofollow noopener" data-toggle="tooltip" title="Le site d'éducation pour le diabète de type 1 recommandé par la Société Francophone du Diabète" rel="nofollow noopener">IndiGo Diabète</a></li>
			</ul>
		</div>
		<div class="col">	
			<ul class="list-unstyled">
				<li class="lead">Stats</li>
				<li><?php echo $_SESSION['compteur_visiteurs'];?>&nbsp; visites</li>
				<li><?php echo $_SESSION['compteur_questions'];?>&nbsp; questions sur le diabète</li>
				<li><?php echo $_SESSION['compteur_biblio'];?>&nbsp; ouvrages de bibliographie</li>
			</ul>
		</div>
	</div>
	<div class="row bg-marron-fonce py-3 d-flex">
		<div class="col-12 col-lg-6 col-xl-8">
			<p class="font-weight-light">Copyright &copy; 2015-2022 DiabeClic. Tous droits réservés</p>
		</div>
		<div class="col-auto">
			<a href="https://www.diabeclic.com/#contact" data-toggle="tooltip"  title="Nous écrire"><span class="fa fa-envelope-o fa-1x fa-fw mr-2" aria-hidden="true"></span>Contact</a>
		</div>
		<div class="col-auto">
			<a href="https://www.diabeclic.com/mentionslegales" rel="nofollow" data-toggle="tooltip" title="Lire nos mentions légales"><span class="fa fa-gavel fa-1x fa-fw mr-2" aria-hidden="true"></span>Mentions légales</a>
		</div>
		<div class="col-auto">
			<a href="https://www.facebook.com/diabeclic" target="_blank" rel="nofollow noopener" data-toggle="tooltip" title="Suivre notre page Facebook"><span class="fa fa-facebook-official fa-1x fa-fw mr-2" aria-hidden="true"></span>Facebook</a>
		</div>
		<div class="d-none d-sm-block col-auto">
			<a href="https://www.federationdesdiabetiques.org" target="_blank" rel="nofollow noopener" class="copyright" data-toggle="tooltip" title="Rejoindre la plus grosse communauté de patients">FFD</a>
		</div>
	</div>
</footer>