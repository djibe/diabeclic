import { computeImc } from '#lib/calculators/imc.ts';

/**
 * FINDRISC (Finnish Diabetes Risk Score) — port of `legacy/vueFindrisc.php`.
 * Form answers are point values, exactly like the legacy radio inputs.
 */
export interface FindriscInput {
	/** 0 (<45), 2 (45-54), 3 (55-64), 4 (64+) */
	agePoints: number;
	weightKg: number;
	/** centimetres */
	heightCm: number;
	/** 0, 3 or 4 points (thresholds differ by sex) */
	waistPoints: number;
	/** 0 (yes) or 2 (no) points for daily 30 min activity */
	activityPoints: number;
	/** 0 (every day) or 1 (less often) */
	fruitsPoints: number;
	/** 0 (no) or 2 (yes) */
	htaPoints: number;
	/** 0 (no) or 5 (yes) */
	prediabetesPoints: number;
	/** 0, 3 or 5 points */
	familyPoints: number;
}

export type FindriscCategory = 'minime' | 'peu_eleve' | 'modere' | 'eleve' | 'tres_eleve';

export interface FindriscResult {
	score: number;
	imc: number;
	imcPoints: number;
	category: FindriscCategory;
	/** Risk of developing type 2 diabetes within 10 years, in percent (legacy copy). */
	riskPercent: number;
	summary: string;
	advice: string;
	/** True when lifestyle measures are specifically recommended by the result text. */
	recommendLifestyle: boolean;
}

export interface FindriscCategoryContent {
	category: FindriscCategory;
	label: string;
	riskPercent: number;
	summary: string;
	advice: string;
	recommendLifestyle: boolean;
}

export function findriscImcPoints(imc: number): number {
	// Legacy order is kept: an IMC of exactly 25–30 (inclusive) scores 1 point.
	if (imc < 25) return 0;
	if (imc <= 30) return 1;
	return 3;
}

export function computeFindrisc(input: FindriscInput): FindriscResult {
	const imc = computeImc(input.weightKg, input.heightCm);
	const imcPoints = findriscImcPoints(imc);
	const score =
		input.agePoints +
		imcPoints +
		input.waistPoints +
		input.activityPoints +
		input.fruitsPoints +
		input.htaPoints +
		input.prediabetesPoints +
		input.familyPoints;

	let category: FindriscCategory;
	// Legacy boundaries: 15–20 inclusive is "élevé", "très élevé" starts at 21.
	if (score < 7) category = 'minime';
	else if (score < 12) category = 'peu_eleve';
	else if (score < 15) category = 'modere';
	else if (score <= 20) category = 'eleve';
	else category = 'tres_eleve';

	const content = FINDRISC_CATEGORIES[category];
	return {
		score,
		imc: Math.round(imc * 10) / 10,
		imcPoints,
		category,
		riskPercent: content.riskPercent,
		summary: content.summary,
		advice: content.advice,
		recommendLifestyle: content.recommendLifestyle
	};
}

export const FINDRISC_CATEGORIES: Record<FindriscCategory, FindriscCategoryContent> = {
	minime: {
		category: 'minime',
		label: 'minime',
		riskPercent: 1,
		summary:
			'Votre risque de développer un diabète de type 2 durant les 10 prochaines années est minime (1 %).',
		advice:
			"Dans votre cas, aucune mesure spécifique n'est nécessaire en-dehors de la poursuite d'une alimentation équilibrée et de la pratique quotidienne d'au-moins 30 minutes d'activité physique.",
		recommendLifestyle: false
	},
	peu_eleve: {
		category: 'peu_eleve',
		label: 'peu élevé',
		riskPercent: 4,
		summary:
			'Votre risque de développer un diabète de type 2 durant les 10 prochaines années est peu élevé (4 %, soit 1 chance sur 25).',
		advice: 'Certaines mesures pourraient être bénéfiques et réduire ce sur-risque :',
		recommendLifestyle: true
	},
	modere: {
		category: 'modere',
		label: 'modéré',
		riskPercent: 17,
		summary:
			'Votre risque de développer un diabète de type 2 durant les 10 prochaines années est modéré (17 %, soit 1 risque sur 6).',
		advice:
			"Il est important de mettre en place des modifications du style de vie afin d'éviter la survenue d'un diabète.",
		recommendLifestyle: true
	},
	eleve: {
		category: 'eleve',
		label: 'élevé',
		riskPercent: 33,
		summary:
			'Votre risque de développer un diabète de type 2 durant les 10 prochaines années est élevé (33 %, soit 1 risque sur 3).',
		advice:
			"Une sous-estimation de la situation peut avoir des conséquences graves. Il est nécessaire de prendre rendez-vous avec votre médecin afin d'en reparler. Il vous prescrira un contrôle de votre glycémie à jeun afin de déterminer si vous souffrez d'un diabète asymptomatique.",
		recommendLifestyle: true
	},
	tres_eleve: {
		category: 'tres_eleve',
		label: 'très élevé',
		riskPercent: 50,
		summary:
			'Votre risque de développer un diabète de type 2 durant les 10 prochaines années est très élevé (50 %, soit 1 risque sur 2).',
		advice:
			"Le risque est très grand. Vous devriez consulter votre médecin rapidement afin de vérifier que le diabète n'est pas silencieux pour l'instant. Des modifications du style de vie sont nécessaires pour éviter les complications du diabète.",
		recommendLifestyle: true
	}
};

export const FINDRISC_LIFESTYLE_TIPS: string[] = [
	'Perdre 5 à 10 % de poids si vous êtes obèse',
	'Bougez au-moins 30 minutes par jour (marche rapide, gym, yoga). Il est prouvé que la pratique de 30 minutes de marche rapide, 5 jours par semaine, réduit le risque de diabète de 30% (HAS 2014)',
	'Les lipides/graisses devraient représenter moins de 30 % de vos apports énergétiques',
	'Limitez les acides gras saturés (charcuterie, beurre) à moins de 10 % de vos apports énergétiques quotidiens',
	'Consommez au-moins 30 grammes de fibres par jour (légumes, fruits et produits complets).'
];
