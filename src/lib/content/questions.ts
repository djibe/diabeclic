import {
	questionBankSchema,
	type Profile,
	type Question,
	type QuestionBank,
	type QuestionTheme,
	type Source
} from '#lib/data/schema.ts';
import rawBank from '../data/questions.json';

/**
 * Content source of truth. `questions.json` is generated from `legacy/diabeclic.sql`
 * by `npm run import:sql`; it is validated here once at module load, in dev and at build.
 */
export const questionBank: QuestionBank = questionBankSchema.parse(rawBank);

export const questions: Question[] = questionBank.questions;
export const sources: Source[] = questionBank.sources;

const byId = new Map<number, Question>(questions.map((q) => [q.id, q]));

export function getQuestionById(id: number): Question | undefined {
	return byId.get(id);
}

export function getQuestionsByTheme(theme: QuestionTheme): Question[] {
	return questions.filter((q) => q.theme === theme);
}

export function countQuestionsByTheme(theme: QuestionTheme): number {
	let count = 0;
	for (const q of questions) if (q.theme === theme) count++;
	return count;
}

export interface ThemeStats {
	total: number;
	byTheme: Record<string, number>;
	byProfile: Record<Profile | 'none', number>;
}

export function getStats(): ThemeStats {
	const byTheme: Record<string, number> = {};
	const byProfile: Record<Profile | 'none', number> = {
		neuropathie: 0,
		rapide: 0,
		obesite: 0,
		none: 0
	};
	for (const q of questions) {
		byTheme[q.theme] = (byTheme[q.theme] ?? 0) + 1;
		byProfile[q.profile ?? 'none']++;
	}
	return { total: questions.length, byTheme, byProfile };
}

// Text helpers (htmlToText, truncate) live in `#lib/text.ts` so client components can use them
// without bundling the question bank.
