<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import { themeStyle } from '#lib/content/themes.ts';
	import { answerLabel, QUIZ_LENGTH, trueFalseLabel, type AnswerChoice } from '#lib/quiz/logic.ts';
	import type { IconName } from '#lib/icons.ts';
	import type { Source } from '#lib/data/schema.ts';
	import { formatDate } from '#lib/format.ts';
	import type { PageProps } from './$types';

	// SvelteKit's generated ActionData is a union with optional `never` keys, so narrow it explicitly.
	interface CorrectionResult {
		theme: {
			id: string;
			title: string;
			subtitle: string;
			description: string;
			icon: IconName;
			color: string;
			tileTitle: [string, string];
			profileKind: null;
		};
		questionNumber: number;
		userChoice: AnswerChoice;
		correct: boolean;
		question: {
			id: number;
			statement: string;
			explanation: string;
			answer: boolean;
			updatedAt: string;
			sources: Source[];
		};
		nextHref: string;
		nextLabel: string;
	}

	let { data, form }: PageProps = $props();

	// `form` holds the correction after the POST; on a plain GET only `data.theme` is present.
	const result = $derived(
		form && 'question' in form && form.question ? (form as unknown as CorrectionResult) : null
	);
	const errorMessage = $derived(form && 'error' in form && form.error ? form.error : null);
	const theme = $derived(result?.theme ?? data.theme);
	const description = $derived(
		result
			? result.question.explanation.replace(/<[^>]+>/g, '').slice(0, 160)
			: 'Correction de la question du quiz diabète diabeClic'
	);
</script>

<Seo
	title="Correction de la question du quiz diabète diabeClic"
	{description}
	robots="noindex, nofollow"
	path="/reponse"
/>

<section class="container-fluid main pb-5" style={themeStyle(theme.color)}>
	{#if result}
		<header class="row justify-content-center quiz-bandeau bg-theme mx-0">
			<div
				class="col-lg-3 col-xl-2 d-flex flex-column justify-content-center align-items-center text-center"
			>
				<p class="badge-compteur badge mb-2">
					Question <span class="fs-6 fw-bold">{result.questionNumber}</span> / {QUIZ_LENGTH}
				</p>
				<span class="icon-circle bg-white text-theme d-none d-lg-inline-flex">
					<Icon name={theme.icon} size={34} />
				</span>
			</div>
			<div class="col-lg-9 col-xl-6">
				<h1 class="text-intitule">{result.question.statement}</h1>
			</div>
		</header>

		<div class="row justify-content-center mx-0">
			<div class="col-md-10 col-lg-9 col-xl-6">
				<div class="card card-body card-over-top p-4">
					<p class="lead text-center mb-2">
						Vous avez répondu « <strong>{answerLabel(result.userChoice)}</strong> »
					</p>

					{#if result.correct}
						<p
							class="lead text-center text-success d-flex align-items-center justify-content-center gap-2"
						>
							<Icon name="check-circle" size={28} />
							<span class="fw-bold">Bonne réponse !</span>
							<Icon name="smile" size={28} />
						</p>
					{:else if result.userChoice === 2}
						<p
							class="lead text-center text-warning-emphasis d-flex align-items-center justify-content-center gap-2"
						>
							<span>
								La bonne réponse était : <strong>{trueFalseLabel(result.question.answer)}</strong>
							</span>
							<Icon name="meh" size={28} />
						</p>
					{:else}
						<p
							class="lead text-center text-danger d-flex align-items-center justify-content-center gap-2"
						>
							<Icon name="x-circle" size={28} />
							<span class="fw-bold">Réponse fausse</span>
							<Icon name="frown" size={28} />
						</p>
					{/if}

					<hr />
					<article class="correction">
						{@html result.question.explanation}
					</article>
					<hr />

					{#if result.question.sources.length > 0}
						<p class="lead mb-1">Sources</p>
						<ol class="liste-sources">
							{#each result.question.sources as source (source.id)}
								<li>
									{#if /^https?:\/\//i.test(source.url)}
										<a href={source.url} target="_blank" rel="external nofollow noopener">
											{source.title}
										</a>
									{:else}
										{source.title}
									{/if}
								</li>
							{/each}
						</ol>
					{/if}

					<p class="text-center text-muted small mt-3 mb-0">
						Dernière modification le <time datetime={result.question.updatedAt}>
							{formatDate(result.question.updatedAt)}
						</time>
					</p>
				</div>

				<div class="text-center my-4">
					<a href={result.nextHref} class="btn btn-theme btn-lg" id="questionsuivante">
						{result.nextLabel}
					</a>
				</div>
			</div>
		</div>
	{:else}
		<div class="row justify-content-center mx-0" style="padding-top: 7rem !important;">
			<div class="col-md-8 col-lg-6 text-center">
				<div class="card card-body p-4">
					{#if errorMessage}
						<div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
							<Icon name="alert-circle" size={22} />
							<span>{errorMessage}</span>
						</div>
					{:else}
						<p class="lead">Aucune correction à afficher.</p>
					{/if}
					<div>
						<a class="btn btn-theme btn-lg" href="/quiz/{theme.id}">Revenir au quiz</a>
					</div>
				</div>
			</div>
		</div>
	{/if}
</section>
