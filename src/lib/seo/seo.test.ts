import { describe, expect, it } from 'vitest';
import {
	breadcrumbJsonLd,
	faqJsonLd,
	medicalWebPageJsonLd,
	serializeJsonLd,
	siteGraphJsonLd
} from '#lib/seo/jsonld.ts';
import { renderSitemap, sitemapEntries } from '#lib/seo/sitemap.ts';
import { getQuestionsByTheme } from '#lib/content/questions.ts';
import { educationThemes } from '#lib/content/themes.ts';

const isoDate = /^\d{4}-\d{2}-\d{2}$/;

const toolPaths = [
	'/findrisc',
	'/activite-physique-ipaq',
	'/questionnaire-stop-bang',
	'/hypoglycemie',
	'/suivi-du-diabete',
	'/prevention',
	'/dysfonction-erectile',
	'/epreuve-effort'
];

describe('JSON-LD builders', () => {
	it('escapes < so JSON-LD cannot close its own script tag', () => {
		const serialized = serializeJsonLd({ text: '</script><script>alert(1)</script>' });
		expect(serialized).not.toContain('</script>');
		expect(serialized).toContain('\\u003c');
		expect(JSON.parse(serialized)).toEqual({ text: '</script><script>alert(1)</script>' });
	});

	it('builds a breadcrumb trail with item URLs and no item on the current page', () => {
		const jsonLd = breadcrumbJsonLd([
			{ name: 'Accueil', url: 'https://www.diabeclic.com/' },
			{ name: 'Findrisc' }
		]);

		expect(jsonLd['@context']).toBe('https://schema.org');
		expect(jsonLd['@type']).toBe('BreadcrumbList');
		expect(jsonLd.itemListElement).toEqual([
			{ '@type': 'ListItem', position: 1, name: 'Accueil', item: 'https://www.diabeclic.com/' },
			{ '@type': 'ListItem', position: 2, name: 'Findrisc' }
		]);
	});

	it('drops duplicate FAQ statements and flattens HTML answers', () => {
		const jsonLd = faqJsonLd([
			{ statement: 'A', explanation: '<p>Réponse <strong>1</strong></p>' },
			{ statement: 'A', explanation: '<p>Doublon</p>' },
			{ statement: 'B', explanation: 'Réponse 2' }
		]);
		const mainEntity = jsonLd.mainEntity as {
			name: string;
			acceptedAnswer: { '@type': string; text: string };
		}[];

		expect(mainEntity.map((question) => question.name)).toEqual(['A', 'B']);
		expect(mainEntity[0].acceptedAnswer).toEqual({ '@type': 'Answer', text: 'Réponse 1' });
	});

	it('never repeats a statement from the real question bank', () => {
		for (const theme of educationThemes) {
			const items = getQuestionsByTheme(theme.id);
			const mainEntity = faqJsonLd(items).mainEntity as { name: string }[];
			const names = mainEntity.map((question) => question.name);

			expect(names).toHaveLength(new Set(names).size);
			expect(names.length).toBeLessThanOrEqual(items.length);
		}
	});

	it('links the WebSite and Organization nodes through @id', () => {
		const jsonLd = siteGraphJsonLd({
			url: 'https://www.diabeclic.com',
			name: 'DiabeClic',
			alternateName: 'DC',
			description: 'Description',
			logoUrl: 'https://www.diabeclic.com/img/android-chrome-512x512.png',
			sameAs: ['https://www.facebook.com/diabeclic']
		});
		const graph = jsonLd['@graph'] as Record<string, unknown>[];

		expect(jsonLd['@context']).toBe('https://schema.org');
		expect(graph.map((node) => node['@type'])).toEqual(['WebSite', 'Organization']);
		expect(graph[0].publisher).toEqual({ '@id': 'https://www.diabeclic.com/#organization' });
		expect(graph[1].url).toBe('https://www.diabeclic.com');
	});

	it('emits a MedicalWebPage with its review date and condition', () => {
		const jsonLd = medicalWebPageJsonLd({
			url: 'https://www.diabeclic.com/education/alimentation',
			name: 'Connaissances validées sur Alimentation',
			description: 'Description',
			lastReviewed: '2024-01-31',
			siteUrl: 'https://www.diabeclic.com'
		});

		expect(jsonLd['@type']).toBe('MedicalWebPage');
		expect(jsonLd.lastReviewed).toBe('2024-01-31');
		expect(jsonLd.about).toEqual({ '@type': 'MedicalCondition', name: 'Diabète de type 2' });
		expect(jsonLd.isPartOf).toEqual({ '@id': 'https://www.diabeclic.com/#website' });
	});
});

describe('sitemap', () => {
	it('lists every indexable page and never hidden or noindex routes', () => {
		const paths = sitemapEntries().map((entry) => entry.path);

		expect(paths).toContain('/');
		for (const theme of educationThemes) expect(paths).toContain(`/education/${theme.id}`);
		for (const path of toolPaths) expect(paths).toContain(path);

		expect(paths).not.toContain('/education/vie');
		expect(paths).not.toContain('/quiz');
		expect(paths).not.toContain('/mentionslegales');
		expect(new Set(paths).size).toBe(paths.length);
	});

	it('only exposes ISO lastmod values', () => {
		for (const entry of sitemapEntries()) {
			if (entry.lastmod) expect(entry.lastmod).toMatch(isoDate);
		}
	});

	it('renders absolute canonical URLs, home page included', () => {
		const xml = renderSitemap('https://www.diabeclic.com');

		expect(xml).toContain('<loc>https://www.diabeclic.com/</loc>');
		expect(xml).toContain('<loc>https://www.diabeclic.com/education/alimentation</loc>');
		expect(xml).toContain('<lastmod>');
		expect(xml).not.toContain('/education/vie');
		expect(xml.trimEnd().endsWith('</urlset>')).toBe(true);
	});

	it('normalises a base URL with a trailing slash', () => {
		const xml = renderSitemap('https://www.diabeclic.com/');

		expect(xml).toContain('<loc>https://www.diabeclic.com/</loc>');
		expect(xml).not.toContain('diabeclic.com//');
	});
});
