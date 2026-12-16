import { error, redirect } from '@sveltejs/kit';
import { educationThemes, getTheme } from '#lib/content/themes.ts';
import { getQuestionsByTheme } from '#lib/content/questions.ts';
import type { PageServerLoad } from './$types';

// Every available theme is prerendered as static HTML (SEO + FAQPage JSON-LD).
export const prerender = true;

export const entries = () => educationThemes.map((theme) => ({ theme: theme.id }));

export const load: PageServerLoad = ({ params }) => {
	if (params.theme === 'vie') redirect(301, '/#liste');
	const theme = getTheme(params.theme);
	if (!theme || !theme.available) error(404, 'Thème inconnu');

	const items = getQuestionsByTheme(theme.id)
		.slice()
		.sort((a, b) => a.id - b.id);

	return {
		theme: {
			id: theme.id,
			title: theme.title,
			listTitle: theme.listTitle,
			listSubtitle: theme.listSubtitle,
			description: theme.description,
			icon: theme.icon,
			color: theme.color,
			quizHref: theme.profileKind ? `/quiz-profil/${theme.id}` : `/quiz/${theme.id}`
		},
		items
	};
};
