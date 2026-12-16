<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import { computeIpaq, type IpaqResult } from '#lib/calculators/ipaq.ts';

	let intenseDays = $state(0);
	let intenseHours = $state(0);
	let intenseMinutes = $state(0);
	let moderateDays = $state(0);
	let moderateHours = $state(0);
	let moderateMinutes = $state(0);
	let walkDays = $state(0);
	let walkEpisodes = $state(0);
	let sittingHours = $state(0);
	let sittingMinutes = $state(0);
	let result = $state<IpaqResult | null>(null);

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
				item: { '@type': 'WebPage', name: "Évaluer mon niveau d'activité physique avec l'IPAQ" }
			}
		]
	};

	function calculate(event: SubmitEvent) {
		event.preventDefault();
		result = computeIpaq({
			intenseDays: Number(intenseDays) || 0,
			intenseHours: Number(intenseHours) || 0,
			intenseMinutes: Number(intenseMinutes) || 0,
			moderateDays: Number(moderateDays) || 0,
			moderateHours: Number(moderateHours) || 0,
			moderateMinutes: Number(moderateMinutes) || 0,
			walkDays: Number(walkDays) || 0,
			walkEpisodes: Number(walkEpisodes) || 0,
			sittingHours: Number(sittingHours) || 0,
			sittingMinutes: Number(sittingMinutes) || 0
		});
		document.getElementById('resultats')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	function reset() {
		result = null;
	}
</script>

<Seo
	title="Calculer mon niveau d'activité physique avec le score IPAQ — DiabeClic"
	description="Le questionnaire international IPAQ sur l'activité physique permet de connaître son niveau réel d'activité physique avec quelques questions."
	path="/activite-physique-ipaq"
	{jsonLd}
/>

<div class="bg-light pb-5" id="ipaq">
	<header class="bandeau bg-orange">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8">
					<h1>Évaluer mon niveau d'activité physique avec l'IPAQ</h1>
					<h2 class="h4 fw-normal">
						<strong>Questionnaire d'activité IPAQ,</strong> pour faire le point sur mon activité physique
						de la vie quotidienne.
					</h2>
					<p class="small mb-0">
						Dernière mise à jour le <time datetime="2018-09-27">27 septembre 2018</time> par JB
					</p>
				</div>
			</div>
		</div>
	</header>

	<main class="container">
		<div class="row justify-content-center">
			{#if result}
				<div class="col-md-10 col-xl-8" id="resultats" aria-live="polite">
					<div class="card card-body card-over-top result-card">
						<h2 class="h4 text-center">Mon niveau d'activité physique</h2>
						<p class="text-center mb-2">
							Votre niveau d'activité physique est
							<span class="badge text-bg-info fs-5 align-middle">{result.levelLabel}</span>.
						</p>
						<p class="mb-2">
							Votre énergie dépensée dans la semaine correspond à
							<span class="badge text-bg-info fs-6">{result.mets.toLocaleString('fr-FR')}</span> METs-minutes
							(1 MET = 1 kcal/kg/heure).
						</p>
						<p class="mb-2">
							L'Organisation Mondiale de la Santé recommande une dépense équivalente de
							<span class="badge text-bg-info fs-6">600 à 1200</span> METs-minutes par semaine pour l'entretien
							d'une bonne santé et la prévention des maladies cardio-vasculaires (chez les adultes de
							18 à 64 ans).
						</p>
						<p class="fw-bold mb-0">
							Cela représente un minimum de 150 minutes d'activités d'intensité modérée par semaine.
						</p>
					</div>
				</div>
			{:else}
				<div class="col-md-10 col-xl-8">
					<header class="card card-body card-over-top">
						<h2 class="h5 fw-normal">
							L'<strong>International Physical Activity Questionnaire</strong> est le questionnaire international
							le mieux validé pour estimer son niveau d'activité physique.
						</h2>
						<p class="mb-1">Sa version courte, présentée ici, est tout aussi fiable.</p>
						<p class="mb-0">
							Nous nous intéressons aux différents types d'activités physiques que vous réalisez
							<strong>dans votre vie quotidienne</strong>.<br />
							Les questions suivantes portent sur le temps que vous avez passé à être actif physiquement
							au cours des <strong>7 derniers jours</strong>. Répondez à chacune de ces questions
							même si vous ne vous considérez pas comme une personne active. Les questions
							concernent les activités physiques que vous réalisez au travail, lorsque vous êtes
							chez vous, durant vos déplacements et pendant votre temps libre.
						</p>
					</header>
				</div>
			{/if}

			<div class="col-md-10 col-xl-8 mt-3">
				<form id="form-IPAQ" onsubmit={calculate}>
					<div class="card card-body mb-3">
						<h3 class="h5">1) Activités intenses des 7 derniers jours</h3>
						<p>
							Pensez à toutes les activités intenses que vous avez faites au cours des 7 derniers
							jours. Les activités physiques intenses font référence aux activités qui vous
							demandent un effort physique important et vous font respirer beaucoup plus
							difficilement que normalement. Pensez seulement aux activités que vous avez effectuées
							pendant au moins 10 minutes d'affilée.
						</p>
						<label class="fw-bold" for="intensejours">
							Au cours des 7 derniers jours, combien y a-t-il eu de jours au cours desquels vous
							avez fait des
							<strong>activités physiques intenses</strong> comme porter des charges lourdes, bêcher,
							faire du VTT, de la natation ou jouer au football ?
						</label>
						<div class="row g-2 align-items-center mt-1">
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="7"
										step="1"
										name="intensejours"
										id="intensejours"
										bind:value={intenseDays}
									/>
									<span class="input-group-text">jours</span>
								</div>
							</div>
						</div>
						<p class="fw-bold mt-3 mb-1">
							Au total, combien de temps avez-vous passé à faire des <strong>
								activités intenses au cours des 7 derniers jours ?
							</strong>
						</p>
						<div class="row g-2">
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="70"
										step="1"
										name="intenseheures"
										id="intenseheures"
										bind:value={intenseHours}
									/>
									<span class="input-group-text">heure(s)</span>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="59"
										step="1"
										name="intenseminutes"
										id="intenseminutes"
										bind:value={intenseMinutes}
									/>
									<span class="input-group-text">minute(s)</span>
								</div>
							</div>
						</div>
					</div>

					<div class="card card-body mb-3">
						<h3 class="h5">2) Activités modérées des 7 derniers jours</h3>
						<p>
							Pensez à toutes les activités modérées que vous avez faites au cours des 7 derniers
							jours. Les activités physiques modérées font référence aux activités qui vous
							demandent un effort physique modéré et vous font respirer un peu plus difficilement
							que normalement. Pensez seulement aux activités que vous avez effectuées pendant au
							moins 10 minutes d'affilée (ex : marche rapide, gymnastique ou yoga, tondre la
							pelouse).
						</p>
						<label class="fw-bold" for="modereejours">
							Au cours des 7 derniers jours, combien y a-t-il eu de jours au cours desquels vous
							avez fait des activités physiques modérées comme porter des charges légères, passer
							l'aspirateur, faire du vélo tranquillement ou jouer au volley-ball ? Ne pas inclure la
							marche.
						</label>
						<div class="row g-2 align-items-center mt-1">
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="7"
										step="1"
										name="modereejours"
										id="modereejours"
										bind:value={moderateDays}
									/>
									<span class="input-group-text">jour(s)</span>
								</div>
							</div>
						</div>
						<p class="fw-bold mt-3 mb-1">
							Au total, combien de temps avez-vous passé à faire des <strong>
								activités modérées au cours des 7 derniers jours ?
							</strong>
						</p>
						<div class="row g-2">
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="70"
										step="1"
										name="modereeheures"
										id="modereeheures"
										bind:value={moderateHours}
									/>
									<span class="input-group-text">heure(s)</span>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="59"
										step="1"
										name="modereeminutes"
										id="modereeminutes"
										bind:value={moderateMinutes}
									/>
									<span class="input-group-text">minute(s)</span>
								</div>
							</div>
						</div>
					</div>

					<div class="card card-body mb-3">
						<h3 class="h5">3) La marche des 7 derniers jours</h3>
						<p>
							Pensez au temps que vous avez passé à marcher au moins 10 minutes d'affilée au cours
							des 7 derniers jours. Cela comprend la marche au lycée et à la maison, la marche pour
							vous rendre d'un lieu à un autre, et tout autre type de marche que vous auriez pu
							faire pendant votre temps libre pour la détente, le sport ou les loisirs.
						</p>
						<label class="fw-bold" for="marchejours">
							Au cours des 7 derniers jours, combien y a-t-il eu de jours au cours desquels vous
							avez marché pendant
							<strong>au moins 10 minutes d'affilée</strong> ?
						</label>
						<div class="row g-2 align-items-center mt-1">
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="7"
										step="1"
										name="marchejours"
										id="marchejours"
										bind:value={walkDays}
									/>
									<span class="input-group-text">jour(s)</span>
								</div>
							</div>
						</div>
						<p class="fw-bold mt-3 mb-1">
							Au total, combien d'épisodes de marche <strong>
								d'au moins 10 minutes d'affilée
							</strong>, avez-vous effectués au cours des 7 derniers jours ?
						</p>
						<div class="row g-2 align-items-center">
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="210"
										step="1"
										name="marcheepisodes"
										id="marcheepisodes"
										bind:value={walkEpisodes}
									/>
									<span class="input-group-text">épisodes</span>
								</div>
							</div>
						</div>
					</div>

					<div class="card card-body mb-3">
						<h3 class="h5">4) Temps passé assis au cours des 7 derniers jours</h3>
						<p>
							La dernière question porte sur le temps que vous avez passé assis pendant les jours de
							semaine, au cours des 7 derniers jours. Cela comprend le temps passé assis au lycée, à
							la maison, lorsque vous étudiez et pendant votre temps libre. Il peut s'agir par
							exemple du temps passé assis à un bureau, chez des amis, à lire, à être assis ou
							allongé pour regarder la télévision, devant un écran.
						</p>
						<p class="fw-bold mb-1">
							Au cours des 7 derniers jours, pendant les jours de semaine, combien de temps, en
							moyenne, avez-vous passé
							<strong>assis</strong> ?
						</p>
						<div class="row g-2">
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="70"
										step="1"
										name="assisheures"
										id="assisheures"
										bind:value={sittingHours}
									/>
									<span class="input-group-text">heure(s)</span>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="input-group">
									<input
										class="form-control"
										type="number"
										min="0"
										max="59"
										step="1"
										name="assisminutes"
										id="assisminutes"
										bind:value={sittingMinutes}
									/>
									<span class="input-group-text">minute(s)</span>
								</div>
							</div>
						</div>
						<p class="text-muted small mt-2 mb-0">
							À titre indicatif : le temps passé assis n'entre pas dans le calcul du niveau
							d'activité physique.
						</p>
					</div>

					<div class="text-center my-4 d-flex flex-column flex-sm-row justify-content-center gap-2">
						<button type="submit" class="btn btn-primary btn-lg">
							<Icon name="gear" size={18} class="me-2" />Calculer ma dépense physique
						</button>
						{#if result}
							<button type="button" class="btn btn-secondary btn-lg" onclick={reset}>
								Effacer les résultats
							</button>
						{/if}
					</div>
					<p class="text-muted small text-center">
						Calcul effectué dans votre navigateur : vos réponses ne sont ni enregistrées ni
						transmises.
					</p>
				</form>

				<div class="card card-body mb-4">
					<h2 class="h5">Bibliographie</h2>
					<ol class="small mb-0">
						<li class="mb-1">
							<a
								href="https://www.sfdiabete.org/sites/www.sfdiabete.org/files/files/ressources/1-s2.0-s1262363613000530.pdf"
								target="_blank"
								rel="nofollow noopener"
							>
								SFD 2013 - Activité physique et diabète de type 2
							</a>
						</li>
						<li class="mb-1">
							<a
								href="https://apps.who.int/iris/bitstream/handle/10665/44436/9789242599978_fre.pdf"
								target="_blank"
								rel="nofollow noopener"
							>
								OMS 2010 - Recommandations mondiales sur l'activité physique pour la santé
							</a>
						</li>
						<li>
							<a
								href="https://www.ncbi.nlm.nih.gov/pubmed/12900694"
								target="_blank"
								rel="nofollow noopener"
							>
								Craig CL &amp; Al 2003 - International physical activity questionnaire: 12-country
								reliability and validity
							</a>
						</li>
					</ol>
				</div>
			</div>
		</div>
	</main>
</div>
