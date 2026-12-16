<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import { themeStyle } from '#lib/content/themes.ts';
	import { htmlToText } from '#lib/text.ts';
	import { formatDate } from '#lib/format.ts';
	import type { PageProps } from './$types';

	let { data }: PageProps = $props();
	const theme = $derived(data.theme);

	const jsonLd = $derived({
		'@context': 'https://schema.org',
		'@type': 'FAQPage',
		mainEntity: data.items.map((q) => ({
			'@type': 'Question',
			name: q.statement,
			acceptedAnswer: {
				'@type': 'Answer',
				text: htmlToText(q.explanation)
			}
		}))
	});

	function profileSentence(profile: string | null): string | null {
		if (!profile) return null;
		if (profile === 'neuropathie') return 'Question réservée aux patients avec une neuropathie.';
		if (profile === 'rapide') return 'Question réservée aux patients traités par insuline rapide.';
		if (profile === 'obesite') return 'Question réservée aux patients avec une obésité (IMC ≥ 30).';
		return null;
	}
</script>

<Seo
	title="Connaissances validées sur {theme.title} — DiabeClic"
	description="{theme.title} au cours du diabète. Les informations fiables et les recommandations médicales pour les patients avec un diabète type 2"
	path="/education/{theme.id}"
	{jsonLd}
/>

<section class="bg-light pb-5" style={themeStyle(theme.color)}>
	<header class="row bandeau bg-theme mx-0">
		<div class="col-xl-8 mx-auto text-center">
			<span class="icon-circle bg-white text-theme mb-3">
				<Icon name={theme.icon} size={34} />
			</span>
			<h1 class="fw-normal">{theme.listTitle}</h1>
			<p class="h5 mb-0 fw-normal">{theme.listSubtitle}</p>
		</div>
	</header>

	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-10 col-xl-8">
				<p class="text-muted mt-4 mb-3">
					{data.items.length} questions-réponses sur ce thème. Cliquez sur une question pour afficher
					la correction et ses sources.
				</p>
				<div class="faq-list card-over-top">
					{#each data.items as item, index (item.id)}
						<details>
							<summary>
								<span>{index + 1} - {item.statement}</span>
							</summary>
							<div class="faq-body">
								<p
									class="text-center lead mb-2 {item.answer
										? 'faq-true'
										: 'faq-false'} d-flex align-items-center justify-content-center gap-2"
								>
									{#if item.answer}
										Vrai <Icon name="check" size={24} />
									{:else}
										Faux <Icon name="x" size={24} />
									{/if}
								</p>
								{#if profileSentence(item.profile)}
									<p class="text-muted text-center small">{profileSentence(item.profile)}</p>
								{/if}
								<div class="correction text-block">{@html item.explanation}</div>
								<hr />
								<ul class="list-unstyled text-center liste-sources small">
									<li class="text-theme fw-medium">
										Dernière modification le <time datetime={item.updatedAt}>
											{formatDate(item.updatedAt)}
										</time>
									</li>
									{#each item.sources as source (source.id)}
										<li>
											{#if /^https?:\/\//i.test(source.url)}
												<a href={source.url} target="_blank" rel="nofollow noopener">
													{source.title}
												</a>
											{:else}
												{source.title}
											{/if}
										</li>
									{/each}
								</ul>
							</div>
						</details>
					{/each}
				</div>

				<div class="d-flex flex-wrap justify-content-center gap-2 my-5">
					<a href="/" class="btn btn-secondary btn-lg">Retourner à l'accueil</a>
					<a href="/#liste" class="btn btn-secondary btn-lg">Voir d'autres thèmes</a>
					<a href={theme.quizHref} class="btn btn-theme btn-lg">Tester mes connaissances</a>
				</div>
			</div>
		</div>
	</div>
</section>
