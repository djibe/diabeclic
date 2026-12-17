import { readFileSync } from 'node:fs';
import { describe, expect, it } from 'vitest';

/**
 * Palette contrast guardrail.
 * The quiz colors live only in app.scss (see AGENTS.md §9); this test reads that file and
 * enforces the WCAG AA ratios the quiz pages rely on, so a palette tweak cannot silently
 * regress legibility. Thresholds: 4.5:1 for text, 3:1 for UI boundaries / focus rings.
 */

const scss = readFileSync(new URL('./app.scss', import.meta.url), 'utf8');

const WHITE = '#ffffff';

function normalizeHex(hex: string): string {
	const value = hex.trim().toLowerCase();
	if (/^#[0-9a-f]{3}$/.test(value)) {
		return `#${value[1]}${value[1]}${value[2]}${value[2]}${value[3]}${value[3]}`;
	}
	if (/^#[0-9a-f]{6}$/.test(value)) return value;
	throw new Error(`Unsupported color value: ${hex}`);
}

function luminance(hex: string): number {
	const value = normalizeHex(hex);
	const channels = [1, 3, 5].map((i) => parseInt(value.slice(i, i + 2), 16) / 255);
	const [r, g, b] = channels.map((c) => (c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4));
	return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

function contrastRatio(a: string, b: string): number {
	const [lighter, darker] = [luminance(a), luminance(b)].sort((x, y) => y - x);
	return (lighter + 0.05) / (darker + 0.05);
}

/** Extracts `'name': (#hex, ...)` tuples from a Sass map declared as `$mapName: ( ... );`. */
function parseColorMap(mapName: string): Record<string, string[]> {
	const start = scss.indexOf(`$${mapName}: (`);
	if (start === -1) throw new Error(`Sass map $${mapName} not found in app.scss`);
	const end = scss.indexOf('\n);', start);
	const body = scss.slice(start, end);
	const entries: Record<string, string[]> = {};
	for (const match of body.matchAll(/'([a-z]+)':\s*\(([^)]*)\)/g)) {
		const values = match[2]
			.split(',')
			.map((v) => v.trim())
			.filter(Boolean);
		entries[match[1]] = values;
	}
	return entries;
}

/** Reads a custom property hex value declared in `:root`. */
function rootToken(name: string): string {
	const match = scss.match(new RegExp(`--${name}:\\s*(#[0-9a-fA-F]{3,6});`));
	if (!match) throw new Error(`Token --${name} not found in app.scss`);
	return match[1];
}

/** Reads the first hex color of a rule block (e.g. verdict banner backgrounds). */
function firstHexInRule(selector: string): string {
	const start = scss.indexOf(selector);
	if (start === -1) throw new Error(`Rule ${selector} not found in app.scss`);
	const block = scss.slice(start, scss.indexOf('}', start));
	const match = block.match(/#[0-9a-fA-F]{3,6}/);
	if (!match) throw new Error(`No hex color in ${selector}`);
	return match[0];
}

const palette = parseColorMap('theme-colors-custom');
const inks = parseColorMap('theme-inks');
const quizThemes = [
	'alimentation',
	'activite',
	'traitements',
	'insuline',
	'suivi',
	'sexualite',
	'random'
];

describe('theme palette contrast', () => {
	it('keeps the three-value pastel tuples', () => {
		for (const [name, values] of Object.entries(palette)) {
			expect(values, name).toHaveLength(3);
		}
	});

	it('tile text reaches 4.5:1 on every pastel base', () => {
		for (const name of quizThemes) {
			const [base, , text] = palette[name];
			expect(contrastRatio(text, base), `${name}: tile text on base`).toBeGreaterThanOrEqual(4.5);
		}
	});

	it('defines an ink pair for every quiz theme', () => {
		for (const name of quizThemes) {
			expect(inks[name], name).toHaveLength(2);
		}
	});

	it('ink surfaces keep 4.5:1 with their contrast text and as text on white', () => {
		for (const name of quizThemes) {
			const [ink, inkContrast] = inks[name];
			expect(contrastRatio(inkContrast, ink), `${name}: text on ink`).toBeGreaterThanOrEqual(4.5);
			expect(contrastRatio(ink, WHITE), `${name}: ink text on white`).toBeGreaterThanOrEqual(4.5);
		}
	});

	it('semantic inks reach 4.5:1 on white and on their verdict banners', () => {
		expect(contrastRatio(rootToken('success-ink'), WHITE)).toBeGreaterThanOrEqual(4.5);
		expect(contrastRatio(rootToken('danger-ink'), WHITE)).toBeGreaterThanOrEqual(4.5);
		expect(contrastRatio(rootToken('warning-ink'), WHITE)).toBeGreaterThanOrEqual(4.5);
		expect(contrastRatio(rootToken('muted-strong'), WHITE)).toBeGreaterThanOrEqual(4.5);

		expect(
			contrastRatio(rootToken('success-ink'), firstHexInRule('.quiz-verdict.is-correct'))
		).toBeGreaterThanOrEqual(4.5);
		expect(
			contrastRatio(rootToken('danger-ink'), firstHexInRule('.quiz-verdict.is-wrong'))
		).toBeGreaterThanOrEqual(4.5);
		expect(
			contrastRatio(rootToken('warning-ink'), firstHexInRule('.quiz-verdict.is-unsure'))
		).toBeGreaterThanOrEqual(4.5);
	});

	it('choice borders and focus rings reach 3:1 against white', () => {
		expect(contrastRatio(rootToken('choice-border'), WHITE)).toBeGreaterThanOrEqual(3);
		expect(contrastRatio(rootToken('focus-ring'), WHITE)).toBeGreaterThanOrEqual(3);
	});
});
