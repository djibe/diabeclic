import { site } from '#lib/config/site.ts';

export const prerender = true;

/**
 * Generated from `PUBLIC_SITE_URL` so the sitemap URL can never drift from the canonical origin.
 * Quiz, results and answer pages are `noindex` instead of `Disallow`-ed, so crawlers can read the
 * directive; only the session-only endpoints stay disallowed.
 */
export function GET() {
	const body = [
		'User-agent: *',
		'Disallow: /reponse',
		'Disallow: /resultats',
		'',
		`Sitemap: ${site.url}/sitemap.xml`,
		''
	].join('\n');

	return new Response(body, {
		headers: {
			'Content-Type': 'text/plain; charset=utf-8',
			'Cache-Control': 'public, max-age=3600'
		}
	});
}
