<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import Breadcrumb from '#lib/components/Breadcrumb.svelte';
	import {
		computePrevention,
		type PreventionResult,
		type PreventionSex
	} from '#lib/calculators/prevention.ts';

	type Reco = { id: string; title: string; detail: string };

	let sexe = $state<PreventionSex | null>(null);
	let age = $state(50);
	let tabac = $state(false);
	let hta = $state(false);
	let heredite = $state(false);
	let preventionSecondaire = $state(false);
	let avcRecent = $state(false);
	let aomi = $state(false);
	let ircModeree = $state(false);
	let ircSevere = $state(false);
	let pressionArterielle = $state(120);
	let cholesterolTotal = $state(4);
	let tourTaille = $state('');
	let atcdFamilialDiabete = $state(false);
	let result = $state<PreventionResult | null>(null);

	const cholG = $derived(
		({ 4: '1.5', 5: '1.9', 6: '2.3', 7: '2.7', 8: '3.1' } as Record<number, string>)[
			cholesterolTotal
		] ?? ''
	);

	const riskClass = $derived(
		!result
			? ''
			: result.risqueCv.level === 'tres_eleve' || result.risqueCv.level === 'eleve'
				? 'result-risk-eleve'
				: result.risqueCv.level === 'modere'
					? 'result-risk-moyen'
					: 'result-risk-faible'
	);

	function calculate(event: SubmitEvent) {
		event.preventDefault();
		if (!sexe) return;
		result = computePrevention({
			sexe,
			age: Number(age) || 0,
			tabac,
			hta,
			heredite,
			pressionArterielle: Number(pressionArterielle) || 0,
			cholesterolTotal: Number(cholesterolTotal) || 0,
			preventionSecondaire,
			avcRecent,
			aomi,
			ircModeree,
			ircSevere,
			tourTaille: tourTaille === '' ? null : (Number(tourTaille) as 0 | 1 | 2 | 3),
			atcdFamilialDiabete
		});
		document.getElementById('resultats')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function reset() {
		result = null;
	}
</script>

{#snippet recoList(items: Reco[])}
	<ul class="list-unstyled mb-0">
		{#each items as item (item.id)}
			<li class="mb-4">
				<h4 class="h6 mb-1">{item.title}</h4>
				<details class="small">
					<summary class="text-primary">En savoir +</summary>
					<p class="mt-2 mb-0">{item.detail}</p>
				</details>
			</li>
		{/each}
	</ul>
{/snippet}

<Seo
	title="Prévention cardiovasculaire par DiabeClic — calculer le risque SCORE"
	description="Calculer la prévention cardiovasculaire idéale pour votre patient non diabétique : échelle SCORE, objectif de LDL, dépistages, vaccinations."
	path="/prevention"
/>

<section class="bg-light pb-5" id="prevention">
	<header class="bandeau bg-primary">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<Breadcrumb items={[{ name: 'Prévention cardiovasculaire' }]} />
					<h1 class="text-uppercase">Prévention cardiovasculaire</h1>
					<h2 class="h4 fw-normal">
						Calculer la prévention cardiovasculaire optimale de la <strong>
							personne non diabétique
						</strong>.
					</h2>
					<p class="text-white-50 small mb-0">
						Dernière mise à jour le <time datetime="2017-07-22">22 juillet 2017</time> par JB
					</p>
				</div>
			</div>
		</div>
	</header>

	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10 col-xl-9">
				{#if !result}
					<div class="card card-body card-over-top mb-3">
						<h2 class="h5 text-uppercase text-center">
							Calculer la prévention cardiovasculaire optimale
						</h2>
						<p class="mb-2">
							Complétez le questionnaire pour connaître le plan personnalisé de soins. Cela prend 1
							minute maximum.<br />
							Cet assistant est réservé à l'évaluation de la
							<strong>personne non diabétique</strong>.
						</p>
						<p class="mb-2">
							<strong>Mise en garde</strong> : l'outil n'a bénéficié d'aucune validation académique.
						</p>
						<p class="mb-0">
							Si la personne est diabétique, utilisez le <a href="/suivi-du-diabete">
								calculateur de suivi du diabète
							</a>.
						</p>
					</div>
				{:else}
					<div
						class="card card-body card-over-top result-card {riskClass} mb-3"
						id="resultats"
						aria-live="polite"
					>
						<h2 class="h4 mb-2">Synthèse</h2>
						<ul class="mb-0">
							{#each result.objectifs as line (line)}
								<li>{line}</li>
							{/each}
						</ul>
					</div>
				{/if}

				{#if result}
					<div class="row g-3 mb-3">
						<div class="col-md-6">
							<div class="card h-100">
								<div class="card-header bg-white">
									<h3 class="h5 text-center mb-0 text-violet">Objectifs thérapeutiques</h3>
								</div>
								<div class="card-body">
									<ul class="mb-0">
										{#each result.objectifs as line (line)}
											<li>{line}</li>
										{/each}
										{#if result.risqueCv.explanation && result.risqueCv.level !== 'indetermine'}
											<li class="text-muted small">{result.risqueCv.explanation}</li>
										{/if}
									</ul>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="card h-100">
								<div class="card-header bg-white">
									<h3 class="h5 text-center mb-0 text-danger">Prévention cardiovasculaire</h3>
								</div>
								<div class="card-body">{@render recoList(result.preventionCv)}</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="card h-100">
								<div class="card-header bg-white">
									<h3 class="h5 text-center mb-0 text-success">Vaccinations</h3>
								</div>
								<div class="card-body">{@render recoList(result.vaccins)}</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="card h-100">
								<div class="card-header bg-white">
									<h3 class="h5 text-center mb-0 text-secondary">Dépistage des cancers</h3>
								</div>
								<div class="card-body">{@render recoList(result.cancers)}</div>
							</div>
						</div>
					</div>
				{/if}

				<div class="card mb-3">
					<div class="card-body">
						{#if result}
							<h3 class="h5 text-secondary mb-3">Compléter un nouveau formulaire</h3>
						{/if}
						<form id="form-prevention" onsubmit={calculate}>
							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">
									1) Facteurs de risque cardiovasculaire
								</legend>
								<div class="row g-2">
									<div class="col-md-6">
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="tabac"
												bind:checked={tabac}
											/>
											<label class="form-check-label" for="tabac">
												Tabac (actif ou sevré depuis moins de 3 ans)
											</label>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-check">
											<input class="form-check-input" type="checkbox" id="HTA" bind:checked={hta} />
											<label class="form-check-label" for="HTA">
												Hypertension artérielle traitée ou non
											</label>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="heredite"
												bind:checked={heredite}
											/>
											<label class="form-check-label" for="heredite">
												Hérédité : ATCD familial au 1er degré d'infarctus du myocarde ou de mort
												subite (homme ≤ 55 ans, femme ≤ 65 ans)
											</label>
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
										min="100"
										max="230"
										step="5"
										bind:value={pressionArterielle}
										required
									/>
									<div class="form-text">
										Moyenne des valeurs tensionnelles sur 2 consultations.
									</div>
								</div>
								<div class="col-md-6">
									<label class="form-label fw-bold" for="cholesterolTotal">
										Cholestérol total (mmol/L)
									</label>
									<input
										class="form-control"
										type="number"
										id="cholesterolTotal"
										min="4"
										max="8"
										step="0.1"
										bind:value={cholesterolTotal}
										required
									/>
									<div class="form-text">Soit environ {cholG} g/L.</div>
								</div>
							</div>

							<div class="row g-3 mb-3 align-items-end">
								<fieldset class="col-md-4">
									<legend class="form-label fw-bold fs-6">Sexe</legend>
									<div class="d-flex gap-2">
										<input
											type="radio"
											class="btn-check"
											name="sexe"
											id="sexem"
											value="Homme"
											bind:group={sexe}
											required
										/>
										<label class="btn btn-choice" for="sexem">Homme</label>
										<input
											type="radio"
											class="btn-check"
											name="sexe"
											id="sexef"
											value="Femme"
											bind:group={sexe}
										/>
										<label class="btn btn-choice" for="sexef">Femme</label>
									</div>
								</fieldset>
								<div class="col-md-4">
									<label class="form-label fw-bold" for="age">Âge (ans)</label>
									<input
										class="form-control"
										type="number"
										id="age"
										min="18"
										max="110"
										step="1"
										bind:value={age}
										required
									/>
								</div>
							</div>

							<fieldset class="mb-3">
								<legend class="h6 text-uppercase text-muted">2) Comorbidités</legend>
								<div class="row g-2">
									<div class="col-md-6">
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="preventionSecondaire"
												bind:checked={preventionSecondaire}
											/>
											<label class="form-check-label" for="preventionSecondaire">
												Prévention secondaire (antécédent d'infarctus du myocarde ou d'AVC)
											</label>
										</div>
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="AVCrecent"
												bind:checked={avcRecent}
											/>
											<label class="form-check-label" for="AVCrecent">
												AVC récent (moins de 6 mois)
											</label>
										</div>
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="AOMI"
												bind:checked={aomi}
											/>
											<label class="form-check-label" for="AOMI">
												Artériopathie oblitérante des membres inférieurs (AOMI)
											</label>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="ircmoderee"
												bind:checked={ircModeree}
											/>
											<label class="form-check-label" for="ircmoderee">
												IRC modérée : DFG (CKD-EPI) de 30 à 59 mL/min/1,73 m²
											</label>
										</div>
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="ircsevere"
												bind:checked={ircSevere}
											/>
											<label class="form-check-label" for="ircsevere">
												IRC sévère ou terminale : DFG &lt; 30 mL/min/1,73 m²
											</label>
										</div>
									</div>
								</div>
							</fieldset>

							<details class="mb-3">
								<summary class="fw-bold">
									Risque de diabète à 9 ans (score DESIR, informations complémentaires)
								</summary>
								<div class="row g-2 mt-2">
									<div class="col-md-6">
										<label class="form-label" for="tourTaille">Tour de taille</label>
										<select class="form-select" id="tourTaille" bind:value={tourTaille}>
											<option value="">Non renseigné</option>
											<option value="0">&lt; 80 cm</option>
											<option value="1">80 - 89 cm</option>
											<option value="2">90 - 99 cm</option>
											<option value="3">≥ 100 cm</option>
										</select>
									</div>
									<div class="col-md-6 d-flex align-items-end">
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												id="ATCDfamilialDiabete"
												bind:checked={atcdFamilialDiabete}
											/>
											<label class="form-check-label" for="ATCDfamilialDiabete">
												Antécédent familial de diabète
											</label>
										</div>
									</div>
								</div>
							</details>

							<div class="text-center d-flex flex-column flex-sm-row justify-content-center gap-2">
								<button type="submit" class="btn btn-primary btn-lg">
									<Icon name="gear" size={18} class="me-2" />Calculer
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

				{#if result}
					<div class="d-flex flex-wrap justify-content-center gap-2 my-4 d-print-none">
						<button type="button" class="btn btn-primary btn-lg" onclick={() => window.print()}>
							<Icon name="printer" size={18} class="me-2" />Imprimer
						</button>
						<a class="btn btn-secondary btn-lg" href="/findrisc">
							Calculer mon risque de diabète (Findrisc)
						</a>
					</div>
				{/if}

				<p class="text-muted small">
					Mises à jour : 22/07/2017 — Échelle SCORE, risque cardiovasculaire HAS, cancers, vaccins,
					AAA. Outil d'information qui ne remplace pas l'avis de votre médecin.
				</p>
			</div>
		</div>
	</div>
</section>
