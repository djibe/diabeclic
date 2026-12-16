import { defineConfig } from 'vitest/config';
import adapter from '@sveltejs/adapter-netlify';
import { sveltekit } from '@sveltejs/kit/vite';

export default defineConfig({
	plugins: [
		sveltekit({
			compilerOptions: {
				// Force runes mode for the project, except for libraries.
				runes: ({ filename }) =>
					filename.split(/[/\\]/).includes('node_modules') ? undefined : true
			},
			// https://svelte.dev/docs/kit/adapter-netlify
			adapter: adapter({
				edge: false,
				nodeVersion: 'nodejs24.x'
			})
		})
	],
	css: {
		preprocessorOptions: {
			scss: {
				// Bootstrap 5.3 still uses legacy Sass color functions / @import internally.
				quietDeps: true,
				silenceDeprecations: ['color-functions', 'import', 'global-builtin']
			}
		}
	},
	test: {
		expect: { requireAssertions: true },
		projects: [
			{
				extends: './vite.config.ts',
				test: {
					name: 'unit',
					environment: 'node',
					include: ['src/**/*.{test,spec}.{js,ts}'],
					exclude: ['src/**/*.svelte.{test,spec}.{js,ts}']
				}
			}
		]
	}
});
