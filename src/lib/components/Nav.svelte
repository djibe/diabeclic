<script lang="ts">
	import { page } from '$app/state';
	import Icon from '#lib/components/Icon.svelte';

	let scrolled = $state(false);
	let menuOpen = $state(false);

	const isHome = $derived(page.url.pathname === '/');
	const solid = $derived(!isHome || scrolled || menuOpen);

	const link = (hash: string) => (isHome ? hash : `/${hash}`);

	function onScroll() {
		scrolled = window.scrollY > 60;
	}
</script>

<svelte:window onscroll={onScroll} />

<nav class="navbar navbar-expand-lg fixed-top navbar-dark {solid ? 'bg-primary shadow-sm' : ''}">
	<div class="container-fluid px-lg-4">
		<a class="navbar-brand" href={isHome ? '#page-top' : '/'}>DiabeClic</a>
		<span class="navbar-text d-none d-md-inline ms-2 text-white">
			S'informer sur le diabète <span class="d-none d-lg-inline">type 2</span>
		</span>
		<button
			class="navbar-toggler"
			type="button"
			data-bs-toggle="collapse"
			data-bs-target="#navbar-menu"
			aria-controls="navbar-menu"
			aria-expanded={menuOpen}
			aria-label="Ouvrir le menu"
			onclick={() => (menuOpen = !menuOpen)}
		>
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbar-menu">
			<ul class="navbar-nav ms-auto">
				<li class="nav-item">
					<a class="nav-link text-white" href={link('#page-top')}>
						<Icon name="home" size={18} class="me-1" />Accueil
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href={link('#quiz')}>
						<Icon name="help" size={18} class="me-1" />Quiz
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href={link('#liste')}>
						<Icon name="book" size={18} class="me-1" />Éducation
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href={link('#outils')}>
						<Icon name="gear" size={18} class="me-1" />Nos Outils
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href={link('#contact')}>
						<Icon name="message" size={18} class="me-1" />Contact
					</a>
				</li>
			</ul>
		</div>
	</div>
</nav>
