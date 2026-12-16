/**
 * Client-safe text helpers. Kept separate from `#lib/content/questions.ts` so that pages
 * importing them do not pull the whole 400 KB question bank into the browser bundle.
 */
const entities: Record<string, string> = {
	amp: '&',
	lt: '<',
	gt: '>',
	quot: '"',
	apos: "'",
	nbsp: ' ',
	reg: '®',
	copy: '©'
};

/** Converts the trusted, sanitized explanation HTML into plain text (JSON-LD, meta descriptions). */
export function htmlToText(html: string): string {
	return html
		.replace(/<br\s*\/?>/gi, '\n')
		.replace(/<\/(p|li|h[1-6])>/gi, '\n')
		.replace(/<[^>]+>/g, '')
		.replace(/&([a-z]+);/gi, (m, name: string) => entities[name.toLowerCase()] ?? m)
		.replace(/\n{3,}/g, '\n\n')
		.trim();
}

export function truncate(text: string, max: number): string {
	const clean = text.replace(/\s+/g, ' ').trim();
	if (clean.length <= max) return clean;
	return clean.slice(0, max - 1).trimEnd() + '…';
}
