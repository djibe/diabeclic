<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import { site } from '#lib/config/site.ts';
</script>

<Seo
	title="diabeClic.com - Mentions légales"
	description="Mentions légales de diabeClic : rédaction, hébergement, licence des contenus et politique de confidentialité."
	robots="noindex"
	path="/mentionslegales"
/>

<section class="bg-light pb-5">
	<header class="bandeau bg-primary text-white">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8">
					<h1>Mentions légales</h1>
				</div>
			</div>
		</div>
	</header>

	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10 col-xl-8">
				<article class="card card-body card-over-top p-4 p-md-5">
					<h2 class="h4">Rédacteurs</h2>
					<p>
						Le site est rédigé par Jean-Baptiste FRON, spécialiste en médecine générale, dans le
						cadre de sa thèse de médecine générale sous la direction du Dr C. GILLOT, praticien
						hospitalier en endocrinologie.
					</p>
					<p>
						La relecture est effectuée par les endocrinologues de l'hôpital de Béthune et 4 membres
						de la Fédération Française des Diabétiques.
					</p>
					<p>Pour nous contacter : <a href="/#contact">envoyez-nous un message</a>.</p>

					<h2 class="h4 mt-4">Hébergement du site</h2>
					<p>
						Le site d'information www.diabeclic.com est hébergé par Netlify<br />
						Netlify, Inc. — 512 2nd Street, Suite 200, San Francisco, CA 94105, États-Unis<br />
						Pour contacter cet hébergeur :
						<a href="https://www.netlify.com/" target="_blank" rel="noopener">www.netlify.com</a>
					</p>

					<h2 class="h4 mt-4">Justification du site</h2>
					<p>
						Le site a été conçu pour transmettre les connaissances validées de façon scientifique
						sur le diabète. Les informations délivrées ne se substituent en aucun cas à l'entretien
						avec son médecin traitant.
					</p>

					<h2 class="h4 mt-4">Licence et reproduction</h2>
					<p>
						Les contenus de DiabeClic (questions, corrections, textes des pages et données du bank
						de questions) sont placés sous licence
						<a href={site.license.url} target="_blank" rel="license noopener">
							{site.license.name} (CC BY-NC 4.0)
						</a>.
					</p>
					<p>
						Vous êtes autorisé à partager et adapter ces contenus à des fins non commerciales, à
						condition de créditer DiabeClic (Jean-Baptiste Fron et les diabétologues du CH de
						Béthune), d'indiquer la licence et de signaler toute modification. Toute utilisation
						commerciale est interdite sans autorisation écrite préalable. Le formulaire de <a
							href="/#contact"
						>
							contact
						</a> est disponible à cet effet.
					</p>

					<h2 class="h4 mt-4">Politique de confidentialité</h2>
					<p>
						<strong>Aucune donnée de santé n'est enregistrée ni transmise par le site.</strong> Les calculateurs
						(Findrisc, IPAQ, STOP-BANG, suivi du diabète, prévention cardiovasculaire, IIEF-5, questionnaire
						des hypoglycémies) sont exécutés dans votre navigateur : vos réponses ne quittent pas votre
						appareil.
					</p>
					<p>
						La progression des quiz est conservée uniquement dans un cookie technique signé, valable
						4 heures, sans profil ni identifiant (thème, questions déjà posées, score courant).
						Aucun compteur de visite, aucun outil de mesure d'audience et aucun traceur publicitaire
						ou réseau social n'est utilisé sur le site.
					</p>
					<p>
						Le formulaire de contact est traité par Netlify Forms : l'adresse email et le message
						que vous saisissez sont transmis et conservés par Netlify pour permettre de vous
						répondre. Merci de ne pas y indiquer de données de santé. Pour toute question ou demande
						de suppression, utilisez ce même formulaire.
					</p>

					<h2 class="h4 mt-4">Financement</h2>
					<p>
						Le financement du site est d'ordre privé. Il est réalisé à 100 % par son auteur sur ses
						fonds propres.
					</p>

					<h2 class="h4 mt-4">Publicité</h2>
					<p>
						Le site n'affiche aucune publicité et son financement ne dépend d'aucun revenu de type
						publicitaire. Le site n'accepte aucun revenu de ce type.
					</p>

					<h2 class="h4 mt-4">Conflits d'intérêts</h2>
					<p>
						Les auteurs de diabeClic n'ont pas de lien d'intérêt avec les laboratoires
						pharmaceutiques.
					</p>
				</article>
			</div>
		</div>
	</div>
</section>
