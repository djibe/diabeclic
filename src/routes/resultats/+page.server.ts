import { redirect } from '@sveltejs/kit';
import { getQuizTheme } from '#lib/content/themes.ts';
import { appreciation, QUIZ_LENGTH } from '#lib/quiz/logic.ts';
import { readQuizSession } from '#lib/quiz/session.server.ts';
import type { PageServerLoad } from './$types';

export const load: PageServerLoad = ({ cookies }) => {
	const session = readQuizSession(cookies);
	if (!session) redirect(303, '/quiz');
	const theme = getQuizTheme(session.theme);
	if (!theme) redirect(303, '/quiz');

	// Not finished yet: finish the pending question or continue the run.
	if (session.pending !== null) redirect(303, `/quiz/${session.theme}`);
	if (session.asked.length < QUIZ_LENGTH) redirect(303, `/quiz/${session.theme}`);

	const score = Math.max(0, Math.min(session.score, QUIZ_LENGTH));
	return {
		score,
		total: QUIZ_LENGTH,
		theme,
		appreciation: appreciation(score),
		/** Link to review the theme's Q/A (not available for the random mode). */
		reviewHref: session.theme === 'random' ? null : `/education/${session.theme}`
	};
};
