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

<section class="container page-offset pb-5">
	<header class="text-center mb-4 mb-md-5">
		<h1 class="quiz-chooser-title">Choisir un quiz</h1>
		<p class="lead quiz-chooser-lead">
			10 questions, une correction immédiate, des questions différentes à chaque partie.
		</p>
	</header>
	<div class="row justify-content-center g-3 g-md-4 quiz-tiles" id="bloc-tuiles">
		{#each tiles as tile (tile.href)}
			<div class="col-6 col-lg-4 col-xl-3">
				<a class="tuile bg-{tile.color}" href={tile.href} title={tile.title}>
					<Icon name={tile.icon} size={50} />
					<span>{tile.label[0]}<br />{tile.label[1]}</span>
				</a>
			</div>
		{/each}
	</div>
	<p class="text-center mt-4 mb-0">
		<a class="quiz-home-link" href="/">Retour à l'accueil</a>
	</p>
</section>
