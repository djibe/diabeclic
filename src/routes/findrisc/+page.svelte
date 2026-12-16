<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import {
		FINDRISC_LIFESTYLE_TIPS,
		computeFindrisc,
		type FindriscResult
	} from '#lib/calculators/findrisc.ts';

	let sexe = $state<'homme' | 'femme' | null>(null);
	let agePoints = $state<number | null>(null);
	let poids = $state(70);
	let taille = $state(170);
	let waistPoints = $state<number | null>(null);
	let activityPoints = $state<number | null>(null);
	let fruitsPoints = $state<number | null>(null);
	let htaPoints = $state<number | null>(null);
	let prediabetesPoints = $state<number | null>(null);
	let familyPoints = $state<number | null>(null);
	let result = $state<FindriscResult | null>(null);

	const waistOptions = $derived(
		sexe === 'femme'
			? [
					{ value: 0, label: '< 80 cm' },
					{ value: 3, label: '80 - 88 cm' },
					{ value: 4, label: '> 88 cm' }
				]
			: [
					{ value: 0, label: '< 94 cm' },
					{ value: 3, label: '94 - 102 cm' },
					{ value: 4, label: '> 102 cm' }
				]
	);

	const riskClass = $derived(
		!result
			? ''
			: result.category === 'minime' || result.category === 'peu_eleve'
				? 'result-risk-faible'
				: result.category === 'modere'
					? 'result-risk-moyen'
					: 'result-risk-eleve'
	);

	const jsonLd = {
		'@context': 'https://schema.org',
		'@type': 'BreadcrumbList',
		itemListElement: [
			{
				'@type': 'ListItem',
				position: 1,
				item: { '@type': 'WebSite', name: 'Les outils du diabète' }
			},
			{
				'@type': 'ListItem',
				position: 2,
				item: { '@type': 'WebPage', name: 'Calculer mon risque de diabète à 10 ans avec Findrisc' }
			}
		]
	};

	function calculate(event: SubmitEvent) {
		event.preventDefault();
		if (
			agePoints === null ||
			waistPoints === null ||
			activityPoints === null ||
			fruitsPoints === null ||
			htaPoints === null ||
			prediabetesPoints === null ||
			familyPoints === null
		) {
			return;
		}
		result = computeFindrisc({
			agePoints,
			weightKg: poids,
			heightCm: taille,
			waistPoints,
			activityPoints,
			fruitsPoints,
			htaPoints,
			prediabetesPoints,
			familyPoints
		});
		document.getElementById('resultats')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function reset() {
		result = null;
	}
</script>

<Seo
	title="Calculer son risque de diabète avec le score FINDRISC — DiabeClic"
	description="Le score FINDRISC est recommandé pour dépister les personnes à risque de diabète de type 2 (Finnish Diabetes Risk Score ou Findrisk)."
	path="/findrisc"
	{jsonLd}
/>

<article class="bg-light pb-5" id="findrisc">
	<header class="bandeau bg-primary">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<h1>Calculer mon risque de diabète à 10 ans avec Findrisc</h1>
					<h2 class="h4 fw-normal">
						Le score <strong>Findrisc</strong> (ou Findrisk), vous permet de calculer votre
						<strong>risque de développer un diabète</strong> (de type 2) au cours des 10 prochaines années.
					</h2>
					<p class="text-white-50 small mb-0">
						Dernière mise à jour le <time datetime="2020-11-16">16 novembre 2020</time> par JB
					</p>
				</div>
			</div>
		</div>
	</header>

	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10 col-xl-8">
				{#if !result}
					<header class="card card-body card-over-top mb-3">
						<h2 class="h5 fw-normal mb-3">
							Le score Findrisc a été établi par l'Association Finlandaise du Diabète
							<span lang="en" class="fw-light text-muted">(FInnish Diabetes RIsk SCore)</span>.
						</h2>
						<p class="mb-2">
							Il s'agit du score le mieux validé *. Son utilisation est recommandée par la
							<a
								href="https://www.has-sante.fr/portail/jcms/c_2012494/fr/prevention-et-depistage-du-diabete-de-type-2-et-des-maladies-liees-au-diabete"
								target="_blank"
								rel="nofollow noopener"
							>
								Haute Autorité de Santé
							</a>
							pour repérer les sujets à risque de diabète.
						</p>
						<p class="mb-0">
							C'est pourquoi DiabeClic vous propose gratuitement de <strong>
								calculer votre risque de diabète
							</strong>
							en répondant à 9 questions.
						</p>
						<p class="text-muted small mt-2 mb-0">
							* avec 85% de précision, il est aussi recommandé par la Société Européenne de
							Cardiologie et la Fédération Internationale du Diabète.
						</p>
					</header>
				{:else}
					<section
						class="card card-body card-over-top result-card {riskClass} mb-3"
						id="resultats"
						aria-live="polite"
					>
						<h2 class="h4">Vos résultats</h2>
						<p class="lead mb-1">
							Votre score est de <strong>{result.score} points</strong> (IMC {result.imc
								.toString()
								.replace('.', ',')}).
						</p>
						<p class="lead">{result.summary}</p>
						<p class="mb-2">{result.advice}</p>
						{#if result.recommendLifestyle}
							<p class="mb-0">
								Vous ne pouvez rien faire concernant votre âge ni votre prédisposition génétique.
								Cependant, pour tous les autres facteurs de risque comme le surpoids, l'obésité, la
								sédentarité, vos habitudes alimentaires ou le tabagisme, là, vous pouvez réagir. Vos
								choix de vie peuvent totalement prévenir cette maladie ou tout au moins retarder son
								développement jusqu'à un âge beaucoup plus avancé.
							</p>
						{/if}
					</section>
				{/if}

				<section class="card mb-3">
					{#if result}
						<div class="card-header bg-white">
							<h3 class="h5 mb-0">Réaliser un nouveau questionnaire</h3>
						</div>
					{/if}
					<div class="card-body">
						<form id="form-findrisk" onsubmit={calculate}>
							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">1) Êtes-vous ?</legend>
								<div class="d-flex gap-2">
									<input
										type="radio"
										class="btn-check"
										name="sexe"
										id="homme"
										value="homme"
										bind:group={sexe}
										required
									/>
									<label class="btn btn-choice btn-lg" for="homme">
										<Icon name="mars" size={22} class="me-1" />Homme
									</label>
									<input
										type="radio"
										class="btn-check"
										name="sexe"
										id="femme"
										value="femme"
										bind:group={sexe}
									/>
									<label class="btn btn-choice btn-lg" for="femme">Femme</label>
								</div>
							</fieldset>
							<hr />

							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">2) Quel âge avez-vous ?</legend>
								<div class="d-flex flex-wrap gap-2">
									{#each [{ v: 0, id: 'moins45', l: '< 45 ans' }, { v: 2, id: 'age4554', l: '45-54 ans' }, { v: 3, id: 'age5564', l: '55-64 ans' }, { v: 4, id: 'plus64', l: '64 ans et +' }] as opt (opt.id)}
										<input
											type="radio"
											class="btn-check"
											name="age"
											id={opt.id}
											value={opt.v}
											bind:group={agePoints}
											required
										/>
										<label class="btn btn-choice" for={opt.id}>{opt.l}</label>
									{/each}
								</div>
							</fieldset>
							<hr />

							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">3) Morphologie</legend>
								<div class="row g-3 align-items-center">
									<div class="col-sm-5">
										<label class="col-form-label" for="poids">Votre poids (kg)</label>
									</div>
									<div class="col-sm-4">
										<input
											class="form-control"
											type="number"
											name="poids"
											id="poids"
											min="10"
											max="300"
											step="0.1"
											bind:value={poids}
											required
										/>
									</div>
								</div>
								<div class="row g-3 align-items-center mt-1">
									<div class="col-sm-5">
										<label class="col-form-label" for="taille">Votre taille (cm)</label>
									</div>
									<div class="col-sm-4">
										<input
											class="form-control"
											type="number"
											name="taille"
											id="taille"
											min="100"
											max="250"
											step="1"
											bind:value={taille}
											required
										/>
									</div>
								</div>
							</fieldset>
							<hr />

							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">
									4) Votre tour de taille au niveau du nombril (en centimètres)
								</legend>
								<div class="d-flex flex-wrap gap-2">
									{#each waistOptions as opt (opt.value)}
										<input
											type="radio"
											class="btn-check"
											name="tourtaille"
											id="taille-{opt.value}"
											value={opt.value}
											bind:group={waistPoints}
											required
										/>
										<label class="btn btn-choice" for="taille-{opt.value}">{opt.label}</label>
									{/each}
								</div>
							</fieldset>
							<hr />

							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">
									5) Effectuez-vous au moins 30 minutes d'activité physique par jour ?
								</legend>
								<div class="d-flex gap-2">
									<input
										type="radio"
										class="btn-check"
										name="activite"
										id="activitenon"
										value={2}
										bind:group={activityPoints}
										required
									/>
									<label class="btn btn-choice" for="activitenon">Non</label>
									<input
										type="radio"
										class="btn-check"
										name="activite"
										id="activiteoui"
										value={0}
										bind:group={activityPoints}
									/>
									<label class="btn btn-choice" for="activiteoui">Oui</label>
								</div>
							</fieldset>
							<hr />

							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">
									6) À quelle fréquence mangez-vous des fruits, des légumes ou du pain noir (pain de
									seigle ou pain complet) ?
								</legend>
								<div class="d-flex flex-wrap gap-2">
									<input
										type="radio"
										class="btn-check"
										name="fruits"
										id="fruitquotidien"
										value={0}
										bind:group={fruitsPoints}
										required
									/>
									<label class="btn btn-choice" for="fruitquotidien">Chaque jour</label>
									<input
										type="radio"
										class="btn-check"
										name="fruits"
										id="fruitmoins"
										value={1}
										bind:group={fruitsPoints}
									/>
									<label class="btn btn-choice" for="fruitmoins">Moins souvent</label>
								</div>
							</fieldset>
							<hr />

							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">
									7) Avez-vous déjà pris des médicaments contre l'hypertension artérielle ?
								</legend>
								<div class="d-flex gap-2">
									<input
										type="radio"
										class="btn-check"
										name="HTA"
										id="HTAnon"
										value={0}
										bind:group={htaPoints}
										required
									/>
									<label class="btn btn-choice" for="HTAnon">Non</label>
									<input
										type="radio"
										class="btn-check"
										name="HTA"
										id="HTAoui"
										value={2}
										bind:group={htaPoints}
									/>
									<label class="btn btn-choice" for="HTAoui">Oui</label>
								</div>
							</fieldset>
							<hr />

							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">
									8) Avez-vous déjà eu des prises de sang avec une glycémie à jeun supérieure à 1,10
									g/L ?
								</legend>
								<div class="d-flex gap-2">
									<input
										type="radio"
										class="btn-check"
										name="prediabete"
										id="prediabetenon"
										value={0}
										bind:group={prediabetesPoints}
										required
									/>
									<label class="btn btn-choice" for="prediabetenon">Non</label>
									<input
										type="radio"
										class="btn-check"
										name="prediabete"
										id="prediabeteoui"
										value={5}
										bind:group={prediabetesPoints}
									/>
									<label class="btn btn-choice" for="prediabeteoui">Oui</label>
								</div>
							</fieldset>
							<hr />

							<fieldset class="mb-4">
								<legend class="h6 text-uppercase text-muted">
									9) Y a-t-il déjà eu des cas de diabète dans votre famille (type 1 ou 2) ?
								</legend>
								<div class="d-grid gap-2">
									<input
										type="radio"
										class="btn-check"
										name="ATCD"
										id="ATCDnon"
										value={0}
										bind:group={familyPoints}
										required
									/>
									<label class="btn btn-choice text-start" for="ATCDnon">Non</label>
									<input
										type="radio"
										class="btn-check"
										name="ATCD"
										id="ATCDoui"
										value={3}
										bind:group={familyPoints}
									/>
									<label class="btn btn-choice text-start" for="ATCDoui">
										Oui : grand-parent, tante/oncle ou cousin(e) (ne pas inclure le père, la mère,
										sœur, frère ou enfant)
									</label>
									<input
										type="radio"
										class="btn-check"
										name="ATCD"
										id="ATCDouiPlus"
										value={5}
										bind:group={familyPoints}
									/>
									<label class="btn btn-choice text-start" for="ATCDouiPlus">
										Oui : père, mère, frère, sœur ou votre propre enfant
									</label>
								</div>
							</fieldset>

							<div class="text-center d-flex flex-column flex-sm-row justify-content-center gap-2">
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
				</section>

				{#if result?.recommendLifestyle}
					<section class="card card-body mb-3">
						<h2 class="h5">Les mesures qui réduisent le risque</h2>
						<p class="mb-2">
							Si des membres de votre famille ont un diabète, évitez de prendre du poids au cours
							des années. Le surpoids et l'obésité augmentent considérablement le risque, alors
							qu'un exercice physique régulier le diminue. Réfléchissez aussi à votre alimentation :
							mangez quotidiennement beaucoup de produits riches en céréales ainsi que des légumes.
							Supprimez les matières grasses dures et privilégiez les huiles végétales (colza, noix,
							olive).
						</p>
						<ul class="mb-2">
							{#each FINDRISC_LIFESTYLE_TIPS as tip (tip)}
								<li>{tip}</li>
							{/each}
						</ul>
						<p class="mb-0">
							Les quiz diabeClic sont là pour vous permettre d'adopter un mode de vie plus sain. Ces
							changements ont des bénéfices prouvés sur leur capacité à repousser la survenue d'un
							diabète ou à mieux le contrôler.
						</p>
					</section>
				{/if}

				<p class="text-muted small">
					Outil d'information : il ne remplace pas l'avis de votre médecin. <a href="/prevention">
						Découvrir aussi l'outil de prévention cardiovasculaire
					</a>.
				</p>
			</div>
		</div>
	</div>
</article>
