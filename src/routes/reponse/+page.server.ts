import { fail, redirect } from '@sveltejs/kit';
import { getQuizTheme } from '#lib/content/themes.ts';
import { getQuestionById } from '#lib/content/questions.ts';
import { isCorrectAnswer, parseChoice, QUIZ_LENGTH } from '#lib/quiz/logic.ts';
import { readQuizSession, writeQuizSession } from '#lib/quiz/session.server.ts';
import type { Actions, PageServerLoad } from './$types';

export const load: PageServerLoad = ({ cookies }) => {
	const session = readQuizSession(cookies);
	if (!session) redirect(303, '/quiz');
	const theme = getQuizTheme(session.theme);
	if (!theme) redirect(303, '/quiz');
	return { theme };
};

export const actions: Actions = {
	default: async ({ request, cookies }) => {
		const session = readQuizSession(cookies);
		if (!session || session.pending === null) redirect(303, '/quiz');
		const theme = getQuizTheme(session.theme);
		if (!theme) redirect(303, '/quiz');

		const form = await request.formData();
		const questionId = Number(form.get('questionId'));
		const choice = parseChoice(form.get('radioreponse'));

		if (choice === null || questionId !== session.pending) {
			return fail(400, {
				error: 'Réponse invalide. Merci de sélectionner une réponse.',
				theme
			});
		}

		const question = getQuestionById(session.pending);
		if (!question) {
			session.pending = null;
			writeQuizSession(cookies, session);
			redirect(303, `/quiz/${session.theme}`);
		}

		const correct = isCorrectAnswer(question, choice);
		if (correct) session.score += 1;

		session.pending = null;
		writeQuizSession(cookies, session);

		const finished = session.asked.length >= QUIZ_LENGTH;
		return {
			theme,
			questionNumber: session.asked.length,
			userChoice: choice,
			correct,
			question: {
				id: question.id,
				statement: question.statement,
				explanation: question.explanation,
				answer: question.answer,
				updatedAt: question.updatedAt,
				sources: question.sources
			},
			nextHref: finished ? '/resultats' : `/quiz/${session.theme}`,
			nextLabel: finished ? 'Voir le bilan du quiz' : 'Passer à la question suivante'
		};
	}
};
