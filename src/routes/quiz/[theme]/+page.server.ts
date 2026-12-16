import { error, redirect } from '@sveltejs/kit';
import { getQuizTheme } from '#lib/content/themes.ts';
import { getQuestionById, questions } from '#lib/content/questions.ts';
import { pickQuestion, QUIZ_LENGTH } from '#lib/quiz/logic.ts';
import { readQuizSession, startQuizSession, writeQuizSession } from '#lib/quiz/session.server.ts';
import type { PageServerLoad } from './$types';

export const load: PageServerLoad = ({ params, cookies }) => {
	if (params.theme === 'vie') redirect(302, '/#quiz');
	const theme = getQuizTheme(params.theme);
	if (!theme) error(404, 'Thème de quiz inconnu');

	let session = readQuizSession(cookies);
	// New run when there is no session or the visitor switched theme.
	if (!session || session.theme !== theme.id) {
		session = startQuizSession(cookies, theme.id, null);
	}

	// Quiz finished: the score is waiting on the results page.
	if (session.asked.length >= QUIZ_LENGTH && session.pending === null) {
		redirect(303, '/resultats');
	}

	// Serve a question that was already drawn (page refresh, back navigation).
	if (session.pending === null) {
		const next = pickQuestion(questions, {
			theme: session.theme,
			profile: session.profile,
			asked: session.asked
		});
		if (!next) {
			error(404, "Aucune question n'est disponible pour ce thème pour le moment.");
		}
		session.pending = next.id;
		session.asked.push(next.id);
		writeQuizSession(cookies, session);
	}

	const question = getQuestionById(session.pending);
	if (!question) {
		// Stale cookie referencing a removed question: restart cleanly.
		startQuizSession(cookies, theme.id, session.profile);
		redirect(303, `/quiz/${theme.id}`);
	}

	return {
		theme,
		questionNumber: session.asked.length,
		total: QUIZ_LENGTH,
		// Only what is needed to render the question: the answer and explanation stay on the server.
		question: {
			id: question.id,
			statement: question.statement
		}
	};
};
