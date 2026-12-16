<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import {
		STOPBANG_RESULTS,
		computeStopBang,
		type StopBangResult
	} from '#lib/calculators/stopbang.ts';

	let sexe = $state<'Homme' | 'Femme' | null>(null);
	let age50 = $state(false);
	let snoring = $state(false);
	let tired = $state(false);
	let observed = $state(false);
	let hypertension = $state(false);
	let poids = $state(70);
	let taille = $state(170);
	let neck = $state(false);
	let result = $state<StopBangResult | null>(null);

	const neckThreshold = $derived(sexe === 'Femme' ? 41 : 43);

	const riskIcon = $derived(
		!result
			? 'alert-circle'
			: result.risk === 'eleve'
				? 'alert-triangle'
				: result.risk === 'moyen'
					? 'alert-circle'
					: 'check-circle'
	);
	const riskColor = $derived(
		!result
			? ''
			: result.risk === 'eleve'
				? 'text-danger'
				: result.risk === 'moyen'
					? 'text-warning-emphasis'
					: 'text-success'
	);
	const riskClass = $derived(
		!result
			? ''
			: result.risk === 'eleve'
				? 'result-risk-eleve'
				: result.risk === 'moyen'
					? 'result-risk-moyen'
					: 'result-risk-faible'
	);

	const switches = $derived([
		{
			id: 'checkbox-age',
			label: '2) Vous avez 50 ans ou plus ?',
			help: '',
			get: () => age50,
			set: (v: boolean) => (age50 = v)
		},
		{
			id: 'checkbox-ronflement',
			label: '3) Ronflez-vous fort ?',
			help: "Suffisamment fort pour qu'on vous entende à travers une porte fermée ou que votre partenaire vous donne des coups de coude parce que vous ronflez la nuit.",
			get: () => snoring,
			set: (v: boolean) => (snoring = v)
		},
		{
			id: 'checkbox-fatigue',
			label: '4) Vous sentez-vous souvent fatigué, épuisé ou somnolent pendant la journée ?',
			help: "Comme par exemple s'endormir au volant.",
			get: () => tired,
			set: (v: boolean) => (tired = v)
		},
		{
			id: 'checkbox-observation',
			label:
				"5) Quelqu'un a-t-il observé que vous arrêtiez de respirer ou que vous vous étouffiez/suffoquiez pendant votre sommeil ?",
			help: '',
			get: () => observed,
			set: (v: boolean) => (observed = v)
		},
		{
			id: 'checkbox-hta',
			label:
				"6) Êtes-vous atteint d'hypertension artérielle ou êtes-vous traité pour ce problème ?",
			help: '',
			get: () => hypertension,
			set: (v: boolean) => (hypertension = v)
		}
	]);

	const jsonLd = {
		'@context': 'https://schema.org',
		'@type': 'WebPage',
		name: 'Connaître mon risque de faire des apnées du sommeil avec STOP BANG',
		inLanguage: 'fr',
		isPartOf: { '@type': 'WebSite', name: 'DiabeClic' }
	};

	function calculate(event: SubmitEvent) {
		event.preventDefault();
		if (!sexe) return;
		result = computeStopBang({
			male: sexe === 'Homme',
			age50,
			snoring,
			tired,
			observed,
			hypertension,
			weightKg: poids,
			heightCm: taille,
			neckCircumference: neck
		});
		document.getElementById('resultats')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function reset() {
		result = null;
	}
</script>

<Seo
	title="Connaître mon risque d'apnées du sommeil avec STOP-BANG — DiabeClic"
	description="Le questionnaire STOP-BANG permet de savoir si vous êtes à risque d'avoir des apnées pendant votre sommeil."
	path="/questionnaire-stop-bang"
	image="/img/og-stopbang.png"
	imageWidth="1200"
	imageHeight="600"
	{jsonLd}
/>

<section class="bg-light pb-5" id="stopbang">
	<header class="bandeau bg-primary">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<h1>Connaître mon risque de faire des apnées du sommeil avec STOP BANG</h1>
					<h2 class="h4 fw-normal">
						Le <strong>questionnaire STOP-BANG</strong> permet de savoir si vous êtes à risque
						d'avoir des
						<strong>apnées pendant votre sommeil</strong>.
					</h2>
					<h3 class="lead">
						Il s'agit du score le plus efficace pour dépister les personnes à risque d'apnée du
						sommeil en seulement 8 questions.
					</h3>
					<p class="text-white-50 small mb-0">
						Dernière mise à jour le <time datetime="2020-12-09">9 décembre 2020</time> par JB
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
						class="card card-body card-over-top result-card {riskClass} mb-3"
						id="resultats"
						aria-live="polite"
					>
						<div class="d-flex align-items-start gap-3 my-2 {riskColor}">
							<Icon name={riskIcon} size={48} />
							<div>
								<h2 class="h4 mb-1">{STOPBANG_RESULTS[result.risk].title}</h2>
								<p class="mb-0 small">
									Score STOP-BANG : <strong>{result.score}/8</strong> (IMC {result.imc
										.toString()
										.replace('.', ',')})
								</p>
							</div>
						</div>
						<hr />
						{#each STOPBANG_RESULTS[result.risk].paragraphs as paragraph (paragraph)}
							<p class="lead fs-6">{paragraph}</p>
						{/each}
						<p class="text-muted small mb-0">
							Pour en savoir plus sur les apnées du sommeil, vous pouvez consulter notre page
							consacrée aux apnées (à venir).
						</p>
					</div>

					<div class="row g-3 mb-3">
						<div class="col-sm">
							<div class="card card-body h-100">
								<h3 class="h5 text-primary">Questionnaire IPAQ</h3>
								<p class="mb-0">Automesure du niveau d'activité physique.</p>
								<a
									href="/activite-physique-ipaq"
									class="stretched-link"
									aria-label="Questionnaire IPAQ"
								></a>
							</div>
						</div>
						<div class="col-sm">
							<div class="card card-body h-100">
								<h3 class="h5 text-primary">Score Findrisc</h3>
								<p class="mb-0">Automesure du risque de survenue de diabète.</p>
								<a href="/findrisc" class="stretched-link" aria-label="Score Findrisc"></a>
							</div>
						</div>
						<div class="col-sm">
							<div class="card card-body h-100">
								<h3 class="h5 text-primary">Suivi du diabète</h3>
								<p class="mb-0">Plan personnalisé de soins pour la personne diabétique.</p>
								<a href="/suivi-du-diabete" class="stretched-link" aria-label="Suivi du diabète"
								></a>
							</div>
						</div>
					</div>
				{/if}

				<div class="card mb-3 {result ? '' : 'card-over-top'}">
					<div class="card-body">
						{#if result}
							<h3 class="h5 text-secondary mb-3">Remplir un nouveau questionnaire STOP-BANG</h3>
						{/if}
						<form id="form-stopbang" onsubmit={calculate}>
							<div class="row align-items-center mb-3">
								<div class="col-sm">
									<p class="fw-bold mb-1">1) Vous êtes ?</p>
								</div>
								<div class="col-sm d-flex justify-content-center gap-2">
									<input
										type="radio"
										class="btn-check"
										name="sexe"
										id="sexem"
										value="Homme"
										bind:group={sexe}
										required
									/>
									<label class="btn btn-choice btn-lg" for="sexem">
										<Icon name="mars" size={22} class="me-1" />Homme
									</label>
									<input
										type="radio"
										class="btn-check"
										name="sexe"
										id="sexef"
										value="Femme"
										bind:group={sexe}
									/>
									<label class="btn btn-choice btn-lg" for="sexef">Femme</label>
								</div>
							</div>

							{#each switches as s (s.id)}
								<hr />
								<div class="row align-items-center mb-3">
									<div class="col-sm">
										<label class="fw-bold mb-1" for={s.id}>{s.label}</label>
										{#if s.help}<p class="small text-muted mb-0">{s.help}</p>{/if}
									</div>
									<div class="col-sm d-flex justify-content-center">
										<div class="form-check form-switch fs-5 ms-4">
											<input
												class="form-check-input"
												type="checkbox"
												role="switch"
												id={s.id}
												checked={s.get()}
												onchange={(e) => s.set(e.currentTarget.checked)}
											/>
											<label class="form-check-label" for={s.id}>{s.get() ? 'OUI' : 'NON'}</label>
										</div>
									</div>
								</div>
							{/each}

							<hr />
							<fieldset class="mb-3">
								<legend class="fw-bold fs-6">7) Morphologie</legend>
								<div class="row g-2 align-items-center">
									<div class="col-md-4">
										<label class="col-form-label" for="poids">Votre poids (kg)</label>
									</div>
									<div class="col-md-4">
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
								<div class="row g-2 align-items-center mt-1">
									<div class="col-md-4">
										<label class="col-form-label" for="taille">Votre taille (cm)</label>
									</div>
									<div class="col-md-4">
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
							<div class="row align-items-center mb-3">
								<div class="col-sm">
									<label class="fw-bold mb-1" for="checkbox-cou">
										8) Votre tour de cou est-il supérieur ou égal à {neckThreshold} cm ?
									</label>
									<p class="small text-muted mb-0">
										Mesuré au niveau de la pomme d'Adam, en centimètres.
									</p>
								</div>
								<div class="col-sm d-flex justify-content-center">
									<div class="form-check form-switch fs-5 ms-4">
										<input
											class="form-check-input"
											type="checkbox"
											role="switch"
											id="checkbox-cou"
											bind:checked={neck}
										/>
										<label class="form-check-label" for="checkbox-cou">
											{neck ? 'OUI' : 'NON'}
										</label>
									</div>
								</div>
							</div>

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

				<div class="card card-body">
					<h2 class="h5">Pourquoi STOP-BANG ?</h2>
					<p>
						STOP-BANG est l'acronyme (anglais) de
						<span lang="en">
							Snoring - Tired - Observed - Pressure - BMI - Age - Neck size - Gender
						</span>, toutes les questions auxquelles vous venez de répondre.
					</p>
					<hr />
					<h3 class="h5">Bibliographie des tests du sommeil</h3>
					<ol class="small mb-0">
						<li class="mb-1">
							<a
								href="http://www.stopbang.ca/"
								hreflang="en-us"
								target="_blank"
								rel="nofollow noopener"
							>
								Le site officiel de recherche sur le questionnaire STOP-BANG
							</a>
						</li>
						<li class="mb-1">
							<a
								href="http://www.stopbang.ca/translation/pdf/frenchbe.pdf"
								target="_blank"
								rel="nofollow noopener"
							>
								Questionnaire STOP-BANG mis à jour officiel en version française
							</a>
						</li>
						<li class="mb-1" lang="en">
							Adapté de Chung F et al. Anesthesiology 2008; 108:812-21, Chung F et al Br J Anaesth
							2012; 108:768–75, Chung F et al J Clin Sleep Med Sept 2014
						</li>
						<li class="mb-1">
							<a
								href="https://ieeexplore.ieee.org/document/8331635"
								target="_blank"
								rel="nofollow noopener"
							>
								Behar JA et al. Sleep Questionnaires in Screening for Obstructive Sleep Apnea
							</a>
						</li>
						<li class="mb-1">
							<a
								href="https://www.ncbi.nlm.nih.gov/pmc/articles/PMC5971053/"
								target="_blank"
								rel="nofollow noopener"
							>
								Amra B et al. Screening Questionnaires for Obstructive Sleep Apnea: An Updated
								Systematic Review. Oman Med J. mai 2018;33(3):184-92.
							</a>
						</li>
						<li>
							<a
								href="https://linkinghub.elsevier.com/retrieve/pii/S1087079216301277"
								target="_blank"
								rel="nofollow noopener"
							>
								Chiu H-Y et al. Diagnostic accuracy of the Berlin questionnaire, STOP-BANG, STOP,
								and Epworth sleepiness scale in detecting obstructive sleep apnea: A bivariate
								meta-analysis. Sleep Med Rev. déc 2017;36:57-70.
							</a>
						</li>
					</ol>
				</div>
			</div>
		</div>
	</div>
</section>
