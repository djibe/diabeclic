<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import { availableThemes, quizStartHref, randomQuiz } from '#lib/content/themes.ts';

	const tiles = [
		...availableThemes.map((theme) => ({
			href: quizStartHref(theme),
			color: theme.color,
			icon: theme.icon,
			label: theme.tileTitle,
			title: theme.title
		})),
		{
			href: `/quiz/${randomQuiz.id}`,
			color: randomQuiz.color,
			icon: randomQuiz.icon,
			label: randomQuiz.tileTitle,
			title: randomQuiz.title
		}
	];
</script>

<Seo
	title="Choisir un quiz sur le diabète de type 2 — DiabeClic"
	description="Choisissez un thème et répondez à 10 questions sur le diabète de type 2, avec une correction immédiate et des sources médicales."
	robots="noindex, follow"
	path="/quiz"
/>

<section class="container py-5" style="padding-top: 7rem !important;">
	<header class="text-center mb-4">
		<h1 class="display-4 text-uppercase text-primary">Choisir un quiz</h1>
		<p class="lead">
			10 questions, une correction immédiate, des questions différentes à chaque partie.
		</p>
	</header>
	<div class="row justify-content-center" id="bloc-tuiles">
		{#each tiles as tile (tile.href)}
			<div class="col-6 col-lg-4 col-xl-3">
				<a class="tuile bg-{tile.color}" href={tile.href} title={tile.title}>
					<Icon name={tile.icon} size={50} />
					<span>{tile.label[0]}<br />{tile.label[1]}</span>
				</a>
			</div>
		{/each}
	</div>
	<div class="text-center mt-4">
		<a class="btn btn-secondary btn-lg" href="/#quiz">Retour à l'accueil</a>
	</div>
</section>
