<script lang="ts">
	import { onMount } from 'svelte';
	import '@fontsource/roboto/300.css';
	import '@fontsource/roboto/400.css';
	import '@fontsource/roboto/500.css';
	import '@fontsource/roboto/700.css';
	import '@fontsource/montserrat/600.css';
	import '#lib/styles/bootstrap.scss';
	import '#lib/styles/paperkit.scss';
	import '#lib/styles/app.scss';
	import Nav from '#lib/components/Nav.svelte';
	import Footer from '#lib/components/Footer.svelte';
	import type { LayoutProps } from './$types';

	let { data, children }: LayoutProps = $props();

	// Bootstrap's ESM bundle (collapse, dropdown, …) is browser-only: loaded after mount.
	onMount(async () => {
		await import('bootstrap');
	});
</script>

<svelte:head>
	<link rel="apple-touch-icon" sizes="180x180" href="/img/apple-touch-icon.png" />
	<link rel="icon" type="image/png" href="/img/favicon-32x32.png" sizes="32x32" />
	<link rel="icon" type="image/png" href="/img/favicon-16x16.png" sizes="16x16" />
	<link rel="manifest" href="/manifest.webmanifest" />
	<link rel="mask-icon" href="/img/safari-pinned-tab.svg" color="#fb326f" />
	<link rel="shortcut icon" href="/img/favicon.ico" />
</svelte:head>

<Nav />

<main class="flex-grow-1">
	{@render children()}
</main>

<Footer questionCount={data.stats.questionCount} sourceCount={data.stats.sourceCount} />
