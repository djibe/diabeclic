<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import Breadcrumb from '#lib/components/Breadcrumb.svelte';
	import {
		computeSuivi,
		type SuiviAge75,
		type SuiviBalance,
		type SuiviDiabetesType,
		type SuiviInput,
		type SuiviResult,
		type SuiviSex,
		type SuiviTreatment
	} from '#lib/calculators/suivi.ts';

	let sexe = $state<SuiviSex>('Homme');
	let age = $state(60);
	let anciennete = $state(10);
	let diabete = $state<SuiviDiabetesType>('type2');
	let traitement = $state<SuiviTreatment>('ado');
	let equilibre = $state<SuiviBalance>('equilibre');
	let agePlus75 = $state<SuiviAge75 | null>(null);
	let tabac = $state(false);
	let hta = $state(false);
	let heredite = $state(false);
	let pressionArterielle = $state(130);
	let cholesterolTotal = $state(5);
	let preventionSecondaire = $state(false);
	let idm = $state(false);
	let avcRecent = $state(false);
	let aomi = $state(false);
	let aomiSymptomatique = $state(false);
	let ircModeree = $state(false);
	let ircSevere = $state(false);
	let retinopathie = $state(false);
	let microalbuminurie = $state(false);
	let neuropathie = $state(false);
	let result = $state<SuiviResult | null>(null);

	const grouped = $derived.by(() => {
		const current = result;
		if (!current) return [];
		return current.categories
			.map((category) => ({
				...category,
				items: current.recommendations.filter((r) => r.category === category.id)
			}))
			.filter((section) => section.items.length > 0);
	});

	function calculate(event: SubmitEvent) {
		event.preventDefault();
		const input: SuiviInput = {
			sexe,
			age: Number(age) || 0,
			anciennete,
			diabete,
			traitement,
			equilibre,
			agePlus75: age >= 75 ? (agePlus75 ?? 'fragile') : null,
			tabac,
			hta,
			heredite,
			pressionArterielle: Number(pressionArterielle) || 0,
			cholesterolTotal: Number(cholesterolTotal) || 0,
			preventionSecondaire,
			idm,
			avcRecent,
			aomi,
			aomiSymptomatique,
			ircModeree,
			ircSevere,
			retinopathie,
			microalbuminurie,
			neuropathie
		};
		result = computeSuivi(input);
		document.getElementById('resultats')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function reset() {
		result = null;
	}
</script>

<Seo
	title="Suivi du diabète et plan de soins du patient diabétique — DiabeClic"
	description="Suivi médical optimal du diabète : cholestérol, hypertension, hémoglobine glyquée, vaccins, selon les dernières recommandations."
	path="/suivi-du-diabete"
/>

<article class="bg-light pb-5" id="suivi">
	<header class="bandeau bg-primary">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-9 text-white">
					<Breadcrumb items={[{ name: 'Suivi du diabète' }]} />
					<h1 class="fw-normal">Le suivi du diabète et du patient diabétique</h1>
					<h2 class="h4 fw-normal">
						Le suivi optimal du <strong>diabète</strong> de votre patient d'après les dernières recommandations
						des sociétés savantes.
					</h2>
					<p class="text-white-50 small mb-0">
						Dernière mise à jour le <time datetime="2019-10-21">21 octobre 2019</time> par JB
					</p>
				</div>
			</div>
		</div>
	</header>

	<section class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10 col-xl-9">
				{#if !result}
					<div class="jumbotron card-over-top mb-3">
						<h2 class="h5 mb-3">Calculer le suivi personnalisé du diabète</h2>
						<p class="mb-2">
							Complétez le questionnaire pour connaître le plan personnalisé de soins. Cela prend 1
							minute maximum.<br />
							Cet assistant est réservé à l'évaluation de la personne atteinte de diabète de type 2 (et
							de type 1).
						</p>
						<p class="mb-2">
							<strong>Mise en garde : l'outil n'a bénéficié d'aucune validation académique.</strong>
						</p>
						<p class="mb-0 small text-muted">
							Pour la personne non diabétique, utilisez la <a href="/prevention">
								prévention cardiovasculaire
							</a>.
						</p>
					</div>
				{:else}
					<div class="card card-body card-over-top mb-3" id="resultats" aria-live="polite">
						<div class="row text-center g-3 mb-3">
							<div class="col-6 col-md">
								<div class="small text-muted text-uppercase">Sexe</div>
								<div class="h5 mb-0">{sexe}</div>
							</div>
							<div class="col-6 col-md">
								<div class="small text-muted text-uppercase">Âge</div>
								<div class="h5 mb-0">{age} ans</div>
							</div>
							<div class="col-6 col-md">
								<div class="small text-muted text-uppercase">Diabète</div>
								<div class="h5 mb-0">{diabete === 'type2' ? 'Type 2' : 'Type 1'}</div>
							</div>
							<div class="col-6 col-md">
								<div class="small text-muted text-uppercase">Traitement</div>
								<div class="h5 mb-0">
									{traitement === 'regime'
										? 'Régime seul'
										: traitement === 'ado'
											? 'ADO'
											: 'Insuline'}
								</div>
							</div>
							<div class="col-6 col-md">
								<div class="small text-muted text-uppercase">FRCV</div>
								<div class="h5 mb-0">{result.frcv}</div>
							</div>
						</div>
						<div class="d-flex flex-wrap gap-2 justify-content-center">
							<span class="badge text-bg-danger fs-6">
								Risque cardiovasculaire {result.riskLabel}
							</span>
							{#if result.hba1cTarget}
								<span class="badge text-bg-primary fs-6">HbA1c cible {result.hba1cTarget}</span>
							{/if}
							{#if result.ldlTarget !== null}
								<span class="badge text-bg-secondary fs-6">
									LDL cible &lt; {result.ldlTarget.toString().replace('.', ',')} g/L
								</span>
							{/if}
						</div>
						<p class="small text-muted text-center mt-3 mb-0">{result.riskExplanation}</p>
					</div>
				{/if}

				{#if result}
					<div class="row g-3">
						{#each grouped as section (section.id)}
							<div class="col-lg-6">
								<div class="card h-100">
									<div class="card-header bg-white">
										<h3 class="h5 card-title text-primary mb-0">{section.label}</h3>
									</div>
									<ul class="list-group list-group-flush">
										{#each section.items as item (item.id)}
											<li class="list-group-item py-3">
												<div class="fw-bold mb-1">{@html item.title}</div>
												<details class="small">
													<summary class="text-primary">En savoir +</summary>
													<p class="mt-2 mb-0">{item.detail}</p>
												</details>
											</li>
										{/each}
									</ul>
								</div>
							</div>
						{/each}
					</div>

					<div class="d-flex flex-wrap justify-content-center gap-2 my-4 d-print-none">
						<button type="button" class="btn btn-primary btn-lg" onclick={() => window.print()}>
							<Icon name="printer" size={18} class="me-2" />Imprimer
						</button>
						<button type="button" class="btn btn-secondary btn-lg" onclick={reset}>
							Nouveau formulaire
						</button>
					</div>
				{/if}

				<div class="card mb-4">
					<div class="card-body">
						<form id="form-suivi" onsubmit={calculate}>
							<h3 class="h5 mb-3">
								{result ? 'Compléter un nouveau formulaire' : 'Questionnaire de suivi'}
							</h3>

							<div class="row g-3 mb-3 align-items-end">
								<fieldset class="col-md-4">
									<legend class="form-label fw-bold fs-6">Diabète</legend>
									<div class="d-flex gap-2">
										<input
											type="radio"
											class="btn-check"
											name="diabete"
											id="type2"
											value="type2"
											bind:group={diabete}
										/>
										<label class="btn btn-choice" for="type2">Type 2</label>
										<input
											type="radio"
											class="btn-check"
											name="diabete"
											id="type1"
											value="type1"
											bind:group={diabete}
										/>
										<label class="btn btn-choice" for="type1">Type 1</label>
									</div>
								</fieldset>
								<fieldset class="col-md-4">
									<legend class="form-label fw-bold fs-6">Sexe</legend>
									<div class="d-flex gap-2">
										<input
											type="radio"
											class="btn-check"
											name="sexe"
											id="sexe-h"
											value="Homme"
											bind:group={sexe}
										/>
										<label class="btn btn-choice" for="sexe-h">Homme</label>
										<input
											type="radio"
											class="btn-check"
											name="sexe"
											id="sexe-f"
											value="Femme"
											bind:group={sexe}
										/>
										<label class="btn btn-choice" for="sexe-f">Femme</label>
									</div>
								</fieldset>
								<div class="col-md-4">
									<label class="form-label fw-bold" for="age">Âge (ans)</label>
									<input
										class="form-control"
										type="number"
										id="age"
										name="age"
										min="10"
										max="110"
										step="1"
										bind:value={age}
										required
									/>
								</div>
							</div>

							{#if age >= 75}
								<fieldset class="mb-3">
									<legend class="form-label fw-bold fs-6">
										Personne âgée de 75 ans ou plus : profil gériatrique
									</legend>
									<div class="d-flex flex-wrap gap-2">
										{#each [{ v: 'vigoureux', l: 'Vigoureux', t: 'En bon état de santé, indépendant et bien intégré socialement.' }, { v: 'fragile', l: 'Fragile', t: 'État de santé intermédiaire, à risque de basculer dans la catégorie des malades.' }, { v: 'dependant', l: 'Malade', t: 'Dépendant, en mauvais état de santé en raison d’une polypathologie chronique évoluée.' }] as opt (opt.v)}
											<input
												type="radio"
												class="btn-check"
												name="age_plus75"
												id="profil-{opt.v}"
												value={opt.v}
												bind:group={agePlus75}
												required
											/>
											<label class="btn btn-choice" for="profil-{opt.v}" title={opt.t}>
												{opt.l}
											</label>
										{/each}
									</div>
								</fieldset>
							{/if}

							<fieldset class="mb-3">
								<legend class="form-label fw-bold fs-6">Ancienneté du diabète</legend>
								<div class="d-flex flex-wrap gap-2">
									{#each [{ v: 10, l: '< 10 ans' }, { v: 15, l: '10 à 15 ans' }, { v: 20, l: '15 à 20 ans' }, { v: 21, l: '> 20 ans' }] as opt (opt.v)}
										<input
											type="radio"
											class="btn-check"
											name="anciennete"
											id="anc-{opt.v}"
											value={opt.v}
											bind:group={anciennete}
										/>
										<label class="btn btn-choice" for="anc-{opt.v}">{opt.l}</label>
									{/each}
								</div>
							</fieldset>

							<div class="row g-3 mb-3">
								<fieldset class="col-md-6">
									<legend class="form-label fw-bold fs-6">Traitement</legend>
									<div class="d-flex flex-wrap gap-2">
										{#each [{ v: 'regime', l: 'Régime seul' }, { v: 'ado', l: 'ADO' }, { v: 'insuline', l: 'Insuline' }] as opt (opt.v)}
											<input
												type="radio"
												class="btn-check"
												name="traitement"
												id="ttt-{opt.v}"
												value={opt.v}
												bind:group={traitement}
											/>
											<label class="btn btn-choice" for="ttt-{opt.v}">{opt.l}</label>
										{/each}
									</div>
								</fieldset>
								<fieldset class="col-md-6">
									<legend class="form-label fw-bold fs-6">Équilibre glycémique</legend>
									<div class="d-flex flex-wrap gap-2">
										<input
											type="radio"
											class="btn-check"
											name="equilibre"
											id="equilibre"
											value="equilibre"
											bind:group={equilibre}
										/>
										<label class="btn btn-choice" for="equilibre">Équilibré</label>
										<input
											type="radio"
											class="btn-check"
											name="equilibre"
											id="desequilibre"
											value="desequilibre"
											bind:group={equilibre}
										/>
										<label class="btn btn-choice" for="desequilibre">Déséquilibré</label>
									</div>
								</fieldset>
							</div>

							<fieldset class="mb-3">
								<legend class="form-label fw-bold fs-6">Facteurs de risque cardiovasculaire</legend>
								<div class="row g-2">
									<div class="col-md-4">
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="tabac"
												bind:checked={tabac}
											/>
											<label class="form-check-label" for="tabac">Tabac</label>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-check">
											<input class="form-check-input" type="checkbox" id="HTA" bind:checked={hta} />
											<label class="form-check-label" for="HTA">Hypertension artérielle</label>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="heredite"
												bind:checked={heredite}
											/>
											<label class="form-check-label" for="heredite">Hérédité coronaire</label>
										</div>
									</div>
								</div>
							</fieldset>

							<div class="row g-3 mb-3">
								<div class="col-md-6">
									<label class="form-label fw-bold" for="pressionArterielle">
										Pression artérielle systolique (mmHg)
									</label>
									<input
										class="form-control"
										type="number"
										id="pressionArterielle"
										name="pressionArterielle"
										min="100"
										max="240"
										step="5"
										bind:value={pressionArterielle}
										required
									/>
								</div>
								<div class="col-md-6">
									<label class="form-label fw-bold" for="cholesterolTotal">
										Cholestérol total (mmol/L)
									</label>
									<input
										class="form-control"
										type="number"
										id="cholesterolTotal"
										name="cholesterolTotal"
										min="2"
										max="10"
										step="0.1"
										bind:value={cholesterolTotal}
										required
									/>
								</div>
							</div>

							<fieldset class="mb-3">
								<legend class="form-label fw-bold fs-6">Comorbidités et complications</legend>
								<div class="row g-2">
									{#each [{ id: 'preventionSecondaire', l: 'Prévention secondaire (coronaropathie ou AVC)', b: preventionSecondaire, set: (v: boolean) => (preventionSecondaire = v) }, { id: 'IDM', l: 'Cardiopathie ischémique (IDM avec IC, tronc commun, tritronculaire, IVA proximale)', b: idm, set: (v: boolean) => (idm = v) }, { id: 'AVCrecent', l: 'AVC récent (moins de 6 mois)', b: avcRecent, set: (v: boolean) => (avcRecent = v) }, { id: 'AOMI', l: 'Artériopathie oblitérante des membres inférieurs (AOMI)', b: aomi, set: (v: boolean) => (aomi = v) }, { id: 'AOMISymptomatique', l: 'AOMI symptomatique ou atteinte ≥ 2 territoires artériels', b: aomiSymptomatique, set: (v: boolean) => (aomiSymptomatique = v) }, { id: 'ircmoderee', l: 'IRC modérée : DFG 30 à 59 mL/min/1,73 m²', b: ircModeree, set: (v: boolean) => (ircModeree = v) }, { id: 'ircsevere', l: 'IRC sévère ou terminale : DFG < 30 mL/min/1,73 m²', b: ircSevere, set: (v: boolean) => (ircSevere = v) }, { id: 'retinopathie', l: 'Rétinopathie diabétique', b: retinopathie, set: (v: boolean) => (retinopathie = v) }, { id: 'microalbuminurie', l: 'Microalbuminurie', b: microalbuminurie, set: (v: boolean) => (microalbuminurie = v) }, { id: 'neuropathie', l: 'Neuropathie diabétique', b: neuropathie, set: (v: boolean) => (neuropathie = v) }] as item (item.id)}
										<div class="col-md-6">
											<div class="form-check">
												<input
													class="form-check-input"
													type="checkbox"
													id={item.id}
													checked={item.b}
													onchange={(e) => item.set(e.currentTarget.checked)}
												/>
												<label class="form-check-label" for={item.id}>{item.l}</label>
											</div>
										</div>
									{/each}
								</div>
							</fieldset>

							<div class="text-center d-flex flex-column flex-sm-row justify-content-center gap-2">
								<button type="submit" class="btn btn-primary btn-lg">
									<Icon name="gear" size={18} class="me-2" />Calculer le suivi personnalisé
								</button>
								{#if result}
									<button type="button" class="btn btn-secondary btn-lg" onclick={reset}>
										Effacer les résultats
									</button>
								{/if}
							</div>
							<p class="text-muted small text-center mt-3 mb-0">
								Calcul effectué dans votre navigateur : les données saisies ne sont ni enregistrées
								ni transmises.
							</p>
						</form>
					</div>
				</div>

				<p class="text-muted small">
					Outil d'aide à la décision destiné aux professionnels de santé et aux patients : il ne
					remplace pas l'avis du médecin. Voir aussi la <a href="/prevention">
						prévention cardiovasculaire
					</a>
					et les
					<a href="/education/suivi">questions-réponses sur le suivi du diabète</a>.
				</p>
			</div>
		</div>
	</section>
</article>
