<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import { themeStyle } from '#lib/content/themes.ts';
	import { truncate } from '#lib/text.ts';
	import type { PageProps } from './$types';

	let { data }: PageProps = $props();
	const theme = $derived(data.theme);

	const choices = [
		{ value: 1, label: 'Vrai' },
		{ value: 0, label: 'Faux' },
		{ value: 2, label: 'Je ne sais pas' }
	];
</script>

<Seo
	title="Les quiz diabète, recommandations médicales — DiabeClic"
	description={truncate(data.question.statement, 160)}
	robots="noindex, follow"
	path={`/quiz/${theme.id}`}
/>

<section class="container-fluid pb-5" style={themeStyle(theme.color)}>
	<header class="row justify-content-center quiz-bandeau bg-theme mx-0">
		<div
			class="col-lg-3 col-xl-2 d-flex flex-column justify-content-center align-items-center text-center"
		>
			<p class="quiz-compteur">
				Question <span class="fw-bold">{data.questionNumber}</span> / {data.total}
			</p>
			<div
				class="quiz-progress"
				role="progressbar"
				aria-label="Progression du quiz"
				aria-valuemin={0}
				aria-valuemax={data.total}
				aria-valuenow={data.questionNumber}
				aria-valuetext="Question {data.questionNumber} sur {data.total}"
			>
				<span class="quiz-progress-fill" style="width: {(data.questionNumber / data.total) * 100}%"
				></span>
			</div>
			<span class="icon-circle bg-white text-theme d-none d-lg-inline-flex mt-3">
				<Icon name={theme.icon} size={34} />
			</span>
		</div>
		<div class="col-lg-9 col-xl-7">
			<h1 class="text-intitule">{data.question.statement}</h1>
		</div>
	</header>

	<div class="row justify-content-center mx-0">
		<div class="col-md-9 col-lg-7 col-xl-5">
			<div class="card card-body quiz-card p-4 p-md-5">
				<form method="POST" action="/reponse">
					<input type="hidden" name="questionId" value={data.question.id} />
					<fieldset class="quiz-choices">
						<legend class="quiz-choices-legend">Votre réponse</legend>
						<div class="d-grid gap-3">
							{#each choices as choice (choice.value)}
								<input
									type="radio"
									class="btn-check"
									name="radioreponse"
									id="reponse-{choice.value}"
									value={choice.value}
									required
								/>
								<label class="btn btn-choice btn-lg" for="reponse-{choice.value}">
									{choice.label}
								</label>
							{/each}
						</div>
					</fieldset>
					<div class="d-grid d-sm-flex justify-content-sm-center mt-4">
						<button type="submit" class="btn btn-theme btn-lg">Voir la réponse</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>
