import { site } from '#lib/config/site.ts';
import { educationThemes } from '#lib/content/themes.ts';

export const prerender = true;

interface Entry {
	path: string;
	changefreq: string;
	priority: string;
	lastmod?: string;
}

export function GET() {
	const entries: Entry[] = [
		{ path: '/', changefreq: 'weekly', priority: '0.9' },
		...educationThemes.map((theme) => ({
			path: `/education/${theme.id}`,
			changefreq: 'weekly',
			priority: '0.7'
		})),
		{ path: '/findrisc', changefreq: 'weekly', priority: '0.7' },
		{ path: '/activite-physique-ipaq', changefreq: 'monthly', priority: '0.7' },
		{ path: '/questionnaire-stop-bang', changefreq: 'monthly', priority: '0.7' },
		{ path: '/hypoglycemie', changefreq: 'monthly', priority: '0.5' },
		{ path: '/suivi-du-diabete', changefreq: 'weekly', priority: '0.8' },
		{ path: '/prevention', changefreq: 'weekly', priority: '0.8' },
		{ path: '/dysfonction-erectile', changefreq: 'monthly', priority: '0.6' },
		{ path: '/epreuve-effort', changefreq: 'monthly', priority: '0.6' }
	];

	const urls = entries
		.map((entry) => {
			const lines = [
				'<url>',
				`  <loc>${site.url}${entry.path === '/' ? '' : entry.path}</loc>`,
				...(entry.lastmod ? [`  <lastmod>${entry.lastmod}</lastmod>`] : []),
				`  <changefreq>${entry.changefreq}</changefreq>`,
				`  <priority>${entry.priority}</priority>`,
				'</url>'
			];
			return lines.join('\n');
		})
		.join('\n');

	const xml = `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${urls}
</urlset>
`;

	return new Response(xml, {
		headers: {
			'Content-Type': 'application/xml; charset=utf-8',
			'Cache-Control': 'public, max-age=3600'
		}
	});
}
