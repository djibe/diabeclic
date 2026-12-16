<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';

	const currentYear = new Date().getFullYear();
	let annee = $state(currentYear);
	let trimestre = $state('');
	let siret = $state('');
	let libelle = $state('');
	let copied = $state(false);

	const trimestres = [
		{ value: '10', label: '1er trimestre' },
		{ value: '20', label: '2e trimestre' },
		{ value: '30', label: '3e trimestre' },
		{ value: '40', label: '4e trimestre' },
		{ value: '62', label: 'Régularisation annuelle' }
	];

	function generate(event: SubmitEvent) {
		event.preventDefault();
		if (!/^\d{4}$/.test(String(annee)) || !trimestre || !/^\d{14}$/.test(siret.trim())) return;
		libelle = `99S1${annee}${trimestre}${siret.trim()}`;
		copied = false;
	}

	async function copy() {
		try {
			await navigator.clipboard.writeText(libelle);
			copied = true;
			setTimeout(() => (copied = false), 2000);
		} catch {
			// Clipboard API unavailable: the field stays selectable for manual copy.
		}
	}
</script>

<Seo
	title="Générer le libellé bancaire pour faire un virement à l'URSSAF — DiabeClic"
	description="Générer le libellé pour effectuer un virement à l'URSSAF Nord-Pas-de-Calais."
	robots="noindex, follow"
	path="/virement-urssaf"
/>

<section class="bg-light pb-5" id="urssaf">
	<header class="bandeau bg-primary">
		<div class="container text-center text-white">
			<h1 class="display-4 fw-bold">Virement à l'URSSAF</h1>
		</div>
	</header>

	<div class="container">
		<div class="row justify-content-center">
			<div class="col-12 col-md-10 col-lg-8 col-xl-6">
				<div class="card card-over-top">
					<div class="card-body p-4">
						<p class="lead">
							Ce formulaire édite le commentaire que vous devez associer à votre virement de
							l'URSSAF Nord-Pas-de-Calais. Vous n'avez plus qu'à le coller dans le champ prévu sur
							votre site bancaire.
						</p>

						<form class="py-3" onsubmit={generate}>
							<div class="row mb-3 align-items-center">
								<label for="annee" class="col-sm-3 col-form-label">Année</label>
								<div class="col-sm-5">
									<input
										type="number"
										min="2015"
										max={currentYear + 1}
										step="1"
										name="annee"
										class="form-control"
										id="annee"
										bind:value={annee}
										required
									/>
								</div>
							</div>

							<div class="row mb-3 align-items-center">
								<label for="trimestre" class="col-sm-3 col-form-label">Trimestre</label>
								<div class="col-sm-7">
									<select
										required
										class="form-select"
										name="trimestre"
										id="trimestre"
										bind:value={trimestre}
									>
										<option value="" disabled>Sélectionner le trimestre</option>
										{#each trimestres as t (t.value)}
											<option value={t.value}>{t.label}</option>
										{/each}
									</select>
								</div>
							</div>

							<div class="row mb-3 align-items-center">
								<label for="siret" class="col-sm-3 col-form-label">Siret</label>
								<div class="col-sm-7">
									<input
										type="text"
										class="form-control"
										name="siret"
										id="siret"
										placeholder="Votre numéro de Siret"
										inputmode="numeric"
										pattern="[0-9]{14}"
										title="Votre Siret contient 14 chiffres"
										required
										maxlength="14"
										bind:value={siret}
									/>
								</div>
							</div>

							<div class="pt-4 text-center">
								<button type="submit" class="btn btn-primary btn-lg">
									<Icon name="gear" size={18} class="me-2" />Générer le libellé pour le virement
								</button>
							</div>
						</form>

						{#if libelle}
							<div class="mt-3" aria-live="polite">
								<label for="cle" class="form-label fw-bold">Libellé</label>
								<div class="input-group input-group-lg mb-3">
									<input type="text" class="form-control" id="cle" readonly value={libelle} />
									<button
										class="btn btn-primary"
										type="button"
										onclick={copy}
										title="Copier dans le presse-papier"
									>
										<Icon name="clipboard" size={20} />
										<span class="ms-1">{copied ? 'Copié !' : 'Copier'}</span>
									</button>
								</div>

								<h2 class="h5">Coordonnées bancaires URSSAF</h2>
								<p class="mb-1">RIB : CDN Lille : 30076 02903 10429600200 91</p>
								<p class="mb-1">IBAN : FR76 3007 6029 0310 4296 0020 091</p>
								<p class="mb-1">BIC : NORDFRPP</p>
								<p class="mb-0">Titulaire du compte : Urssaf de Nord – Pas-de-Calais</p>
							</div>
						{/if}
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
