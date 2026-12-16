<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import Breadcrumb from '#lib/components/Breadcrumb.svelte';

	const profiles = [
		{
			title: 'Cardiomyopathie hypertrophique',
			keywords: 'CMH',
			lines: ['Évaluation initiale et suivi (par CPET)']
		},
		{
			title: 'Hypertension artérielle pulmonaire',
			keywords: 'HTAP',
			lines: ['Évaluation initiale et suivi, aggravation des symptômes']
		},
		{
			title: 'Artériopathie oblitérante des membres inférieurs',
			keywords: 'AOMI',
			lines: [
				"Objective la claudication, mesure l'ischémie et la capacité fonctionnelle, guide la prescription d'activité physique adaptée"
			]
		},
		{
			title: 'Hypertension artérielle',
			keywords: 'HTA',
			lines: [
				'- Angor avec ECG de repos normal (dépistage de la cardiopathie ischémique)',
				"- Chez tous les hypertendus pour établir le pronostic et guider la prescription d'activité physique adaptée."
			]
		},
		{
			title: 'Diabète',
			keywords: 'diabétique type 1 ou type 2',
			lines: [
				'- Angor avec ECG de repos normal et interprétable',
				"- Personne sédentaire. Dépiste un angor d'effort et guide la prescription d'activité physique adaptée."
			]
		},
		{
			title: 'Chirurgie vasculaire programmée',
			keywords: '',
			lines: [
				"Considérer l'intérêt de CPET, surtout si patient limité à des efforts faibles à modérés (< 4 METs) OU risque cardio-vasculaire SCORE élevé.",
				'- À revoir'
			]
		},
		{
			title: 'Femmes',
			keywords: '',
			lines: ['Angor chez > 50 ans avec ECG de repos normal']
		},
		{
			title: 'Athlètes',
			keywords: 'sportif',
			lines: [
				'- avec angor voulant poursuivre des activités intenses (> 6 METs) ou compétition.',
				'- Considérer chez athlète asymptomatique avec risque cardio-vasculaire élevé ou très élevé voulant poursuivre des activités physiques intenses',
				"N'est pas recommandé chez athlète asymptomatique avec risque cardio-vasculaire bas."
			]
		},
		{
			title: 'Personnes asymptomatiques',
			keywords: 'population générale',
			lines: [
				'Considérer chez personnes avec risque cardio-vasculaire modéré et ≥ 1 parmi :',
				'- activités à risque (pompier, militaire, policier, pilote, etc.)',
				'- voulant débuter une activité physique intense'
			]
		},
		{
			title: 'Cardiopathie congénitale (adulte et enfant)',
			keywords: 'pédiatrie',
			lines: []
		}
	];

	let query = $state('');

	const filtered = $derived.by(() => {
		const q = query.trim().toLowerCase();
		if (!q) return profiles;
		return profiles.filter((p) =>
			`${p.title} ${p.keywords} ${p.lines.join(' ')}`.toLowerCase().includes(q)
		);
	});
</script>

<Seo
	title="Indications à l'épreuve d'effort en 2019 (recommandations SFC 2018) — DiabeClic"
	description="Profils de patients nécessitant une épreuve d'effort pour rechercher une cardiopathie ischémique, selon les recommandations 2018 de la SFC."
	path="/epreuve-effort"
/>

<section id="epreuveEffort">
	<header class="bandeau bg-primary">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<Breadcrumb items={[{ name: "Épreuve d'effort" }]} />
					<h1>Indications à l'épreuve d'effort en 2019</h1>
					<h2 class="h4 fw-normal">
						Présentation des <strong>recommandations 2018</strong> de cardiologie de la
						<abbr title="Société Française de Cardiologie">SFC</abbr> pour réaliser une épreuve d'effort
						(ou test d'effort).
					</h2>
					<p class="text-white-50 small mb-0">
						Dernière mise à jour le <time datetime="2019-04-26">26 avril 2019</time> par JB
					</p>
				</div>
			</div>
		</div>
	</header>

	<div class="container my-4">
		<div class="row justify-content-center">
			<div class="col-lg-10 col-xl-8">
				<h2 class="h5 fw-normal">
					Profils de patients nécessitant la réalisation d'une épreuve d'effort pour la recherche de
					cardiopathie ischémique sous-jacente.
				</h2>
				<p class="small text-muted">Abréviations : CPET (Cardio-pulmonary Exercise Test)</p>

				<div class="my-3" style="max-width: 420px;">
					<label class="visually-hidden" for="searchinput">Rechercher un profil</label>
					<div class="input-group">
						<span class="input-group-text"><Icon name="info" size={16} /></span>
						<input
							id="searchinput"
							class="form-control"
							type="search"
							placeholder="Rechercher un profil"
							bind:value={query}
						/>
					</div>
				</div>

				<ul class="list-group mb-4" id="searchlist">
					{#each filtered as profile (profile.title)}
						<li class="list-group-item py-3">
							<h3 class="h5 mb-1">{profile.title}</h3>
							{#each profile.lines as line, index (index)}
								<p class="mb-1 {line.startsWith('-') ? '' : 'text-secondary'}">{line}</p>
							{/each}
						</li>
					{:else}
						<li class="list-group-item text-muted">Aucun profil ne correspond à « {query} ».</li>
					{/each}
				</ul>

				<div class="card card-body mt-4">
					<h2 class="h5">Sources</h2>
					<ol class="small mb-0">
						<li>
							<a
								href="https://www.sfcardio.fr/sites/default/files/Groupes/GERS/RECOMMANDATIONS/2018-05-recos_sfc_tests_deffort_2_version_anglaise.pdf"
								target="_blank"
								rel="nofollow noopener"
							>
								Marcadet D-M, et al. French Society of Cardiology guidelines on exercise tests (part
								2): Indications for exercise tests in cardiac diseases. Arch Cardiovasc Dis (2018)
							</a>
						</li>
					</ol>
				</div>
			</div>
		</div>
	</div>
</section>
