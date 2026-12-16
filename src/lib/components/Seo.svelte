<script lang="ts">
	import { site } from '#lib/config/site.ts';

	interface Props {
		title: string;
		description: string;
		robots?: string;
		/** Path of the page, used to build the canonical and og:url values. */
		path?: string;
		/** Explicit canonical URL (overrides `path`). */
		canonical?: string;
		type?: 'website' | 'article';
		image?: string;
		imageWidth?: string;
		imageHeight?: string;
		jsonLd?: Record<string, unknown> | Record<string, unknown>[];
	}

	let {
		title,
		description,
		robots = 'index, follow',
		path,
		canonical,
		type = 'website',
		image = site.ogImage,
		imageWidth = site.ogImageWidth,
		imageHeight = site.ogImageHeight,
		jsonLd
	}: Props = $props();

	const url = $derived(canonical ?? `${site.url}${path ?? '/'}`);
	const imageUrl = $derived(/^https?:\/\//.test(image) ? image : `${site.url}${image}`);
	const jsonLdScript = $derived(
		jsonLd
			? `<script type="application/ld+json">${JSON.stringify(jsonLd).replace(/</g, '\\u003c')}\x3C/script>`
			: ''
	);
</script>

<svelte:head>
	<title>{title}</title>
	<meta name="description" content={description} />
	<meta name="robots" content={robots} />
	<meta name="author" content={site.author} />
	{#if url}
		<link rel="canonical" href={url} />
		<meta property="og:url" content={url} />
	{/if}
	<meta property="og:site_name" content="DiabeClic, mieux vivre avec un diabète de type 2" />
	<meta property="og:title" content={title} />
	<meta property="og:description" content={description} />
	<meta property="og:type" content={type} />
	<meta property="og:locale" content="fr_FR" />
	<meta property="og:image" content={imageUrl} />
	<meta property="og:image:width" content={imageWidth} />
	<meta property="og:image:height" content={imageHeight} />
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content={title} />
	<meta name="twitter:description" content={description} />
	<meta name="twitter:image" content={imageUrl} />
	{#if jsonLdScript}
		{@html jsonLdScript}
	{/if}
</svelte:head>
