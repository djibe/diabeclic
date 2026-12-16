import { defineEnvVars } from '@sveltejs/kit/env';

/**
 * Environment variables are declared here and imported from `$app/env/private`
 * (server only) or `$app/env/public` (server + browser).
 * See https://svelte.dev/docs/kit/environment-variables and `.env.example`.
 */
export const variables = defineEnvVars({
	PUBLIC_SITE_URL: {
		public: true,
		description: 'Public origin used for canonical URLs, Open Graph tags and the sitemap.',
		schema: (value) =>
			value?.trim() ? value.trim().replace(/\/+$/, '') : 'https://www.diabeclic.com'
	},
	SESSION_SECRET: {
		description:
			'HMAC key used to sign the quiz session cookie. Set a long random value in Netlify.',
		schema: (value) => (value && value.length > 0 ? value : 'diabeclic-local-development-secret')
	}
});
