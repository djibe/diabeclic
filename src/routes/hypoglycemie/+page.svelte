<script lang="ts">
	import { onMount } from 'svelte';
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import Breadcrumb from '#lib/components/Breadcrumb.svelte';

	let dateText = $state('');

	onMount(() => {
		const now = new Date();
		dateText = `${String(now.getDate()).padStart(2, '0')}/${String(now.getMonth() + 1).padStart(2, '0')}/${now.getFullYear()}`;
	});
</script>

<Seo
	title="Diabète, le point sur les hypoglycémies avec le questionnaire validé — DiabeClic"
	description="Les hypoglycémies dégradent la qualité de vie des diabétiques. Ce questionnaire vous aide à faire le point avec votre médecin."
	path="/hypoglycemie"
/>

<section class="bg-light pb-5" id="hypoglycemie">
	<header class="bandeau bg-primary">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<Breadcrumb items={[{ name: 'Hypoglycémies' }]} />
					<h1>Parler des hypoglycémies avec mon médecin</h1>
					<h2 class="h4 fw-normal">
						Les hypoglycémies sont à l'origine d'une dégradation de la <strong>
							qualité de vie
						</strong> de la personne diabétique et de son entourage.
					</h2>
					<p class="lead mb-0">
						Il est donc recommandé d'en reparler <strong>à chaque consultation</strong> avec son médecin.
						DiabeClic vous aide ainsi à faire le point.
					</p>
				</div>
			</div>
		</div>
	</header>

	<article class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10 col-xl-8">
				<div class="card card-over-top">
					<div class="card-body">
						<h2 class="h5">Le questionnaire pour faire le point sur les hypoglycémies</h2>
						<p>
							Les hypoglycémies : il faudrait en reparler systématiquement avec son médecin, pour
							revoir avec lui les signes hypoglycémiques, comment réagir et comprendre la cause de
							ces hypoglycémies.
						</p>
						<p>
							C'est pourquoi nous vous proposons cet auto-questionnaire, recommandé par
							l'Association Américaine du Diabète (ADA) et ici adapté au diabète de type 2.<br />
							Il vous permet de revenir sur vos épisodes hypoglycémiques ; il ne reste ensuite qu'à l'imprimer
							pour en discuter en consultation avec votre médecin.
						</p>
						<hr />

						<form id="form-hypoglycemie" onsubmit={(e) => e.preventDefault()}>
							<p class="my-2 text-muted" id="date">
								{#if dateText}Questionnaire complété le {dateText}{/if}
							</p>

							<fieldset class="mb-3">
								<legend class="fs-6 fw-bold">
									1) Lorsque votre glycémie est basse, à quelle fréquence le ressentez-vous ?
								</legend>
								<div class="d-flex flex-wrap gap-2">
									{#each [{ id: 'ressentijamais', l: 'Jamais' }, { id: 'ressentirarement', l: 'Rarement' }, { id: 'ressentiparfois', l: 'Parfois' }, { id: 'ressentitoujours', l: 'Toujours' }] as opt (opt.id)}
										<input type="radio" class="btn-check" name="ressenti" id={opt.id} required />
										<label class="btn btn-choice" for={opt.id}>{opt.l}</label>
									{/each}
								</div>
							</fieldset>

							<div class="mb-3">
								<label class="form-label fw-bold" for="frequence">
									2) Au cours d'une semaine classique, combien de fois mesurez-vous une glycémie ≤
									0,7 g/L ?
								</label>
								<div class="input-group" style="max-width: 220px;">
									<input
										type="number"
										name="frequence"
										id="frequence"
										class="form-control"
										min="0"
										step="1"
										required
									/>
									<span class="input-group-text">fois</span>
								</div>
							</div>

							<div class="mb-3">
								<label class="form-label fw-bold" for="cause">
									3) Quand vous constatez une hypoglycémie, quelle est la cause habituelle de sa
									survenue ?
								</label>
								<textarea class="form-control" id="cause" name="cause" rows="3"></textarea>
							</div>

							<fieldset class="mb-3">
								<legend class="fs-6 fw-bold">
									4) Combien de fois avez-vous eu une hypoglycémie sévère (resucrage ayant nécessité
									l'intervention d'un tiers) ?
								</legend>
								<div class="row g-2 align-items-center mb-2">
									<label class="col-md-5 col-form-label" for="severevisite">
										Depuis la dernière visite :
									</label>
									<div class="col-md-4">
										<div class="input-group">
											<input
												type="number"
												name="severevisite"
												id="severevisite"
												class="form-control"
												min="0"
												step="1"
												required
											/>
											<span class="input-group-text">fois</span>
										</div>
									</div>
								</div>
								<div class="row g-2 align-items-center">
									<label class="col-md-5 col-form-label" for="severeannee">
										Depuis l'année dernière :
									</label>
									<div class="col-md-4">
										<div class="input-group">
											<input
												type="number"
												name="severeannee"
												id="severeannee"
												class="form-control"
												min="0"
												step="1"
												required
											/>
											<span class="input-group-text">fois</span>
										</div>
									</div>
								</div>
							</fieldset>

							<fieldset class="mb-3">
								<legend class="fs-6 fw-bold">
									5) Combien de fois avez-vous eu une hypoglycémie modérée (troubles de
									concentration, des mouvements avec arrêt des activités en cours mais resucrage
									effectué personnellement) ?
								</legend>
								<div class="row g-2 align-items-center mb-2">
									<label class="col-md-5 col-form-label" for="modereevisite">
										Depuis la dernière visite :
									</label>
									<div class="col-md-4">
										<div class="input-group">
											<input
												type="number"
												name="modereevisite"
												id="modereevisite"
												class="form-control"
												min="0"
												step="1"
												required
											/>
											<span class="input-group-text">fois</span>
										</div>
									</div>
								</div>
								<div class="row g-2 align-items-center">
									<label class="col-md-5 col-form-label" for="modereeannee">
										Depuis l'année dernière :
									</label>
									<div class="col-md-4">
										<div class="input-group">
											<input
												type="number"
												name="modereeannee"
												id="modereeannee"
												class="form-control"
												min="0"
												step="1"
												required
											/>
											<span class="input-group-text">fois</span>
										</div>
									</div>
								</div>
							</fieldset>

							<fieldset class="mb-3">
								<legend class="fs-6 fw-bold">
									6) À quelle fréquence emportez-vous avec vous des doses de resucrage ?
								</legend>
								<div class="d-flex flex-wrap gap-2">
									{#each [{ id: 'dosesjamais', l: 'Jamais' }, { id: 'dosesrarement', l: 'Rarement' }, { id: 'dosesparfois', l: 'Parfois' }, { id: 'dosessouvent', l: 'Souvent' }, { id: 'dosestoujours', l: 'Presque toujours' }] as opt (opt.id)}
										<input type="radio" class="btn-check" name="doses" id={opt.id} required />
										<label class="btn btn-choice" for={opt.id}>{opt.l}</label>
									{/each}
								</div>
							</fieldset>

							<div class="mb-3">
								<label class="form-label fw-bold" for="seuilvaleur">
									7) À quel seuil de glycémie vous resucrez-vous ?
								</label>
								<div class="row g-2 align-items-center">
									<label class="col-md-4 col-form-label" for="seuilvaleur">Moins de :</label>
									<div class="col-md-4">
										<div class="input-group">
											<input
												type="number"
												name="seuil"
												id="seuilvaleur"
												class="form-control"
												min="0"
												step="0.1"
												required
											/>
											<span class="input-group-text">g/L</span>
										</div>
									</div>
								</div>
							</div>

							<fieldset class="mb-3">
								<legend class="fs-6 fw-bold">
									8) Contrôlez-vous votre glycémie avant de conduire ?
								</legend>
								<div class="d-flex flex-wrap gap-2">
									{#each [{ id: 'conduiretoujours', l: 'Oui, toujours' }, { id: 'conduireparfois', l: 'Oui, parfois' }, { id: 'conduirenon', l: 'Non' }] as opt (opt.id)}
										<input type="radio" class="btn-check" name="conduire" id={opt.id} required />
										<label class="btn btn-choice" for={opt.id}>{opt.l}</label>
									{/each}
								</div>
							</fieldset>

							<div class="mb-3">
								<label class="form-label fw-bold" for="prudence">
									9) À quel seuil de glycémie vous dites-vous qu'il n'est plus prudent de conduire ?
								</label>
								<div class="input-group" style="max-width: 240px;">
									<input
										type="number"
										name="prudence"
										id="prudence"
										class="form-control"
										min="0"
										step="0.1"
										required
									/>
									<span class="input-group-text">g/L</span>
								</div>
							</div>

							<fieldset class="mb-3">
								<legend class="fs-6 fw-bold">
									10) Combien de fois avez-vous conduit avec une glycémie ≤ 0,7 g/L ?
								</legend>
								<div class="row g-2 align-items-center mb-2">
									<label class="col-md-5 col-form-label" for="conduitvisite">
										Depuis la dernière visite :
									</label>
									<div class="col-md-4">
										<div class="input-group">
											<input
												type="number"
												name="conduitvisite"
												id="conduitvisite"
												class="form-control"
												min="0"
												step="1"
												required
											/>
											<span class="input-group-text">fois</span>
										</div>
									</div>
								</div>
								<div class="row g-2 align-items-center">
									<label class="col-md-5 col-form-label" for="conduitannee">
										Depuis l'année dernière :
									</label>
									<div class="col-md-4">
										<div class="input-group">
											<input
												type="number"
												name="conduitannee"
												id="conduitannee"
												class="form-control"
												min="0"
												step="1"
												required
											/>
											<span class="input-group-text">fois</span>
										</div>
									</div>
								</div>
							</fieldset>

							<div class="text-center d-print-none my-4">
								<button
									type="button"
									onclick={() => window.print()}
									class="btn btn-primary btn-lg"
									id="envoyer"
								>
									<Icon name="printer" size={20} class="me-2" />Imprimer pour ma consultation
								</button>
							</div>
							<p class="text-muted small text-center d-print-none">
								Ce questionnaire reste dans votre navigateur : rien n'est enregistré ni transmis.
							</p>
						</form>

						<hr />
						<h3 class="h5">Bibliographie utilisée pour vous parler des hypoglycémies</h3>
						<ol class="small mb-0">
							<li class="mb-1">
								<a
									href="https://care.diabetesjournals.org/content/diacare/early/2013/04/12/dc12-2480.full.pdf"
									target="_blank"
									rel="nofollow noopener"
								>
									American Diabetes Association. Hypoglycemia and Diabetes. April 15, 2013 (Anglais)
								</a>
							</li>
							<li class="mb-1">
								<a
									href="https://www.idf.org/managing-type2-diabetes"
									target="_blank"
									rel="nofollow noopener"
								>
									International Diabetes Federation. Recommendations For Managing Type 2 Diabetes In
									Primary Care. 2017 (Anglais)
								</a>
							</li>
							<li>
								<a
									href="https://www.em-consulte.com/showarticlefile/79612/index.pdf"
									target="_blank"
									rel="nofollow noopener"
								>
									Alfediam. L'hypoglycémie du patient diabétique. 1997 (Certaines informations ne
									sont plus à jour)
								</a>
							</li>
						</ol>
					</div>
				</div>
			</div>
		</div>
	</article>
</section>
