/**
 * IIEF-5 (Short International Index of Erectile Function, SHIM).
 *
 * The legacy `vueDysfonctionErectile.php` page only contained the 5-question form
 * (it was an unfinished copy of the STOP-BANG view with no scoring code and a broken
 * conclusion call). The official 1–5 scale and severity bands are implemented here:
 * Q1 scores 1–5, Q2–Q5 score 0 (not attempted / no stimulation) or 1–5.
 */
export interface Iief5Option {
	value: number;
	label: string;
	hint?: string;
}

export interface Iief5Question {
	id: number;
	text: string;
	options: Iief5Option[];
}

export const IIEF5_QUESTIONS: Iief5Question[] = [
	{
		id: 1,
		text: 'À quel point étiez-vous sûr de pouvoir avoir une érection et de la maintenir ?',
		options: [
			{ value: 1, label: 'Pas sûr du tout' },
			{ value: 2, label: 'Pas très sûr' },
			{ value: 3, label: 'Moyennement sûr' },
			{ value: 4, label: 'Sûr' },
			{ value: 5, label: 'Très sûr' }
		]
	},
	{
		id: 2,
		text: 'Lorsque vous avez eu des érections à la suite de stimulations sexuelles, avec quelle fréquence votre pénis a-t-il été suffisamment dur pour permettre la pénétration ?',
		options: [
			{ value: 0, label: "Je n'ai pas été stimulé sexuellement" },
			{ value: 1, label: 'Presque jamais ou jamais' },
			{ value: 2, label: 'Rarement', hint: 'Beaucoup moins que la moitié du temps' },
			{ value: 3, label: 'Quelquefois', hint: 'Environ la moitié du temps' },
			{ value: 4, label: 'La plupart du temps', hint: 'Beaucoup plus que la moitié du temps' },
			{ value: 5, label: 'Presque tout le temps ou tout le temps' }
		]
	},
	{
		id: 3,
		text: "Lorsque vous avez essayé d'avoir des rapports sexuels, avec quelle fréquence avez-vous pu rester en érection après avoir pénétré votre partenaire ?",
		options: [
			{ value: 0, label: "Je n'ai pas essayé d'avoir de rapports sexuels" },
			{ value: 1, label: 'Presque jamais ou jamais' },
			{ value: 2, label: 'Rarement', hint: 'Beaucoup moins que la moitié du temps' },
			{ value: 3, label: 'Quelquefois', hint: 'Environ la moitié du temps' },
			{ value: 4, label: 'La plupart du temps', hint: 'Beaucoup plus que la moitié du temps' },
			{ value: 5, label: 'Presque tout le temps ou tout le temps' }
		]
	},
	{
		id: 4,
		text: "Pendant vos rapports sexuels, à quel point vous a-t-il été difficile de rester en érection jusqu'à la fin de ces rapports ?",
		options: [
			{ value: 0, label: "Je n'ai pas essayé d'avoir de rapports sexuels" },
			{ value: 1, label: 'Extrêmement difficile' },
			{ value: 2, label: 'Très difficile' },
			{ value: 3, label: 'Difficile' },
			{ value: 4, label: 'Un peu difficile' },
			{ value: 5, label: 'Pas difficile' }
		]
	},
	{
		id: 5,
		text: "Lorsque vous avez essayé d'avoir des rapports sexuels, avec quelle fréquence en avez-vous été satisfait ?",
		options: [
			{ value: 0, label: "Je n'ai pas essayé d'avoir de rapports sexuels" },
			{ value: 1, label: 'Presque jamais ou jamais' },
			{ value: 2, label: 'Rarement', hint: 'Beaucoup moins que la moitié du temps' },
			{ value: 3, label: 'Quelquefois', hint: 'Environ la moitié du temps' },
			{ value: 4, label: 'La plupart du temps', hint: 'Beaucoup plus que la moitié du temps' },
			{ value: 5, label: 'Presque tout le temps ou tout le temps' }
		]
	}
];

export type Iief5Severity = 'aucune' | 'legere' | 'legere_a_moderee' | 'moderee' | 'severe';

export interface Iief5Result {
	score: number;
	severity: Iief5Severity;
	label: string;
	advice: string;
}

/** Answers are point values indexed by question id (1..5). */
export type Iief5Answers = Record<1 | 2 | 3 | 4 | 5, number>;

export function computeIief5(answers: Iief5Answers): Iief5Result {
	const score = answers[1] + answers[2] + answers[3] + answers[4] + answers[5];

	let severity: Iief5Severity;
	if (score >= 22) severity = 'aucune';
	else if (score >= 17) severity = 'legere';
	else if (score >= 12) severity = 'legere_a_moderee';
	else if (score >= 8) severity = 'moderee';
	else severity = 'severe';

	const content: Record<Iief5Severity, { label: string; advice: string }> = {
		aucune: {
			label: 'Absence de dysfonction érectile',
			advice:
				"Aucun trouble de l'érection n'est mis en évidence par ce questionnaire. Parlez-en avec votre médecin si vous ressentez une gêne."
		},
		legere: {
			label: 'Dysfonction érectile légère',
			advice:
				"Un avis médical peut être utile, d'autant que la dysfonction érectile peut être un signe d'atteinte des artères chez la personne diabétique."
		},
		legere_a_moderee: {
			label: 'Dysfonction érectile légère à modérée',
			advice:
				'Parlez-en à votre médecin traitant : un bilan (glycémie, lipides, fonction rénale, PSA, avis cardiologique) et des traitements efficaces peuvent être proposés.'
		},
		moderee: {
			label: 'Dysfonction érectile modérée',
			advice:
				"Une consultation dédiée avec votre médecin traitant est recommandée pour rechercher les causes et discuter d'un traitement."
		},
		severe: {
			label: 'Dysfonction érectile sévère',
			advice:
				'Une consultation dédiée avec votre médecin traitant est recommandée. Des solutions existent ; un bilan cardiologique est souvent nécessaire avant de débuter un traitement.'
		}
	};

	return { score, severity, ...content[severity] };
}
