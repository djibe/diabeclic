import { site } from '#lib/config/site.ts';
import { renderSitemap } from '#lib/seo/sitemap.ts';

export const prerender = true;

export function GET() {
	return new Response(renderSitemap(site.url), {
		headers: {
			'Content-Type': 'application/xml; charset=utf-8',
			'Cache-Control': 'public, max-age=3600'
		}
	});
}
