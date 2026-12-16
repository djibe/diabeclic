import { describe, expect, it } from 'vitest';
import { questions } from '#lib/content/questions.ts';
import {
	appreciation,
	answerLabel,
	computeImc,
	createSession,
	isCorrectAnswer,
	pickQuestion,
	QUIZ_LENGTH,
	trueFalseLabel
} from '#lib/quiz/logic.ts';

describe('quiz logic', () => {
	it('has 10 questions per quiz', () => {
		expect(QUIZ_LENGTH).toBe(10);
	});

	it('picks only questions from the requested theme, avoiding asked ones', () => {
		const asked: number[] = [];
		for (let i = 0; i < 10; i++) {
			const q = pickQuestion(questions, { theme: 'activite', profile: null, asked });
			expect(q).not.toBeNull();
			expect(q!.theme).toBe('activite');
			expect(q!.profile).toBeNull();
			expect(asked).not.toContain(q!.id);
			asked.push(q!.id);
		}
	});

	it('never serves profile-specific questions without the matching profile', () => {
		for (const theme of ['alimentation', 'insuline', 'suivi'] as const) {
			// pick with a deterministic rng sweeping the pool
			for (let n = 0; n < 40; n++) {
				const picked = pickQuestion(questions, {
					theme,
					profile: null,
					asked: [],
					rng: () => n / 40
				});
				expect(picked).not.toBeNull();
				expect(picked!.profile).toBeNull();
			}
		}
	});

	it('serves matching profile questions plus general ones', () => {
		const asked: number[] = [];
		const seen = new Set<number>();
		for (let i = 0; i < 200; i++) {
			const q = pickQuestion(questions, {
				theme: 'insuline',
				profile: 'rapide',
				asked,
				rng: () => (i * 0.6180339887) % 1
			})!;
			seen.add(q.id);
			if (q.profile !== null) expect(q.profile).toBe('rapide');
			asked.push(q.id);
		}
		const rapideIds = questions
			.filter((q) => q.theme === 'insuline' && q.profile === 'rapide')
			.map((q) => q.id);
		expect(rapideIds.every((id) => seen.has(id))).toBe(true);
		expect(seen.size).toBeGreaterThan(50);
		// Profiled questions of other themes/profiles are never served.
		const seenProfiles = new Set(
			questions.filter((q) => seen.has(q.id) && q.profile !== null).map((q) => q.profile)
		);
		expect([...seenProfiles]).toEqual(['rapide']);
	});

	it('random mode draws from every theme but never profiled questions', () => {
		const asked: number[] = [];
		const themes = new Set<string>();
		for (let i = 0; i < 60; i++) {
			const q = pickQuestion(questions, {
				theme: 'random',
				profile: 'neuropathie',
				asked,
				rng: () => (i * 0.37) % 1
			})!;
			expect(q.profile).toBeNull();
			themes.add(q.theme);
			asked.push(q.id);
		}
		expect(themes.size).toBeGreaterThan(1);
	});

	it('falls back to repeating eligible questions when the pool is exhausted', () => {
		const themeQuestions = questions.filter((q) => q.theme === 'traitements');
		const asked = themeQuestions.map((q) => q.id);
		const q = pickQuestion(questions, { theme: 'traitements', profile: null, asked });
		expect(q).not.toBeNull();
		expect(q!.theme).toBe('traitements');
		expect(q!.id).not.toBe(asked[asked.length - 1]);
	});

	it('returns null for a theme without any eligible question', () => {
		expect(pickQuestion(questions, { theme: 'vie', profile: null, asked: [] })).toBeNull();
	});

	it('scores answers correctly', () => {
		expect(isCorrectAnswer({ answer: true }, 1)).toBe(true);
		expect(isCorrectAnswer({ answer: true }, 0)).toBe(false);
		expect(isCorrectAnswer({ answer: false }, 0)).toBe(true);
		expect(isCorrectAnswer({ answer: false }, 1)).toBe(false);
		expect(isCorrectAnswer({ answer: true }, 2)).toBe(false);
		expect(isCorrectAnswer({ answer: false }, 2)).toBe(false);
		expect(answerLabel(1)).toBe('Vrai');
		expect(answerLabel(0)).toBe('Faux');
		expect(answerLabel(2)).toBe('Je ne sais pas');
		expect(trueFalseLabel(true)).toBe('Vrai');
		expect(trueFalseLabel(false)).toBe('Faux');
	});

	it('keeps the legacy appreciation thresholds', () => {
		expect(appreciation(0)).toContain('bon début');
		expect(appreciation(4)).toContain('bon début');
		expect(appreciation(5)).toContain('bonnes connaissances');
		expect(appreciation(7)).toContain('bonnes connaissances');
		expect(appreciation(8)).toContain('solides connaissances');
		expect(appreciation(10)).toContain('solides connaissances');
	});

	it('creates empty sessions', () => {
		expect(createSession('suivi', 'neuropathie')).toEqual({
			theme: 'suivi',
			profile: 'neuropathie',
			asked: [],
			score: 0,
			pending: null
		});
	});

	it('computes IMC from kg and cm', () => {
		expect(computeImc(80, 170)).toBeCloseTo(27.68, 2);
		expect(computeImc(100, 170)).toBeGreaterThan(30);
	});
});
