import { educationThemes } from '#lib/content/themes.ts';
import { questions } from '#lib/content/questions.ts';

export interface SitemapEntry {
	path: string;
	changefreq: 'weekly' | 'monthly';
	priority: string;
	/** ISO date (YYYY-MM-DD) of the last content update. */
	lastmod?: string;
}

/**
 * Tool pages and the "Dernière mise à jour" date displayed on each page.
 * Pages without a visible update date omit `lastmod`.
 */
const toolEntries: SitemapEntry[] = [
	{ path: '/findrisc', changefreq: 'weekly', priority: '0.7', lastmod: '2020-11-16' },
	{
		path: '/activite-physique-ipaq',
		changefreq: 'monthly',
		priority: '0.7',
		lastmod: '2018-09-27'
	},
	{
		path: '/questionnaire-stop-bang',
		changefreq: 'monthly',
		priority: '0.7',
		lastmod: '2020-12-09'
	},
	{ path: '/hypoglycemie', changefreq: 'monthly', priority: '0.5' },
	{ path: '/suivi-du-diabete', changefreq: 'weekly', priority: '0.8', lastmod: '2019-10-21' },
	{ path: '/prevention', changefreq: 'weekly', priority: '0.8', lastmod: '2017-07-22' },
	{ path: '/dysfonction-erectile', changefreq: 'monthly', priority: '0.6', lastmod: '2019-06-10' },
	{ path: '/epreuve-effort', changefreq: 'monthly', priority: '0.6', lastmod: '2019-04-26' }
];

function latestUpdate(list: { updatedAt: string }[]): string | undefined {
	let latest: string | undefined;
	for (const item of list) if (!latest || item.updatedAt > latest) latest = item.updatedAt;
	return latest;
}

/** Indexable routes only: noindex pages, quiz routes and the unpublished `vie` theme stay out. */
export function sitemapEntries(): SitemapEntry[] {
	return [
		{ path: '/', changefreq: 'weekly', priority: '0.9', lastmod: latestUpdate(questions) },
		...educationThemes.map((theme) => ({
			path: `/education/${theme.id}`,
			changefreq: 'weekly' as const,
			priority: '0.7',
			lastmod: latestUpdate(questions.filter((q) => q.theme === theme.id))
		})),
		...toolEntries
	];
}

export function renderSitemap(baseUrl: string, entries: SitemapEntry[] = sitemapEntries()): string {
	const origin = baseUrl.replace(/\/+$/, '');
	const urls = entries
		.map((entry) => {
			const lines = [
				'<url>',
				`  <loc>${origin}${entry.path}</loc>`,
				...(entry.lastmod ? [`  <lastmod>${entry.lastmod}</lastmod>`] : []),
				`  <changefreq>${entry.changefreq}</changefreq>`,
				`  <priority>${entry.priority}</priority>`,
				'</url>'
			];
			return lines.join('\n');
		})
		.join('\n');

	return `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${urls}
</urlset>
`;
}
