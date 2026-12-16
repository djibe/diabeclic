<script lang="ts">
	import { site } from '#lib/config/site.ts';
	import { breadcrumbJsonLd, serializeJsonLd } from '#lib/seo/jsonld.ts';

	interface Item {
		name: string;
		/** Path of an ancestor page. Omit for the current page. */
		href?: string;
	}

	let { items }: { items: Item[] } = $props();

	const trail = $derived([{ name: 'Accueil', href: '/' }, ...items]);

	// The visible trail and the structured data must match: every ancestor gets its absolute URL,
	// the current page is the only item without `item` (Google's BreadcrumbList rule).
	const jsonLdScript = $derived(
		`<script type="application/ld+json">${serializeJsonLd(
			breadcrumbJsonLd(
				trail.map((item, index) => ({
					name: item.name,
					url: item.href && index < trail.length - 1 ? `${site.url}${item.href}` : undefined
				}))
			)
		)}\x3C/script>`
	);
</script>

<svelte:head>
	{@html jsonLdScript}
</svelte:head>

<nav class="breadcrumb-trail mb-3" aria-label="Fil d'Ariane">
	<ol class="breadcrumb mb-0">
		{#each trail as item, index (item.name)}
			{#if item.href && index < trail.length - 1}
				<li class="breadcrumb-item"><a href={item.href}>{item.name}</a></li>
			{:else}
				<li class="breadcrumb-item active" aria-current="page">{item.name}</li>
			{/if}
		{/each}
	</ol>
</nav>
