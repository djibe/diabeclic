<script lang="ts">
	import { site } from '#lib/config/site.ts';
	import Icon from '#lib/components/Icon.svelte';

	let { questionCount, sourceCount }: { questionCount: number; sourceCount: number } = $props();
</script>

<footer class="site-footer container-fluid text-white text-center d-print-none">
	<div class="row bg-gris py-lg-4" id="antefooter">
		<div class="col">
			<p class="lead text-dark mb-0 mt-3">
				Portail d'information, sans conflits d'intérêts, développé par un médecin généraliste et les
				diabétologues du CH Béthune (62)
			</p>
		</div>
	</div>

	<div class="row bg-marron d-none d-md-flex pt-3">
		<div class="col">
			<ul class="list-unstyled">
				<li class="lead">Mises à jour</li>
				<li>
					Consultez notre page
					<a href={site.facebook} target="_blank" rel="external nofollow noopener">Facebook</a>
					pour suivre nos mises à jour
				</li>
			</ul>
		</div>
		<div class="col">
			<ul class="list-unstyled">
				<li class="lead">Liens utiles</li>
				<li>
					<a
						href="https://www.mangerbouger.fr/Manger-Mieux/Vos-outils/Fabrique-a-menus"
						target="_blank"
						rel="external nofollow noopener"
					>
						Composer des menus équilibrés
					</a>
				</li>
				<li>
					<a
						href="https://www.ajd-diabete.fr/le-diabete/tout-savoir-sur-le-diabete/"
						target="_blank"
						rel="external nofollow noopener"
					>
						Le diabète type 1 (AJD)
					</a>
				</li>
				<li>
					<a
						href="http://www.indigo-diabete.fr/quatre/index.html"
						target="_blank"
						rel="external nofollow noopener"
					>
						IndiGo Diabète
					</a>
				</li>
			</ul>
		</div>
		<div class="col">
			<ul class="list-unstyled">
				<li class="lead">Stats</li>
				<li>{questionCount}&nbsp; questions sur le diabète</li>
				<li>{sourceCount}&nbsp; ouvrages de bibliographie</li>
			</ul>
		</div>
	</div>

	<div class="row bg-marron-fonce py-3 d-flex align-items-center">
		<div class="col-12 col-lg-5 col-xl-6 text-lg-start">
			<p class="font-weight-light mb-1">{site.copyright}</p>
			<p class="small mb-0">
				Contenus sous licence
				<a href={site.license.url} target="_blank" rel="license noopener">CC BY-NC 4.0</a>
			</p>
		</div>
		<div class="col-auto">
			<a href="/#contact"><Icon name="mail" size={16} class="me-1" />Contact</a>
		</div>
		<div class="col-auto">
			<a href="/mentionslegales" rel="nofollow">
				<Icon name="gavel" size={16} class="me-1" />Mentions légales
			</a>
		</div>
		<div class="col-auto">
			<a href={site.facebook} target="_blank" rel="nofollow noopener">
				<Icon name="facebook" size={16} class="me-1" />Facebook
			</a>
		</div>
	</div>
</footer>
