import { expect, test } from '@playwright/test';

const indexablePages = [
	'/',
	'/education/alimentation',
	'/education/sexualite',
	'/findrisc',
	'/activite-physique-ipaq',
	'/questionnaire-stop-bang',
	'/hypoglycemie',
	'/suivi-du-diabete',
	'/prevention',
	'/dysfonction-erectile',
	'/epreuve-effort'
];

interface JsonLdNode {
	'@type'?: string;
	'@context'?: string;
	'@graph'?: { '@type'?: string }[];
	itemListElement?: { position?: number; name?: string; item?: string }[];
	mainEntity?: { name: string }[];
	lastReviewed?: string;
}

/** Flattens every `ld+json` script on the page (single object or top-level array) into nodes. */
function parseJsonLd(scripts: string[]): JsonLdNode[] {
	const nodes: JsonLdNode[] = [];
	for (const text of scripts) {
		const parsed = JSON.parse(text) as JsonLdNode | JsonLdNode[];
		if (Array.isArray(parsed)) nodes.push(...parsed);
		else nodes.push(parsed);
	}
	return nodes;
}

for (const path of indexablePages) {
	test(`${path}: one title, description, canonical, h1 and an indexable robots meta`, async ({
		page
	}) => {
		await page.goto(path);

		await expect(page.locator('title')).toHaveCount(1);
		await expect(page.locator('h1')).toHaveCount(1);
		await expect(page.locator('meta[name="description"]')).toHaveCount(1);

		const description = await page.locator('meta[name="description"]').getAttribute('content');
		expect(description).toBeTruthy();
		expect(description!.length).toBeGreaterThanOrEqual(50);
		expect(description!.length).toBeLessThanOrEqual(160);

		const canonical = page.locator('link[rel="canonical"]');
		await expect(canonical).toHaveCount(1);
		await expect(canonical).toHaveAttribute('href', `https://www.diabeclic.com${path}`);
		await expect(page.locator('meta[property="og:url"]')).toHaveAttribute(
			'content',
			`https://www.diabeclic.com${path}`
		);

		await expect(page.locator('meta[name="robots"]')).toHaveAttribute(
			'content',
			/index, follow, max-image-preview:large/
		);
	});
}

test('quiz flow and utility pages are noindex', async ({ page }) => {
	for (const path of [
		'/quiz',
		'/quiz-profil/alimentation',
		'/mentionslegales',
		'/virement-urssaf'
	]) {
		await page.goto(path);
		await expect(page.locator('meta[name="robots"]')).toHaveAttribute('content', /noindex/);
	}
});

test('404 pages are not canonicalized to the home page', async ({ page }) => {
	const response = await page.goto('/cette-page-nexiste-pas');

	expect(response?.status()).toBe(404);
	await expect(page.locator('link[rel="canonical"]')).toHaveCount(0);
	await expect(page.locator('meta[property="og:url"]')).toHaveCount(0);
	await expect(page.locator('meta[name="robots"]')).toHaveAttribute('content', /noindex/);
});

test('every JSON-LD block is valid JSON', async ({ page }) => {
	for (const path of ['/', '/education/alimentation', '/findrisc']) {
		await page.goto(path);
		const scripts = await page.locator('script[type="application/ld+json"]').allTextContents();

		expect(scripts.length).toBeGreaterThan(0);
		for (const text of scripts) {
			const parsed = JSON.parse(text) as unknown;
			expect(parsed).toBeTruthy();
		}
	}
});

test('tool pages expose a visible breadcrumb backed by URL-based BreadcrumbList', async ({
	page
}) => {
	await page.goto('/findrisc');

	const breadcrumb = page.locator('nav[aria-label="Fil d\'Ariane"]');
	await expect(breadcrumb).toBeVisible();
	await expect(breadcrumb.locator('a')).toHaveAttribute('href', '/');

	const scripts = await page.locator('script[type="application/ld+json"]').allTextContents();
	const nodes = parseJsonLd(scripts);
	const trail = nodes.find((node) => node['@type'] === 'BreadcrumbList');
	const items = trail?.itemListElement ?? [];

	expect(items).toHaveLength(2);
	expect(items[0]).toMatchObject({ name: 'Accueil', item: 'https://www.diabeclic.com/' });
	expect(items[1]?.name).toBe('Findrisc');
	expect(items[1]?.item).toBeUndefined();
});

test('education pages expose FAQPage (without duplicates) and MedicalWebPage', async ({ page }) => {
	await page.goto('/education/alimentation');

	const scripts = await page.locator('script[type="application/ld+json"]').allTextContents();
	const nodes = parseJsonLd(scripts);
	const types = nodes.map((node) => node['@type']);
	expect(types).toContain('FAQPage');
	expect(types).toContain('MedicalWebPage');

	const faq = nodes.find((node) => node['@type'] === 'FAQPage');
	const names = (faq?.mainEntity ?? []).map((question) => question.name);
	expect(names.length).toBeGreaterThan(0);
	expect(names.length).toBe(new Set(names).size);

	const medicalPage = nodes.find((node) => node['@type'] === 'MedicalWebPage');
	expect(medicalPage?.lastReviewed).toMatch(/^\d{4}-\d{2}-\d{2}$/);
});

test('home page exposes the WebSite + Organization graph over https', async ({ page }) => {
	await page.goto('/');

	const scripts = await page.locator('script[type="application/ld+json"]').allTextContents();
	const nodes = parseJsonLd(scripts);
	const graph = nodes[0]?.['@graph'] ?? [];

	expect(nodes[0]?.['@context']).toBe('https://schema.org');
	expect(graph.map((node) => node['@type'])).toEqual(['WebSite', 'Organization']);
});
