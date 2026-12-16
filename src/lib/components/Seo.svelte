<script lang="ts">
	import { site } from '#lib/config/site.ts';
	import { serializeJsonLd } from '#lib/seo/jsonld.ts';

	interface Props {
		title: string;
		description: string;
		robots?: string;
		/** Path of the page, used to build the canonical and og:url values. Omit on error pages. */
		path?: string | null;
		/** Explicit canonical URL (overrides `path`). */
		canonical?: string | null;
		type?: 'website' | 'article';
		image?: string;
		imageAlt?: string;
		imageWidth?: string;
		imageHeight?: string;
		/** Publication date (YYYY-MM-DD), emitted as `article:published_time` when `type="article"`. */
		publishedTime?: string;
		/** Update date (YYYY-MM-DD), emitted as `article:modified_time` when `type="article"`. */
		modifiedTime?: string;
		jsonLd?: Record<string, unknown> | Record<string, unknown>[];
	}

	let {
		title,
		description,
		robots = 'index, follow, max-image-preview:large, max-snippet:-1',
		path,
		canonical,
		type = 'website',
		image = site.ogImage,
		imageAlt = site.ogImageAlt,
		imageWidth = site.ogImageWidth,
		imageHeight = site.ogImageHeight,
		publishedTime,
		modifiedTime,
		jsonLd
	}: Props = $props();

	// No `path` and no explicit canonical means "do not canonicalize" (error pages, 404s).
	const url = $derived(canonical ?? (path ? `${site.url}${path}` : null));
	const imageUrl = $derived(/^https?:\/\//.test(image) ? image : `${site.url}${image}`);
	const jsonLdScript = $derived(
		jsonLd ? `<script type="application/ld+json">${serializeJsonLd(jsonLd)}\x3C/script>` : ''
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
	<meta property="og:site_name" content={site.ogSiteName} />
	<meta property="og:title" content={title} />
	<meta property="og:description" content={description} />
	<meta property="og:type" content={type} />
	<meta property="og:locale" content="fr_FR" />
	<meta property="og:image" content={imageUrl} />
	<meta property="og:image:alt" content={imageAlt} />
	<meta property="og:image:width" content={imageWidth} />
	<meta property="og:image:height" content={imageHeight} />
	{#if type === 'article' && publishedTime}
		<meta property="article:published_time" content={publishedTime} />
	{/if}
	{#if type === 'article' && modifiedTime}
		<meta property="article:modified_time" content={modifiedTime} />
	{/if}
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content={title} />
	<meta name="twitter:description" content={description} />
	<meta name="twitter:image" content={imageUrl} />
	<meta name="twitter:image:alt" content={imageAlt} />
	{#if jsonLdScript}
		{@html jsonLdScript}
	{/if}
</svelte:head>
