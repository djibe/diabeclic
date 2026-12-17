import type { IconName } from '#lib/icons.ts';
import type { Profile } from '#lib/data/schema.ts';

export type ThemeId =
	'alimentation' | 'activite' | 'traitements' | 'insuline' | 'suivi' | 'sexualite' | 'vie';

export interface Theme {
	id: ThemeId;
	/** Heading used on quiz banners and education pages. */
	title: string;
	subtitle: string;
	listTitle: string;
	listSubtitle: string;
	/** Meta description used for education pages and quiz pages. */
	description: string;
	icon: IconName;
	/** Name of the CSS custom property holding the theme color. */
	color: string;
	/** Two-line label on the home quiz tiles. */
	tileTitle: [string, string];
	educationTitle: string;
	educationText: string;
	/** Profile collected before starting the quiz (if any). */
	profileKind: Profile | null;
	/** Hidden until the bank contains questions for this theme. */
	available: boolean;
}

export const themes: Record<ThemeId, Theme> = {
	alimentation: {
		id: 'alimentation',
		title: 'Alimentation équilibrée',
		subtitle: 'Une alimentation équilibrée et le régime diabétique',
		listTitle: 'Alimentation équilibrée',
		listSubtitle: 'Une alimentation équilibrée et le régime diabétique',
		description: "Testez vos connaissances sur l'alimentation au cours du diabète de type 2",
		icon: 'utensils',
		color: 'alimentation',
		tileTitle: ['Diabète et', 'alimentation'],
		educationTitle: 'Alimentation',
		educationText: 'Au cours du diabète, une alimentation équilibrée et sans excès est primordiale',
		profileKind: 'obesite',
		available: true
	},
	activite: {
		id: 'activite',
		title: 'Activité physique',
		subtitle: 'Diabète de type 2 et activité physique : ils sont liés',
		listTitle: 'Activité physique',
		listSubtitle: 'Diabète de type 2 et activité physique : ils sont liés',
		description: "Testez vos connaissances sur l'activité physique au cours du diabète de type 2",
		icon: 'bike',
		color: 'activite',
		tileTitle: ['Diabète et', 'activité physique'],
		educationTitle: 'Activité physique',
		educationText:
			"En savoir plus sur l'activité physique, les activités et comment elles participent au contrôle glycémique",
		profileKind: null,
		available: true
	},
	traitements: {
		id: 'traitements',
		title: 'Traitements médicamenteux',
		subtitle: 'Les médicaments pour soigner le diabète',
		listTitle: 'Traitements médicamenteux',
		listSubtitle: 'Les médicaments pour soigner le diabète',
		description: 'Testez vos connaissances sur les traitements médicamenteux du diabète de type 2',
		icon: 'plus-square',
		color: 'traitements',
		tileTitle: ['Traitements', 'médicamenteux'],
		educationTitle: 'Médicaments',
		educationText: 'Vérifiez vos connaissances concernant les médicaments du diabète de type 2',
		profileKind: null,
		available: true
	},
	insuline: {
		id: 'insuline',
		title: 'Insuline et auto-surveillance glycémique',
		subtitle: "L'insuline et ses injections dans le diabète de type 2",
		listTitle: 'Insuline et auto-surveillance glycémique',
		listSubtitle: "L'insuline et ses injections dans le diabète de type 2",
		description:
			"Testez vos connaissances sur l'insuline et l'auto-surveillance glycémique au cours du diabète de type 2",
		icon: 'pipette',
		color: 'insuline',
		tileTitle: ['Insuline et', 'surveillance glycémique'],
		educationTitle: 'Insuline et auto-surveillance',
		educationText:
			'Bien connaître le traitement par insuline contribue à renforcer la sécurité et les bénéfices du traitement',
		profileKind: 'rapide',
		available: true
	},
	suivi: {
		id: 'suivi',
		title: 'Suivi médical recommandé',
		subtitle: 'Le suivi de la maladie chronique',
		listTitle: 'Suivi médical et complications',
		listSubtitle: 'Le suivi de la maladie chronique, les complications du diabète et leur suivi',
		description:
			'Testez vos connaissances sur le suivi médical et les complications du diabète de type 2',
		icon: 'activity',
		color: 'suivi',
		tileTitle: ['Suivi médical', 'et complications'],
		educationTitle: 'Suivi médical et complications',
		educationText: 'Le suivi de la maladie chronique, les complications du diabète et leur suivi',
		profileKind: 'neuropathie',
		available: true
	},
	sexualite: {
		id: 'sexualite',
		title: 'Impuissance',
		subtitle: "Troubles sexuels de l'homme",
		listTitle: "Troubles sexuels de l'homme",
		listSubtitle:
			"Ce que disent les traités médicaux sur l'impuissance et les troubles de l'érection.",
		description:
			'Testez vos connaissances sur la sexualité masculine et la dysfonction érectile au cours du diabète de type 2',
		icon: 'mars',
		color: 'sexualite',
		tileTitle: ['Sexualité', 'masculine'],
		educationTitle: 'Sexualité masculine',
		educationText: "Découvrir les problèmes masculins et les traitements de l'impuissance",
		profileKind: null,
		available: true
	},
	vie: {
		id: 'vie',
		title: 'Vie quotidienne et travail avec un diabète',
		subtitle: 'Les choses qui changent avec un diabète de type 2',
		listTitle: 'Vie quotidienne et travail avec un diabète',
		listSubtitle:
			'Connaître la réglementation et ses droits dans la vie de tous les jours ou au travail.',
		description:
			'Vie quotidienne et travail avec un diabète de type 2 : droits, réglementation et vie de tous les jours',
		icon: 'users',
		color: 'vie',
		tileTitle: ['Vie', 'quotidienne'],
		educationTitle: 'Vie quotidienne',
		educationText: 'Les choses qui changent avec un diabète de type 2',
		profileKind: null,
		available: false
	}
};

