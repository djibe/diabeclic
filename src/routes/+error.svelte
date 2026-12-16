<script lang="ts">
	import { page } from '$app/state';
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';

	const messages: Record<number, string> = {
		400: "Échec de l'analyse HTTP.",
		401: "Le pseudo ou le mot de passe n'est pas correct !",
		402: 'Le client doit reformuler sa demande avec les bonnes données de paiement.',
		403: 'Requête interdite !',
		404: "La page n'existe pas ou plus !",
		405: 'Méthode non autorisée.',
		500: 'Erreur interne au serveur ou serveur saturé.',
		501: 'Le serveur ne supporte pas le service demandé.',
		502: 'Mauvaise passerelle.',
		503: 'Service indisponible.',
		504: 'Trop de temps à la réponse.',
		505: 'Version HTTP non supportée.'
	};

	const errorMessage = $derived(messages[page.status] ?? 'Erreur non documentée !');
</script>

<Seo
	title={`DiabeClic - Erreur ${page.status}`}
	description="La page que vous cherchez a été déplacée ou n'existe plus."
	robots="noindex, follow"
/>

<section class="container py-5" style="padding-top: 7rem !important;">
	<div class="row justify-content-center text-center">
		<div class="col-12 col-md-8 col-xl-6">
			<div class="not-found-code">{page.status}</div>
			<h1 class="h3 mt-3">Erreur {page.status}</h1>
			<p class="lead d-flex align-items-center justify-content-center gap-2">
				<Icon name="alert-triangle" size={28} class="text-danger" />
				<span>{errorMessage}</span>
			</p>
			<div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
				<a class="btn btn-primary btn-lg" href="/">Retourner à l'accueil</a>
				<a class="btn btn-secondary btn-lg" href="/#contact">Écrivez-nous</a>
			</div>
		</div>
	</div>
</section>
