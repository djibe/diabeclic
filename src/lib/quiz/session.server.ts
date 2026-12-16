import { createHmac, timingSafeEqual } from 'node:crypto';
import type { Cookies } from '@sveltejs/kit';
import { dev } from '$app/env';
import { SESSION_SECRET } from '$app/env/private';
import type { Profile } from '#lib/data/schema.ts';
import type { QuizThemeId } from '#lib/content/themes.ts';
import { QUIZ_LENGTH, type QuizSession } from '#lib/quiz/logic.ts';

export const QUIZ_COOKIE = 'diabeclic_quiz';
const MAX_AGE = 60 * 60 * 4; // 4 hours

const QUIZ_THEMES: readonly string[] = [
	'alimentation',
	'activite',
	'traitements',
	'insuline',
	'suivi',
	'sexualite',
	'random'
];
const PROFILES: readonly string[] = ['neuropathie', 'rapide', 'obesite'];

function sign(payload: string): string {
	return createHmac('sha256', SESSION_SECRET).update(payload).digest('base64url');
}

function isSession(value: unknown): value is QuizSession {
	if (typeof value !== 'object' || value === null) return false;
	const s = value as Record<string, unknown>;
	if (typeof s.theme !== 'string' || !QUIZ_THEMES.includes(s.theme)) return false;
	if (s.profile !== null && (typeof s.profile !== 'string' || !PROFILES.includes(s.profile)))
		return false;
	if (!Array.isArray(s.asked) || s.asked.length > QUIZ_LENGTH) return false;
	if (!s.asked.every((id) => Number.isInteger(id))) return false;
	if (
		typeof s.score !== 'number' ||
		!Number.isInteger(s.score) ||
		s.score < 0 ||
		s.score > QUIZ_LENGTH
	)
		return false;
	if (s.pending !== null && !Number.isInteger(s.pending)) return false;
	return true;
}

/** Reads and verifies the signed quiz cookie. Returns null when absent, tampered or malformed. */
export function readQuizSession(cookies: Cookies): QuizSession | null {
	const raw = cookies.get(QUIZ_COOKIE);
	if (!raw) return null;
	const separator = raw.lastIndexOf('.');
	if (separator <= 0) return null;
	const payload = raw.slice(0, separator);
	const signature = raw.slice(separator + 1);
	const expected = sign(payload);
	const a = Buffer.from(signature);
	const b = Buffer.from(expected);
	if (a.length !== b.length || !timingSafeEqual(a, b)) return null;
	try {
		const parsed: unknown = JSON.parse(Buffer.from(payload, 'base64url').toString('utf8'));
		return isSession(parsed) ? parsed : null;
	} catch {
		return null;
	}
}

export function writeQuizSession(cookies: Cookies, session: QuizSession): void {
	const payload = Buffer.from(JSON.stringify(session), 'utf8').toString('base64url');
	cookies.set(QUIZ_COOKIE, `${payload}.${sign(payload)}`, {
		path: '/',
		httpOnly: true,
		sameSite: 'lax',
		secure: !dev,
		maxAge: MAX_AGE
	});
}

export function clearQuizSession(cookies: Cookies): void {
	cookies.delete(QUIZ_COOKIE, { path: '/' });
}

export function startQuizSession(
	cookies: Cookies,
	theme: QuizThemeId,
	profile: Profile | null
): QuizSession {
	const session: QuizSession = { theme, profile, asked: [], score: 0, pending: null };
	writeQuizSession(cookies, session);
	return session;
}
