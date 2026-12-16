import type { Profile, Question } from '#lib/data/schema.ts';
import type { QuizThemeId } from '#lib/content/themes.ts';

/** Number of questions in one quiz run (legacy: 10). */
export const QUIZ_LENGTH = 10;

export type AnswerChoice = 0 | 1 | 2;

export interface QuizSession {
	theme: QuizThemeId;
	profile: Profile | null;
	/** Question ids already served, in order. */
	asked: number[];
	score: number;
	/** Question currently displayed and awaiting an answer, if any. */
	pending: number | null;
}

export function createSession(theme: QuizThemeId, profile: Profile | null = null): QuizSession {
	return { theme, profile, asked: [], score: 0, pending: null };
}

/**
 * Picks the next question for a quiz run.
 *
 * Rules (deliberate cleanup of the legacy behaviour):
 * - general questions (profile = null) are always eligible;
 * - profile-specific questions are only served when the user's profile matches;
 * - `random` draws from general questions of every theme;
 * - already asked questions are avoided; if the pool is exhausted the last question is not repeated
 *   immediately, then any eligible question may be served again;
 * - a theme without any eligible question returns null.
 */
export function pickQuestion(
	pool: readonly Question[],
	options: {
		theme: QuizThemeId;
		profile: Profile | null;
		asked: readonly number[];
		rng?: () => number;
	}
): Question | null {
	const { theme, profile, asked, rng = Math.random } = options;
	const themePool =
		theme === 'random'
			? pool.filter((q) => q.profile === null)
			: pool.filter((q) => q.theme === theme);

	let candidates: Question[];
	if (theme === 'random') {
		candidates = themePool;
	} else if (profile) {
		candidates = themePool.filter((q) => q.profile === null || q.profile === profile);
	} else {
		candidates = themePool.filter((q) => q.profile === null);
	}

	let eligible = candidates.filter((q) => !asked.includes(q.id));
	if (eligible.length === 0) {
		const last = asked[asked.length - 1];
		eligible = candidates.filter((q) => q.id !== last);
	}
	if (eligible.length === 0) return null;

	const index = Math.min(eligible.length - 1, Math.floor(rng() * eligible.length));
	return eligible[index];
}

/** `1` = Vrai, `0` = Faux, `2` = Je ne sais pas. */
export function isCorrectAnswer(question: Pick<Question, 'answer'>, choice: AnswerChoice): boolean {
	if (choice === 2) return false;
	return (choice === 1) === question.answer;
}

export function answerLabel(choice: AnswerChoice): string {
	switch (choice) {
		case 1:
			return 'Vrai';
		case 0:
			return 'Faux';
		case 2:
			return 'Je ne sais pas';
	}
}

export function trueFalseLabel(answer: boolean): string {
	return answer ? 'Vrai' : 'Faux';
}

export function parseChoice(value: FormDataEntryValue | null): AnswerChoice | null {
	if (value === '0') return 0;
	if (value === '1') return 1;
	if (value === '2') return 2;
	return null;
}

/** Feedback sentence shown on the results page (from legacy `appreciation()`). */
export function appreciation(score: number): string {
	if (score < 5) {
		return "C'est un bon début. Le diabète nécessite d'acquérir beaucoup de notions et diabeClic est là pour ça.";
	}
	if (score < 8) {
		return "Vous avez de bonnes connaissances. N'hésitez pas à ré-essayer les différents thèmes puisque de nombreuses questions vous attendent encore.";
	}
	return 'Vous avez de solides connaissances. Des dizaines de questions sont encore là pour vous documenter.';
}

export { computeImc } from '#lib/calculators/imc.ts';
