<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import Breadcrumb from '#lib/components/Breadcrumb.svelte';
	import { IIEF5_QUESTIONS, computeIief5, type Iief5Result } from '#lib/calculators/iief5.ts';

	// answers[questionIndex] = chosen point value
	let answers = $state<(number | undefined)[]>([
		undefined,
		undefined,
		undefined,
		undefined,
		undefined
	]);
	let result = $state<Iief5Result | null>(null);

	const severityClass = $derived(
		!result
			? ''
			: result.severity === 'aucune'
				? 'result-risk-faible'
				: result.severity === 'legere'
					? 'result-risk-moyen'
					: 'result-risk-eleve'
	);

	function calculate(event: SubmitEvent) {
		event.preventDefault();
		const [q1, q2, q3, q4, q5] = answers;
		if (
			q1 === undefined ||
			q2 === undefined ||
			q3 === undefined ||
			q4 === undefined ||
			q5 === undefined
		) {
			return;
		}
		result = computeIief5({ 1: q1, 2: q2, 3: q3, 4: q4, 5: q5 });
		document.getElementById('resultats')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function reset() {
		result = null;
	}
</script>

<Seo
	title="Dépister l'impuissance et la dysfonction érectile (IIEF-5) — DiabeClic"
	description="Questionnaire IIEF-5 en 5 questions pour évaluer la fonction sexuelle et dépister la dysfonction érectile au cours du diabète de type 2."
	path="/dysfonction-erectile"
/>

<section class="bg-light pb-5" id="iief5">
	<header class="bandeau bg-primary">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<Breadcrumb items={[{ name: 'Dysfonction érectile (IIEF-5)' }]} />
					<h1>Dépister l'impuissance et la dysfonction érectile</h1>
					<h2 class="h4 fw-normal">Le <strong>questionnaire IIEF-5</strong></h2>
					<h3 class="lead">
						Ce questionnaire en 5 questions courtes permet d'évaluer votre fonction sexuelle au
						cours des 6 derniers mois.
					</h3>
					<p class="text-white-50 small mb-0">
						Dernière mise à jour le <time datetime="2019-06-10">10 juin 2019</time> par JB
					</p>
				</div>
			</div>
		</div>
	</header>

	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10 col-xl-8">
				{#if result}
					<div
						class="card card-body card-over-top result-card {severityClass} mb-3"
						id="resultats"
						aria-live="polite"
					>
						<h2 class="h4">Votre résultat</h2>
						<p class="lead mb-1">
							Score IIEF-5 : <strong>{result.score} / 25</strong> — <strong>{result.label}</strong>
						</p>
						<p class="mb-2">{result.advice}</p>
						<p class="small text-muted mb-0">
							Ce questionnaire est un outil d'aide au repérage : seul votre médecin peut poser un
							diagnostic et proposer un traitement adapté.
						</p>
					</div>
				{/if}

				<div class="card mb-3 {result ? '' : 'card-over-top'}">
					<div class="card-body">
						{#if result}
							<h3 class="h5 text-secondary mb-4">
								Compléter un nouveau questionnaire IIEF-5 (version courte)
							</h3>
						{/if}
						<p class="mb-4">Au cours des 6 derniers mois :</p>
						<form id="form-dysfonction-erectile" onsubmit={calculate}>
							{#each IIEF5_QUESTIONS as question, qIndex (question.id)}
								<fieldset class="mb-4">
									<legend class="fw-bold fs-6">{question.id}) {question.text}</legend>
									<div class="d-grid gap-2">
										{#each question.options as option (option.value)}
											<input
												type="radio"
												class="btn-check"
												name="question-{question.id}"
												id="q{question.id}-{option.value}"
												value={option.value}
												bind:group={answers[qIndex]}
												required={qIndex === 0 || undefined}
											/>
											<label
												class="btn btn-choice text-start py-2"
												for="q{question.id}-{option.value}"
											>
												{option.label}
												{#if option.hint}
													<span class="d-block small fw-normal text-muted">{option.hint}</span>
												{/if}
											</label>
										{/each}
									</div>
								</fieldset>
								{#if qIndex < IIEF5_QUESTIONS.length - 1}<hr />{/if}
							{/each}

							<div
								class="text-center mt-3 my-lg-5 d-flex flex-column flex-sm-row justify-content-center gap-2"
							>
								<button type="submit" class="btn btn-primary btn-lg">
									<Icon name="gear" size={18} class="me-2" />Connaître mon score
								</button>
								{#if result}
									<button type="button" class="btn btn-secondary btn-lg" onclick={reset}>
										Effacer les résultats
									</button>
								{/if}
							</div>
							<p class="text-muted small text-center mt-3 mb-0">
								Calcul effectué dans votre navigateur : vos réponses ne sont ni enregistrées ni
								transmises.
							</p>
						</form>
					</div>
				</div>

				<div class="card card-body mb-4">
					<h2 class="h5">Bibliographie</h2>
					<ol class="small mb-0">
						<li class="mb-1">
							<a
								href="https://www.urofrance.org/fileadmin/medias/scores/score-IIEF5.pdf"
								target="_blank"
								rel="nofollow noopener"
							>
								Urofrance. Score IIEF-5 (version française)
							</a>
						</li>
						<li>
							<a
								href="https://www.aihus.fr/prod/data/aihus/vie/recommandationsauxmedecins2010.pdf"
								target="_blank"
								rel="nofollow noopener"
							>
								Cuzin B, Cour F, Bousquet P-J, et al. Recommandations aux médecins généralistes pour
								la prise en charge de première intention de la dysfonction érectile (actualisation
								2010). Sexologies. 2011.
							</a>
						</li>
					</ol>
				</div>
			</div>
		</div>
	</div>
</section>
