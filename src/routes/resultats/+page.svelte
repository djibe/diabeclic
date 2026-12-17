<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import { themeStyle } from '#lib/content/themes.ts';
	import type { PageProps } from './$types';

	let { data }: PageProps = $props();
	const theme = $derived(data.theme);
	const scoreAngle = $derived((data.score / data.total) * 360);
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
				<h1 class="quiz-kicker mb-1">FIN DU QUIZ</h1>
				<p class="quiz-bandeau-sub">Vous avez terminé ce quiz.</p>
			</div>
		</div>
	</div>

	<div class="row justify-content-center mx-0">
		<div class="col-12 col-md-9 col-lg-8 col-xl-6">
			<div class="card card-body quiz-card text-center p-4 p-md-5">
				<div
					class="score-ring"
					style="--score: {scoreAngle}deg"
					role="img"
					aria-label="{data.score} bonnes réponses sur {data.total}"
				>
					<div class="score-ring-inner">
						<span class="score-value">{data.score}</span>
						<span class="score-total">/ {data.total}</span>
					</div>
				</div>
				<p class="score-caption">sur un total de {data.total} questions</p>

				<h2 class="h4 appreciation">{data.appreciation}</h2>
				<p class="text-muted mb-0">
					Nous espérons que vous avez apprécié ce quiz. N'hésitez pas à découvrir et re-découvrir
					tous les thèmes : les questions sont nombreuses afin que vous puissiez participer
					régulièrement.
				</p>

				<div class="d-flex flex-column flex-sm-row flex-wrap justify-content-center gap-2 mt-4">
					<a href="/#quiz" class="btn btn-theme btn-lg">
						<Icon name="help" size={20} class="me-2" />Faire un autre quiz
					</a>
					{#if data.reviewHref}
						<a href={data.reviewHref} class="btn btn-secondary btn-lg">
							<Icon name="book" size={20} class="me-2" />Revoir les réponses du thème
						</a>
					{/if}
				</div>
				<p class="mt-3 mb-0">
					<a href="/" class="quiz-home-link">Retour à l'accueil</a>
				</p>
			</div>
		</div>
	</div>
</section>
