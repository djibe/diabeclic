import { describe, expect, it } from 'vitest';
import { questionBank, questions, sources } from '#lib/content/questions.ts';
import { htmlToText, truncate } from '#lib/text.ts';

describe('question bank (generated from legacy/diabeclic.sql)', () => {
	it('contains all 283 questions and 58 bibliography sources', () => {
		expect(questions).toHaveLength(283);
		expect(sources).toHaveLength(58);
		expect(questionBank.license).toBe('CC-BY-NC-4.0');
	});

	it('has the expected distribution by theme', () => {
		const counts: Record<string, number> = {};
		for (const q of questions) counts[q.theme] = (counts[q.theme] ?? 0) + 1;
		expect(counts).toEqual({
			alimentation: 80,
			activite: 27,
			insuline: 84,
			sexualite: 16,
			suivi: 61,
			traitements: 15
		});
	});

	it('has the expected distribution by profile', () => {
		expect(questions.filter((q) => q.profile === 'neuropathie')).toHaveLength(9);
		expect(questions.filter((q) => q.profile === 'rapide')).toHaveLength(7);
		expect(questions.filter((q) => q.profile === 'obesite')).toHaveLength(3);
		expect(questions.filter((q) => q.profile === null)).toHaveLength(264);
	});

	it('has unique ids and every question has at least one source', () => {
		expect(new Set(questions.map((q) => q.id)).size).toBe(questions.length);
		for (const q of questions) {
			expect(q.sources.length).toBeGreaterThan(0);
			expect(q.sources.length).toBeLessThanOrEqual(3);
			expect(q.statement.length).toBeGreaterThan(0);
			expect(q.explanation.length).toBeGreaterThan(0);
			expect(q.updatedAt).toMatch(/^\d{4}-\d{2}-\d{2}$/);
		}
	});

	it('only contains sanitized anchors as HTML markup', () => {
		for (const q of questions) {
			const tags = q.explanation.match(/<[^>]*>/g) ?? [];
			for (const tag of tags) {
				expect(tag).toMatch(/^<(\/?a|a href="[^"]+" target="_blank" rel="nofollow noopener")>$/);
			}
			expect(q.explanation).not.toMatch(/javascript:/i);
			expect(q.explanation).not.toMatch(/\r/);
		}
	});

	it('has one Vrai/Faux balanced enough for quiz sessions', () => {
		expect(questions.filter((q) => q.answer).length).toBeGreaterThan(100);
		expect(questions.filter((q) => !q.answer).length).toBeGreaterThan(100);
	});

	it('converts trusted HTML to plain text', () => {
		expect(htmlToText('Un <strong>test</strong><br>avec &lt; 7% &amp; &reg;')).toBe(
			'Un test\navec < 7% & ®'
		);
		expect(truncate('a'.repeat(20), 10)).toBe('aaaaaaaaa…');
	});
});
