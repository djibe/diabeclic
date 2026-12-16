import { error, fail, redirect } from '@sveltejs/kit';
import { getQuizTheme } from '#lib/content/themes.ts';
import { computeImc } from '#lib/quiz/logic.ts';
import { startQuizSession } from '#lib/quiz/session.server.ts';
import type { Actions, PageServerLoad } from './$types';

export const load: PageServerLoad = ({ params }) => {
	if (params.theme === 'vie') redirect(302, '/#quiz');
	const theme = getQuizTheme(params.theme);
	if (!theme) error(404, 'Thème de quiz inconnu');
	// Only themes with a profile step have a pre-quiz page.
	if (!theme.profileKind) redirect(302, `/quiz/${theme.id}`);
	return { theme };
};

function stringValue(value: FormDataEntryValue | null): string {
	return typeof value === 'string' ? value : '';
}

function toNumber(value: FormDataEntryValue | null): number {
	if (typeof value !== 'string' || value.trim() === '') return Number.NaN;
	// Accept both "80.5" and "80,5"
	return Number(value.replace(',', '.'));
}

export const actions: Actions = {
	default: async ({ request, params, cookies }) => {
		const theme = getQuizTheme(params.theme);
		if (!theme || !theme.profileKind) error(404, 'Thème de quiz inconnu');

		const form = await request.formData();

		if (theme.profileKind === 'obesite') {
			// alimentation: IMC = poids (kg) / taille (m)². Legacy bug fixed: height is collected in cm.
			const poids = toNumber(form.get('poids'));
			const taille = toNumber(form.get('taille'));
			if (!Number.isFinite(poids) || poids < 30 || poids > 300) {
				return fail(400, {
					error: 'Merci de renseigner un poids valide (entre 30 et 300 kg).',
					values: {
						poids: stringValue(form.get('poids')),
						taille: stringValue(form.get('taille'))
					}
				});
			}
			if (!Number.isFinite(taille) || taille < 100 || taille > 230) {
				return fail(400, {
					error: 'Merci de renseigner une taille valide (entre 100 et 230 cm).',
					values: {
						poids: stringValue(form.get('poids')),
						taille: stringValue(form.get('taille'))
					}
				});
			}
			const profile = computeImc(poids, taille) >= 30 ? 'obesite' : null;
			startQuizSession(cookies, theme.id, profile);
			redirect(303, `/quiz/${theme.id}`);
		}

		// insuline: "J'ai de l'insuline rapide" → rapide. suivi: "J'ai de la neuropathie" → neuropathie.
		const wanted = form.get('profil');
		const profile = wanted === theme.profileKind ? theme.profileKind : null;
		startQuizSession(cookies, theme.id, profile);
		redirect(303, `/quiz/${theme.id}`);
	}
};
