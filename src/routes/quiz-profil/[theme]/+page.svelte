<script lang="ts">
	import { enhance } from '$app/forms';
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import { themeStyle } from '#lib/content/themes.ts';
	import type { PageProps } from './$types';

	let { data, form }: PageProps = $props();
	const theme = $derived(data.theme);
</script>

<Seo
	title="Paramétrez votre profil pour le quiz diabète — DiabeClic"
	description="Les quiz sur le diabète peuvent être adaptés à votre profil grâce à un petit questionnaire."
	robots="noindex, follow"
	path={`/quiz-profil/${theme.id}`}
/>

<section class="container page-offset pb-5" style={themeStyle(theme.color)}>
	<header class="text-center mb-4">
		<span class="icon-circle bg-white text-theme mb-3"><Icon name={theme.icon} size={32} /></span>
		<h1 class="article-titre">Complétez votre profil</h1>
		<p class="lead mb-1">Quiz : {theme.title}</p>
		<p class="text-muted mb-0">10 questions, correction immédiate et sources.</p>
	</header>

	<div class="row justify-content-center">
		<div class="col-lg-8 col-xl-6">
			<div class="card p-4 p-md-5">
				<form method="POST" use:enhance>
					{#if form?.error}
						<div class="alert alert-danger" role="alert">{form.error}</div>
					{/if}

					{#if theme.profileKind === 'obesite'}
						<fieldset>
							<legend class="h5">Vos mesures</legend>
							<p class="form-text mt-0 mb-3" id="profil-aide">
								Ces informations servent uniquement à adapter les questions de ce quiz. Elles ne
								sont ni enregistrées ni transmises.
							</p>
							<div class="row g-3">
								<div class="col-sm-6">
									<label class="form-label fw-bold" for="poids">Votre poids (kg)</label>
									<input
										class="form-control form-control-lg"
										type="number"
										name="poids"
										id="poids"
										min="30"
										max="300"
										step="0.1"
										value={form?.values?.poids || '80'}
										aria-describedby="profil-aide"
										required
									/>
								</div>
								<div class="col-sm-6">
									<label class="form-label fw-bold" for="taille">Votre taille (cm)</label>
									<input
										class="form-control form-control-lg"
										type="number"
										name="taille"
										id="taille"
										min="100"
										max="230"
										step="1"
										value={form?.values?.taille || '170'}
										aria-describedby="profil-aide"
										required
									/>
								</div>
							</div>
							<p class="form-text mt-3 mb-0">
								Selon votre indice de masse corporelle, des questions sur le diabète et la chirurgie
								de l'obésité pourront vous être proposées.
							</p>
						</fieldset>
					{:else if theme.profileKind === 'rapide'}
						<fieldset>
							<legend class="h5">Votre traitement</legend>
							<div class="form-check form-check-lg fs-5">
								<input
									class="form-check-input"
									type="checkbox"
									name="profil"
									value="rapide"
									id="profil-rapide"
									aria-describedby="profil-aide"
								/>
								<label class="form-check-label fw-bold" for="profil-rapide">
									J'ai de l'insuline rapide
								</label>
							</div>
							<p class="form-text mt-3 mb-0" id="profil-aide">
								Laissez la case décochée si vous n'avez pas d'insuline rapide (insuline lente seule
								ou autres traitements).
							</p>
						</fieldset>
					{:else if theme.profileKind === 'neuropathie'}
						<fieldset>
							<legend class="h5">Votre santé</legend>
							<div class="form-check form-check-lg fs-5">
								<input
									class="form-check-input"
									type="checkbox"
									name="profil"
									value="neuropathie"
									id="profil-neuropathie"
									aria-describedby="profil-aide"
								/>
								<label class="form-check-label fw-bold" for="profil-neuropathie">
									J'ai une neuropathie diabétique
								</label>
							</div>
							<p class="form-text mt-3 mb-0" id="profil-aide">
								Laissez la case décochée si vous n'avez pas de neuropathie connue.
							</p>
						</fieldset>
					{/if}

					<div class="text-center mt-4 d-flex flex-column flex-sm-row justify-content-center gap-2">
						<button type="submit" class="btn btn-theme btn-lg">Commencer le quiz</button>
						<a class="btn btn-secondary btn-lg" href="/quiz/{theme.id}">Passer cette étape</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>
