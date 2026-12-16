<script lang="ts">
	import { onMount } from 'svelte';
	import { contactFormName } from '#lib/config/site.ts';
	import Icon from '#lib/components/Icon.svelte';

	let status = $state<'idle' | 'sending' | 'success' | 'error'>('idle');
	let errorDetail = $state('');
	/** Native (no-JS) Netlify Forms submissions redirect to /?contact=merci#contact. */
	let redirectedSuccess = $state(false);

	onMount(() => {
		// Read on the client only: searchParams are not available during prerendering.
		redirectedSuccess = new URLSearchParams(window.location.search).get('contact') === 'merci';
	});

	const showSuccess = $derived(status === 'success' || (status === 'idle' && redirectedSuccess));

	async function handleSubmit(event: SubmitEvent) {
		event.preventDefault();
		const form = event.currentTarget as HTMLFormElement;
		if (!form.reportValidity()) return;
		const data = new FormData(form);

		// Honeypot: a real visitor never fills this field. Pretend success to bots.
		const honeypot = data.get('bot-field');
		if (typeof honeypot === 'string' && honeypot.trim() !== '') {
			status = 'success';
			return;
		}

		status = 'sending';
		errorDetail = '';
		try {
			const body = Array.from(data.entries())
				.map(([key, value]) => {
					const text = typeof value === 'string' ? value : value.name;
					return `${encodeURIComponent(key)}=${encodeURIComponent(text)}`;
				})
				.join('&');
			const response = await fetch('/', {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body
			});
			if (!response.ok) throw new Error(`HTTP ${response.status}`);
			form.reset();
			status = 'success';
		} catch (error) {
			errorDetail = error instanceof Error ? error.message : String(error);
			status = 'error';
		}
	}
</script>

<div class="bg-marron text-white p-3 p-lg-5 rounded-3">
	{#if showSuccess}
		<div class="text-center py-4" role="status">
			<Icon name="check-circle" size={48} class="mb-3" />
			<h3 class="h4 text-white">Merci de votre intérêt.</h3>
			<p class="lead mb-0">Votre message est bien parti. Nous vous répondrons dès que possible.</p>
		</div>
	{:else}
		<form
			name={contactFormName}
			method="POST"
			action="/?contact=merci#contact"
			data-netlify="true"
			{...{ 'netlify-honeypot': 'bot-field' }}
			id="contact-form"
			class="needs-validation"
			onsubmit={handleSubmit}
		>
			<input type="hidden" name="form-name" value={contactFormName} />
			<p class="honeypot-field" aria-hidden="true">
				<label>
					Ne pas remplir ce champ : <input name="bot-field" tabindex="-1" autocomplete="off" />
				</label>
			</p>

			<div class="mb-3">
				<label class="visually-hidden" for="contact-email">Votre email</label>
				<input
					type="email"
					name="email"
					id="contact-email"
					class="form-control form-control-lg"
					placeholder="VOTRE EMAIL *"
					required
					autocomplete="email"
					maxlength="200"
				/>
			</div>
			<div class="mb-3">
				<label class="visually-hidden" for="contact-message">Votre message</label>
				<textarea
					name="message"
					id="contact-message"
					class="form-control form-control-lg"
					rows="4"
					placeholder="VOTRE MESSAGE *"
					required
					maxlength="3000"></textarea>
			</div>

			{#if status === 'error'}
				<div class="alert alert-danger" role="alert">
					L'envoi du message n'a pas abouti. Vérifiez votre connexion puis réessayez.
					{#if errorDetail}<span class="d-block small mt-1">({errorDetail})</span>{/if}
				</div>
			{/if}

			<div class="text-center">
				<button
					type="submit"
					class="btn btn-primary btn-lg"
					id="envoyer"
					disabled={status === 'sending'}
				>
					{status === 'sending' ? 'Envoi en cours…' : 'Envoyer'}
					<Icon name="send" size={18} class="ms-2" />
				</button>
			</div>
			<p class="small mt-3 mb-0 text-white-50">
				Votre email et votre message sont transmis via Netlify Forms et servent uniquement à vous
				répondre. N'indiquez pas d'information médicale personnelle dans ce formulaire.
			</p>
		</form>
	{/if}
</div>