/** Quiz-only mode: draws questions from every theme, without profile-specific questions. */
export const randomQuiz = {
	id: 'random' as const,
	title: 'Questions au hasard',
	subtitle: 'Des questions sur tous les thèmes du diabète de type 2',
	description: 'Testez vos connaissances sur le diabète de type 2 avec des questions au hasard',
	icon: 'help' as IconName,
	color: 'random',
	tileTitle: ['Questions', 'au hasard'] as [string, string]
};

export type QuizThemeId = ThemeId | 'random';

export const themeList: Theme[] = Object.values(themes);
export const availableThemes: Theme[] = themeList.filter((t) => t.available);
export const educationThemes: Theme[] = availableThemes;

export interface QuizTheme {
	id: QuizThemeId;
	title: string;
	subtitle: string;
	description: string;
	icon: IconName;
	color: string;
	tileTitle: [string, string];
	profileKind: Profile | null;
}

export function getTheme(id: string): Theme | undefined {
	return (themes as Record<string, Theme>)[id];
}

export function isThemeId(id: string): id is ThemeId {
	return id in themes;
}

/** Resolves a `[theme]` route parameter for quizzes. Unavailable or unknown themes return undefined. */
export function getQuizTheme(id: string): QuizTheme | undefined {
	if (id === randomQuiz.id) return { ...randomQuiz, profileKind: null };
	const theme = getTheme(id);
	if (!theme || !theme.available) return undefined;
	return {
		id: theme.id,
		title: theme.title,
		subtitle: theme.subtitle,
		description: theme.description,
		icon: theme.icon,
		color: theme.color,
		tileTitle: theme.tileTitle,
		profileKind: theme.profileKind
	};
}

/** URL to start a quiz: themes with a profile step go through `/quiz-profil/[theme]` first. */
export function quizStartHref(theme: QuizTheme): string {
	return theme.profileKind ? `/quiz-profil/${theme.id}` : `/quiz/${theme.id}`;
}

/**
 * Inline style exposing a theme's colors to `.bg-theme`, `.text-theme`, `.btn-theme`.
 * `--theme-color` (pastel base) is kept for decorative accents; `--theme-ink` is the
 * contrast-safe solid used for bandeaus, buttons and text on white (see `$theme-inks`).
 */
export function themeStyle(color: string): string {
	return [
		`--theme-color: var(--${color})`,
		`--theme-color-dark: var(--${color}-dark)`,
		`--theme-contrast: var(--${color}-contrast, #fff)`,
		`--theme-ink: var(--${color}-ink, var(--${color}))`,
		`--theme-ink-contrast: var(--${color}-ink-contrast, #fff)`
	].join('; ');
}
