<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import { themeStyle } from '#lib/content/themes.ts';
	import type { PageProps } from './$types';

	let { data }: PageProps = $props();
	const theme = $derived(data.theme);
</script>

<Seo
	title="Vos résultats d'un quiz diabeClic. Entraînez-vous !"
	description="Résultats à un quiz diabeClic avec 10 questions sur le diabète de type 2."
	robots="noindex, follow"
	path="/resultats"
/>

<section class="container-fluid pb-5" style={themeStyle(theme.color)}>
	<div class="row quiz-bandeau bg-theme mx-0">
		<div
			class="col-12 d-flex flex-column flex-md-row align-items-center justify-content-center gap-3 text-center text-md-start"
		>
			<span class="icon-circle bg-white text-theme d-none d-md-inline-flex">
				<Icon name={theme.icon} size={34} />
			</span>
			<div>
				<h1 class="article-stitre mb-1">FIN DU QUIZ</h1>
				<p class="h4 mb-0 fw-normal">
					Vous avez terminé ce quiz avec <em class="fw-bold">{data.score}</em> bonnes réponses<br />
					(sur un total de {data.total} questions)
				</p>
			</div>
		</div>
	</div>

	<div class="row justify-content-center mx-0">
		<div class="col-12 col-md-8 col-xl-6 mt-4">
			<div class="card card-body p-4 text-center">
				<p class="lead">{data.appreciation}</p>
				<p class="mb-1">Nous espérons que vous avez apprécié ce quiz.</p>
				<p class="mb-1">N'hésitez pas à découvrir et re-découvrir tous les thèmes.</p>
				<p>Les questions sont nombreuses afin que vous puissiez participer régulièrement.</p>

				<div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
					<a href="/#quiz" class="btn btn-theme btn-lg">
						<Icon name="help" size={20} class="me-2" />Faire un autre quiz
					</a>
					{#if data.reviewHref}
						<a href={data.reviewHref} class="btn btn-secondary btn-lg">
							<Icon name="book" size={20} class="me-2" />Revoir les réponses du thème
						</a>
					{/if}
					<a href="/" class="btn btn-secondary btn-lg">Retour à l'accueil</a>
				</div>
			</div>
		</div>
	</div>
</section>
