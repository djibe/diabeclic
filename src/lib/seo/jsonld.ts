import { htmlToText } from '#lib/text.ts';

export type JsonLdNode = Record<string, unknown>;

/** Serializes a JSON-LD value for an inline script, escaping `<` so content cannot close the tag. */
export function serializeJsonLd(value: unknown): string {
	return JSON.stringify(value).replace(/</g, '\\u003c');
}

export interface BreadcrumbTrailItem {
	name: string;
	/** Absolute URL of the item. Omit for the current (last) page. */
	url?: string;
}

/** Google-compliant BreadcrumbList: `item` holds the URL, omitted on the current page. */
export function breadcrumbJsonLd(items: BreadcrumbTrailItem[]): JsonLdNode {
	return {
		'@context': 'https://schema.org',
		'@type': 'BreadcrumbList',
		itemListElement: items.map((item, index) => ({
			'@type': 'ListItem',
			position: index + 1,
			name: item.name,
			...(item.url ? { item: item.url } : {})
		}))
	};
}

export interface FaqEntry {
	statement: string;
	/** Sanitized HTML from the question bank. */
	explanation: string;
}

/** Builds a FAQPage graph, dropping duplicate statements (the legacy bank contains a few). */
export function faqJsonLd(entries: FaqEntry[]): JsonLdNode {
	const seen = new Set<string>();
	const mainEntity: JsonLdNode[] = [];
	for (const entry of entries) {
		const name = entry.statement.trim();
		if (!name || seen.has(name)) continue;
		seen.add(name);
		mainEntity.push({
			'@type': 'Question',
			name,
			acceptedAnswer: { '@type': 'Answer', text: htmlToText(entry.explanation) }
		});
	}
	return { '@context': 'https://schema.org', '@type': 'FAQPage', mainEntity };
}

export interface SiteIdentity {
	url: string;
	name: string;
	alternateName?: string;
	description: string;
	logoUrl: string;
	sameAs: string[];
}

/** WebSite + Organization graph for the home page, linked through `@id`. */
export function siteGraphJsonLd(identity: SiteIdentity): JsonLdNode {
	const organizationId = `${identity.url}/#organization`;
	return {
		'@context': 'https://schema.org',
		'@graph': [
			{
				'@type': 'WebSite',
				'@id': `${identity.url}/#website`,
				url: `${identity.url}/`,
				name: identity.name,
				inLanguage: 'fr-FR',
				publisher: { '@id': organizationId }
			},
			{
				'@type': 'Organization',
				'@id': organizationId,
				name: identity.name,
				...(identity.alternateName ? { alternateName: identity.alternateName } : {}),
				description: identity.description,
				url: identity.url,
				logo: { '@type': 'ImageObject', url: identity.logoUrl, width: 512, height: 512 },
				sameAs: identity.sameAs
			}
		]
	};
}

export interface MedicalPageInfo {
	url: string;
	name: string;
	description: string;
	/** ISO date (YYYY-MM-DD) of the latest content update. */
	lastReviewed: string;
	siteUrl: string;
}

/** MedicalWebPage node for the Q/A education pages (health content signals). */
export function medicalWebPageJsonLd(page: MedicalPageInfo): JsonLdNode {
	return {
		'@context': 'https://schema.org',
		'@type': 'MedicalWebPage',
		url: page.url,
		name: page.name,
		description: page.description,
		lastReviewed: page.lastReviewed,
		inLanguage: 'fr-FR',
		isPartOf: { '@id': `${page.siteUrl}/#website` },
		about: { '@type': 'MedicalCondition', name: 'Diabète de type 2' },
		audience: { '@type': 'Patient' }
	};
}
