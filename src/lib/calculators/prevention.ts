/**
 * Prévention cardiovasculaire de la personne non diabétique — port of `legacy/controleurPrevention.php`
 * and the SCORE tables of `legacy/controleurCV.inc.php` (pays à bas risque, France).
 *
 * Deliberate fixes of legacy defects:
 * - irc modérée now yields "risque élevé" (the legacy `$maladieCV` flag classified it "très élevé" and made
 *   the dedicated branch unreachable);
 * - AOMI screening is only displayed when indicated (legacy used an assignment `= 1` in a condition).
 */
export type PreventionSex = 'Homme' | 'Femme';

export interface PreventionInput {
	sexe: PreventionSex;
	age: number;
	tabac: boolean;
	hta: boolean;
	heredite: boolean;
	pressionArterielle: number;
	/** mmol/L */
	cholesterolTotal: number;
	preventionSecondaire: boolean;
	avcRecent: boolean;
	aomi: boolean;
	ircModeree: boolean;
	ircSevere: boolean;
	/** DESIR extras */
	tourTaille?: 0 | 1 | 2 | 3 | null;
	atcdFamilialDiabete?: boolean;
}

export type RiskLevel = 'tres_eleve' | 'eleve' | 'modere' | 'faible' | 'indetermine';

export interface ScoreResult {
	calculable: boolean;
	/** Representative value used for thresholds: 0.5, 1, 2, 3, 5, 10, 15 */
	value: number | null;
	rangeLabel: string | null;
	reason: string | null;
	code: string | null;
}

export interface PreventionResult {
	frcv: number;
	maladieCv: boolean;
	depistageAomi: 0 | 1 | 2;
	scorePrevalent: number;
	score: ScoreResult;
	risqueCv: { level: RiskLevel; label: string; explanation: string | null };
	/** LDL target in g/L, or null when risk cannot be determined. */
	ldlTarget: string | null;
	desir: { score: number; risk: string | null } | null;
	objectifs: string[];
	preventionCv: { id: string; title: string; detail: string }[];
	vaccins: { id: string; title: string; detail: string }[];
	cancers: { id: string; title: string; detail: string }[];
}

// --- SCORE lookup tables (verbatim from legacy/controleurCV.inc.php) ---
const SCORE_LT1 = [
	'H1T0A4P2C4',
	'H1T0A4P2C5',
	'H1T0A4P2C6',
	'H1T0A4P2C7',
	'H1T0A4P2C8',
	'H1T1A4P2C4',
	'H1T1A4P2C5',
	'H1T1A4P2C6',
	'H1T0A4P4C4',
	'H1T0A4P4C5',
	'H1T0A4P4C6',
	'H1T0A4P4C7',
	'H1T0A4P4C8',
	'H1T1A4P4C4',
	'H1T0A4P6C4',
	'H1T0A4P6C5',
	'H1T0A4P6C6',
	'H1T0A4P8C4',
	'H0T0A4P2C4',
	'H0T0A4P2C5',
	'H0T0A4P2C6',
	'H0T0A4P2C7',
	'H0T0A4P2C8',
	'H0T1A4P2C4',
	'H0T1A4P2C5',
	'H0T1A4P2C6',
	'H0T1A4P2C7',
	'H0T1A4P2C8',
	'H0T0A4P4C4',
	'H0T0A4P4C5',
	'H0T0A4P4C6',
	'H0T0A4P4C7',
	'H0T0A4P4C8',
	'H0T1A4P4C4',
	'H0T1A4P4C5',
	'H0T1A4P4C6',
	'H0T1A4P4C7',
	'H0T1A4P4C8',
	'H0T0A4P6C4',
	'H0T0A4P6C5',
	'H0T0A4P6C6',
	'H0T0A4P6C7',
	'H0T0A4P6C8',
	'H0T1A4P6C4',
	'H0T1A4P6C5',
	'H0T1A4P6C6',
	'H0T1A4P6C7',
	'H0T1A4P6C8',
	'H0T0A4P8C4',
	'H0T0A4P8C5',
	'H0T0A4P8C6',
	'H0T0A4P8C7',
	'H0T0A4P8C8',
	'H0T1A4P8C4',
	'H0T1A4P8C5',
	'H0T1A4P8C6',
	'H0T1A4P8C7',
	'H0T1A4P8C8',
	'H0T0A5P2C4',
	'H0T0A5P2C5',
	'H0T0A5P2C6',
	'H0T0A5P2C7',
	'H0T0A5P2C8',
	'H0T1A5P2C4',
	'H0T1A5P2C5',
	'H0T1A5P2C6',
	'H0T0A5P4C4',
	'H0T0A5P4C5',
	'H0T0A5P4C6',
	'H0T0A5P4C7',
	'H0T0A5P4C8',
	'H0T0A5P6C4',
	'H0T0A5P6C5',
	'H0T0A55P2C4',
	'H0T0A55P2C5'
];
const SCORE_1 = [
	'H1T1A4P2C7',
	'H1T1A4P2C8',
	'H1T1A4P4C5',
	'H1T1A4P4C6',
	'H1T1A4P4C7',
	'H1T1A4P4C8',
	'H1T0A4P6C7',
	'H1T0A4P6C8',
	'H1T1A4P6C4',
	'H1T1A4P6C5',
	'H1T1A4P6C6',
	'H1T1A4P6C7',
	'H1T1A4P6C8',
	'H1T0A4P8C5',
	'H1T0A4P8C6',
	'H1T0A4P8C7',
	'H1T0A4P8C8',
	'H1T1A4P8C4',
	'H1T1A4P8C5',
	'H1T1A4P8C6',
	'H1T0A5P2C4',
	'H1T0A5P2C5',
	'H1T0A5P2C6',
	'H1T0A5P2C7',
	'H1T0A5P2C8',
	'H1T1A5P2C4',
	'H1T1A5P2C5',
	'H1T0A5P4C4',
	'H1T0A5P4C5',
	'H1T0A5P4C6',
	'H1T0A5P4C7',
	'H1T0A5P6C4',
	'H1T0A5P6C5',
	'H1T0A55P2C4',
	'H1T0A55P2C5',
	'H1T0A55P2C6',
	'H1T0A55P2C4',
	'H0T1A5P2C7',
	'H0T1A5P2C8',
	'H0T1A5P4C4',
	'H0T1A5P4C5',
	'H0T1A5P4C6',
	'H0T1A5P4C7',
	'H0T1A5P4C8',
	'H0T0A5P6C6',
	'H0T0A5P6C7',
	'H0T0A5P6C8',
	'H0T1A5P6C4',
	'H0T1A5P6C5',
	'H0T1A5P6C6',
	'H0T1A5P6C7',
	'H0T1A5P6C8',
	'H0T0A5P8C4',
	'H0T0A5P8C5',
	'H0T0A5P8C6',
	'H0T0A5P8C7',
	'H0T0A5P8C8',
	'H0T1A5P8C4',
	'H0T1A5P8C5',
	'H0T0A55P2C6',
	'H0T0A55P2C7',
	'H0T0A55P2C8',
	'H0T1A55P2C4',
	'H0T1A55P2C5',
	'H0T1A55P2C7',
	'H0T1A55P2C8',
	'H0T0A55P4C4',
	'H0T0A55P4C5',
	'H0T0A55P4C6',
	'H0T0A55P4C7',
	'H0T0A55P4C8',
	'H0T1A55P4C4',
	'H0T1A55P4C5',
	'H0T1A55P4C6',
	'H0T0A55P6C4',
	'H0T0A55P6C5',
	'H0T0A55P6C6',
	'H0T0A55P6C7',
	'H0T0A55P6C8',
	'H0T0A55P8C4',
	'H0T0A55P8C5',
	'H0T0A6P2C4',
	'H0T0A6P2C5',
	'H0T0A6P2C6',
	'H0T0A6P2C7',
	'H0T0A6P2C8',
	'H0T1A6P2C4',
	'H0T0A6P4C4',
	'H0T0A6P4C5',
	'H0T0A6P4C6',
	'H0T0A65P2C4',
	'H0T0A65P2C5'
];
const SCORE_2 = [
	'H1T1A4P8C7',
	'H1T1A4P8C8',
	'H1T1A5P2C6',
	'H1T1A5P2C7',
	'H1T1A5P2C8',
	'H1T0A5P4C8',
	'H1T1A5P4C4',
	'H1T1A5P4C5',
	'H1T1A5P4C6',
	'H1T0A5P6C6',
	'H1T0A5P6C7',
	'H1T0A5P6C8',
	'H1T1A5P6C4',
	'H1T0A5P8C4',
	'H1T0A5P8C5',
	'H1T0A55P2C7',
	'H1T0A55P2C8',
	'H1T1A55P2C4',
	'H1T1A55P2C5',
	'H1T0A55P4C5',
	'H1T0A55P4C6',
	'H1T0A55P4C7',
	'H1T0A55P6C4',
	'H1T0A55P6C5',
	'H1T0A6P2C4',
	'H1T0A6P2C5',
	'H1T0A6P2C6',
	'H1T0A6P4C4',
	'H1T0A65P2C4',
	'H0T1A5P8C6',
	'H0T1A5P8C7',
	'H0T1A5P8C8',
	'H0T1A55P4C7',
	'H0T1A55P4C8',
	'H0T1A55P6C4',
	'H0T1A55P6C5',
	'H0T1A55P6C6',
	'H0T0A55P8C6',
	'H0T0A55P8C7',
	'H0T0A55P8C8',
	'H0T1A6P2C5',
	'H0T1A6P2C6',
	'H0T1A6P2C7',
	'H0T0A6P4C7',
	'H0T0A6P4C8',
	'H0T1A6P4C4',
	'H0T1A6P4C5',
	'H0T0A6P6C4',
	'H0T0A6P6C5',
	'H0T0A6P6C6',
	'H0T0A6P6C7',
	'H0T0A65P2C6',
	'H0T0A65P2C7',
	'H0T0A65P2C8',
	'H0T0A65P4C4',
	'H0T0A65P4C5',
	'H0T0A65P4C6'
];
const SCORE_34 = [
	'H1T1A5P4C7',
	'H1T1A5P4C8',
	'H1T1A5P6C5',
	'H1T1A5P6C6',
	'H1T1A5P6C7',
	'H1T0A5P8C6',
	'H1T0A5P8C7',
	'H1T0A5P8C8',
	'H1T1A5P8C4',
	'H1T1A5P8C5',
	'H1T1A55P2C6',
	'H1T1A55P2C7',
	'H1T1A55P2C8',
	'H1T0A55P4C8',
	'H1T1A55P4C4',
	'H1T1A55P4C5',
	'H1T1A55P4C6',
	'H1T0A55P6C6',
	'H1T0A55P6C7',
	'H1T0A55P6C8',
	'H1T1A55P6C4',
	'H1T0A55P8C4',
	'H1T0A55P8C5',
	'H1T0A55P8C6',
	'H1T0A6P2C7',
	'H1T0A6P2C8',
	'H1T1A6P2C4',
	'H1T1A6P2C5',
	'H1T1A6P2C6',
	'H1T0A6P4C5',
	'H1T0A6P4C6',
	'H1T0A6P4C7',
	'H1T0A6P4C8',
	'H1T0A6P6C4',
	'H1T0A6P6C5',
	'H1T0A65P2C5',
	'H1T0A65P2C6',
	'H1T0A65P2C7',
	'H1T0A65P4C4',
	'H1T0A65P4C5',
	'H0T1A55P6C7',
	'H0T1A55P6C8',
	'H0T1A55P8C4',
	'H0T1A55P8C5',
	'H0T1A55P8C6',
	'H0T1A55P8C7',
	'H0T1A55P8C8',
	'H0T1A6P2C8',
	'H0T1A6P4C6',
	'H0T1A6P4C7',
	'H0T1A6P4C8',
	'H0T0A6P6C8',
	'H0T1A6P6C4',
	'H0T1A6P6C5',
	'H0T1A6P6C6',
	'H0T0A6P8C4',
	'H0T0A6P8C5',
	'H0T0A6P8C6',
	'H0T0A6P8C7',
	'H0T0A6P8C8',
	'H0T1A65P2C4',
	'H0T1A65P2C5',
	'H0T1A65P2C6',
	'H0T1A65P2C7',
	'H0T1A65P2C8',
	'H0T0A65P4C7',
	'H0T0A65P4C8',
	'H0T1A65P4C4',
	'H0T1A65P4C5',
	'H0T0A65P6C4',
	'H0T0A65P6C5',
	'H0T0A65P6C6',
	'H0T0A65P6C7',
	'H0T0A65P8C4'
];
const SCORE_59 = [
	'H1T1A5P6C8',
	'H1T1A5P8C6',
	'H1T1A5P8C7',
	'H1T1A5P8C8',
	'H1T1A55P4C7',
	'H1T1A55P4C8',
	'H1T1A55P6C5',
	'H1T1A55P6C6',
	'H1T1A55P6C7',
	'H1T1A55P6C8',
	'H1T0A55P8C7',
	'H1T0A55P8C8',
	'H1T1A55P8C4',
	'H1T1A55P8C5',
	'H1T1A55P8C6',
	'H1T1A6P2C7',
	'H1T1A6P2C8',
	'H1T1A6P4C4',
	'H1T1A6P4C5',
	'H1T1A6P4C6',
	'H1T1A6P4C7',
	'H1T1A6P4C8',
	'H1T0A6P6C6',
	'H1T0A6P6C7',
	'H1T0A6P6C8',
	'H1T1A6P6C4',
	'H1T1A6P6C5',
	'H1T1A6P6C6',
	'H1T0A6P8C4',
	'H1T0A6P8C5',
	'H1T0A6P8C6',
	'H1T0A6P8C7',
	'H1T0A6P8C8',
	'H1T0A65P2C8',
	'H1T1A65P2C4',
	'H1T1A65P2C5',
	'H1T1A65P2C6',
	'H1T1A65P2C7',
	'H1T1A65P2C8',
	'H1T0A65P4C6',
	'H1T0A65P4C7',
	'H1T0A65P4C8',
	'H1T1A65P4C4',
	'H1T1A65P4C5',
	'H1T1A65P4C6',
	'H1T0A65P6C4',
	'H1T0A65P6C5',
	'H1T0A65P6C6',
	'H1T0A65P6C7',
	'H1T0A65P8C4',
	'H1T0A65P8C5',
	'H0T1A6P6C7',
	'H0T1A6P6C8',
	'H0T1A6P8C4',
	'H0T1A6P8C5',
	'H0T1A6P8C6',
	'H0T1A6P8C7',
	'H0T1A6P8C8',
	'H0T1A65P4C6',
	'H0T1A65P4C7',
	'H0T1A65P4C8',
	'H0T0A65P6C8',
	'H0T1A65P6C4',
	'H0T1A65P6C5',
	'H0T1A65P6C6',
	'H0T1A65P6C7',
	'H0T0A65P8C5',
	'H0T0A65P8C6',
	'H0T0A65P8C7',
	'H0T0A65P8C8',
	'H0T1A65P8C4',
	'H0T1A65P8C5'
];
const SCORE_1014 = [
	'H1T1A55P8C7',
	'H1T1A55P8C8',
	'H1T1A6P6C7',
	'H1T1A6P6C8',
	'H1T1A6P8C4',
	'H1T1A6P8C5',
	'H1T1A6P8C6',
	'H1T1A65P4C7',
	'H1T1A65P4C8',
	'H1T0A65P6C8',
	'H1T1A65P6C4',
	'H1T1A65P6C5',
	'H1T1A65P6C6',
	'H1T0A65P8C6',
	'H1T0A65P8C7',
	'H1T0A65P8C8',
	'H0T1A65P6C8',
	'H0T1A65P8C6',
	'H0T1A65P8C7',
	'H0T1A65P8C8'
];
const SCORE_15 = [
	'H1T1A6P8C7',
	'H1T1A6P8C8',
	'H1T1A65P6C7',
	'H1T1A65P6C8',
	'H1T1A65P8C4',
	'H1T1A65P8C5',
	'H1T1A65P8C6',
	'H1T1A65P8C7',
	'H1T1A65P8C8'
];

/** Computes the SCORE code and looks it up in the low-risk tables (France). */
export function computeScore(input: PreventionInput): ScoreResult {
	const irc = input.ircModeree || input.ircSevere;
	const eligible =
		input.age >= 40 &&
		input.age <= 65 &&
		input.pressionArterielle >= 120 &&
		input.pressionArterielle <= 180 &&
		input.cholesterolTotal >= 4 &&
		!irc;

	if (!eligible) {
		let reason: string;
		if (irc) reason = "Le risque SCORE ne peut être calculé en cas d'insuffisance rénale chronique";
		else if (input.pressionArterielle > 180)
			reason = 'Le risque SCORE ne peut être calculé en cas d’hypertension ≥ 180/110 mmHg';
		else reason = 'Le risque SCORE ne peut être calculé avant 40 ans et après 65 ans';
		return { calculable: false, value: null, rangeLabel: null, reason, code: null };
	}

	const sexe = input.sexe === 'Homme' ? 'H1' : 'H0';
	const tabac = input.tabac ? 'T1' : 'T0';
	let age: string;
	if (input.age >= 40 && input.age < 50) age = 'A4';
	else if (input.age >= 50 && input.age < 55) age = 'A5';
	else if (input.age >= 55 && input.age < 60) age = 'A55';
	else if (input.age >= 60 && input.age < 65) age = 'A6';
	else age = 'A65';

	let pression: string;
	if (input.pressionArterielle >= 120 && input.pressionArterielle < 140) pression = 'P2';
	else if (input.pressionArterielle >= 140 && input.pressionArterielle < 160) pression = 'P4';
	else if (input.pressionArterielle >= 160 && input.pressionArterielle < 180) pression = 'P6';
	else pression = 'P8';

	let chol: string;
	if (input.cholesterolTotal >= 4 && input.cholesterolTotal < 5) chol = 'C4';
	else if (input.cholesterolTotal >= 5 && input.cholesterolTotal < 6) chol = 'C5';
	else if (input.cholesterolTotal >= 6 && input.cholesterolTotal < 7) chol = 'C6';
	else if (input.cholesterolTotal >= 7 && input.cholesterolTotal < 8) chol = 'C7';
	else chol = 'C8';

	const code = `${sexe}${tabac}${age}${pression}${chol}`;
	const lookup: [string[], number, string][] = [
		[SCORE_LT1, 0.5, '< 1 %'],
		[SCORE_1, 1, '1 %'],
		[SCORE_2, 2, '2 %'],
		[SCORE_34, 3, '3 à 4 %'],
		[SCORE_59, 5, '5 à 9 %'],
		[SCORE_1014, 10, '10 à 14 %'],
		[SCORE_15, 15, '≥ 15 %']
	];
	for (const [table, value, rangeLabel] of lookup) {
		if (table.includes(code)) {
			return { calculable: true, value, rangeLabel, reason: null, code };
		}
	}
	return {
		calculable: true,
		value: null,
		rangeLabel: null,
		reason: 'Code SCORE non répertorié',
		code
	};
}

export function computePrevention(input: PreventionInput): PreventionResult {
	const age = input.age;
	const renal = input.ircModeree || input.ircSevere;

	let frcv = 0;
	if (input.tabac) frcv++;
	if (input.hta) frcv++;
	if (input.heredite) frcv++;
	if ((age >= 50 && input.sexe === 'Homme') || (age >= 60 && input.sexe === 'Femme')) frcv++;

	const maladieCv = input.aomi || input.preventionSecondaire || input.avcRecent;

	// PREVALENT score (AOMI screening)
	let scorePrevalent = 0;
	if (age >= 60 && age <= 64) scorePrevalent += 1;
	else if (age >= 65 && age <= 69) scorePrevalent += 2;
	else if (age >= 70 && age <= 74) scorePrevalent += 3;
	else if (age >= 75 && age <= 79) scorePrevalent += 4;
	else if (age >= 80 && age <= 84) scorePrevalent += 5;
	else if (age >= 85) scorePrevalent += 6;
	if (input.tabac) scorePrevalent += 2;
	if (input.hta) scorePrevalent += 1;

	let depistageAomi: 0 | 1 | 2 = 0;
	if ((age > 50 && frcv >= 1) || age >= 65) depistageAomi = 1;
	else if (scorePrevalent >= 7) depistageAomi = 2;

	const score = computeScore(input);

	// Cardiovascular risk level
	let level: RiskLevel;
	let explanation: string | null;
	const value = score.value;
	if (input.ircSevere) {
		level = 'tres_eleve';
		explanation = 'Insuffisance rénale chronique = très haut risque cardiovasculaire.';
	} else if (maladieCv) {
		level = 'tres_eleve';
		explanation =
			'Maladie cardiovasculaire documentée : la personne bénéficie désormais de soins de prévention secondaire.';
	} else if (value !== null && value >= 10) {
		level = 'tres_eleve';
		explanation = 'Le risque cardiovasculaire à 10 ans (échelle SCORE) est ≥ à 10 %.';
	} else if (value !== null && value >= 5) {
		level = 'eleve';
		explanation = 'Le risque cardiovasculaire à 10 ans (échelle SCORE) est de 5 % ≤ SCORE < 10 %.';
	} else if (input.ircModeree) {
		level = 'eleve';
		explanation = 'Insuffisance rénale modérée : le risque cardiovasculaire est élevé.';
	} else if (input.pressionArterielle >= 180) {
		level = 'eleve';
		explanation =
			'Une pression artérielle ≥ 180/110 mmHg est à l’origine d’un risque cardiovasculaire élevé.';
	} else if (value !== null && value >= 1) {
		level = 'modere';
		explanation =
			'Le risque cardiovasculaire est modéré du fait d’un risque SCORE calculé 1 % ≤ SCORE < 5 %.';
	} else if (value !== null && value < 1) {
		level = 'faible';
		explanation = 'Le risque cardiovasculaire est faible du fait d’un risque SCORE calculé < 1 %.';
	} else {
		level = 'indetermine';
		explanation = score.reason;
	}

	const labels: Record<RiskLevel, string> = {
		tres_eleve: 'très élevé',
		eleve: 'élevé',
		modere: 'modéré',
		faible: 'faible',
		indetermine: 'non déterminé'
	};

	const ldlByLevel: Record<RiskLevel, string | null> = {
		faible: '< 1,9 g/L',
		modere: '< 1,3 g/L',
		eleve: '< 1 g/L',
		tres_eleve: '< 0,7 g/L',
		indetermine: null
	};
	const ldlTarget = ldlByLevel[level];

	// DESIR score (diabetes risk at 9 years), ages 30-64
	let desir: { score: number; risk: string | null } | null = null;
	if (input.tourTaille !== null && input.tourTaille !== undefined && age >= 30 && age <= 64) {
		let s = input.tourTaille;
		if (input.hta) s += 1;
		let risk: string | null = null;
		if (input.sexe === 'Homme') {
			if (input.tabac) s += 1;
			if (s >= 5) risk = '≥ 30 %';
			else if (s > 3) risk = '21 %';
		} else {
			if (input.atcdFamilialDiabete) s += 1;
			if (s >= 5) risk = '≥ 30 %';
			else if (s > 3) risk = '15 %';
		}
		desir = { score: s, risk };
	}

	const objectifs: string[] = [];
	if (!score.calculable) {
		objectifs.push(score.reason ?? 'Risque SCORE non calculable.');
	} else if (score.rangeLabel) {
		objectifs.push(
			`Risque cardiovasculaire SCORE de ${score.rangeLabel} à 10 ans, soit un risque cardiovasculaire ${labels[level]}.`
		);
	}
	if (ldlTarget) objectifs.push(`Objectif de LDL ${ldlTarget}.`);
	if (desir?.risk) objectifs.push(`Risque de diabète à 9 ans (score DESIR) : ${desir.risk}.`);

	const preventionCv: { id: string; title: string; detail: string }[] = [];
	if (input.tabac) {
		preventionCv.push({
			id: 'tabac',
			title: 'Arrêt du tabac',
			detail:
				"Le sevrage tabagique est recommandé à tout âge et pour tout le monde, les facteurs de risque cardiovasculaire se multipliant. Les substituts nicotiniques sont remboursés à hauteur de 150 €/an sur ordonnance dédiée. Recommander l'appli Tabac info service ou le 3989."
		});
	}
	if (renal) {
		preventionCv.push({
			id: 'hta',
			title: 'Objectif tensionnel < 130/80 mmHg',
			detail:
				'Surveillance par automesure trimestrielle (cible < 125/75 mmHg). En cas d’insuffisance rénale chronique, l’objectif de néphroprotection est de maintenir la pression artérielle entre 120 et 130/80 mmHg. Idem en cas de rétinopathie diabétique.'
		});
	} else if (age < 75) {
		preventionCv.push({
			id: 'hta',
			title: 'Objectif tensionnel < 140/90 mmHg',
			detail:
				'Surveillance par automesure tensionnelle trimestrielle (cible < 135/85 mmHg en automesure). Sauf facteurs de risque particuliers, un objectif de 140/90 est retenu pour tous.'
		});
	} else {
		preventionCv.push({
			id: 'hta',
			title: 'Traiter une hypertension si tension ≥ 160/90 mmHg — objectif PAS < 150 mmHg',
			detail:
				'Sans hypotension orthostatique, avec surveillance par auto-mesure tensionnelle trimestrielle.'
		});
	}
	if (age >= 80) {
		preventionCv.push({
			id: 'hta-age',
			title: 'Maximum 3 antihypertenseurs après 80 ans',
			detail: 'Pour limiter la iatrogénie, ne pas dépasser une trithérapie antihypertensive.'
		});
	}
	if (depistageAomi === 1) {
		preventionCv.push({
			id: 'aomi',
			title: 'Dépistage de l’AOMI (indications classiques)',
			detail:
				'Indications classiques : âge > 50 ans avec au moins 1 facteur de risque cardiovasculaire, ou âge ≥ 65 ans. Mesure de l’IPS.'
		});
	} else if (depistageAomi === 2) {
		preventionCv.push({
			id: 'aomi',
			title: 'Dépistage de l’AOMI (score PREVALENT ≥ 7)',
			detail: `Score PREVALENT estimé à ${scorePrevalent} : mesure de l’IPS recommandée.`
		});
	}

	const vaccins: { id: string; title: string; detail: string }[] = [
		{
			id: 'grippe',
			title: 'Vaccination antigrippale annuelle',
			detail: 'La vaccination contre la grippe est recommandée tous les ans en cas de diabète.'
		}
	];
	if (age >= 18 && age < 65) {
		vaccins.push({
			id: 'dtcp',
			title: 'Rappel dTcaPolio tous les 20 ans',
			detail:
				'Rappel du tétracoque à réaliser tous les 20 ans à partir de 25 ans (BoostrixTetra, Repevax).'
		});
	} else if (age >= 65) {
		vaccins.push({
			id: 'dtcp',
			title: 'Rappel dTcaPolio tous les 10 ans',
			detail:
				'À partir de 65 ans : rappel tous les 10 ans si la personne est en contact avec des nourrissons (BoostrixTetra, Repevax), sinon dTPolio seul (Revaxis).'
		});
	}
	vaccins.push({
		id: 'pneumocoque',
		title: 'Vaccination contre le pneumocoque',
		detail:
			'Recommandée dès lors que le contrôle glycémique nécessite des traitements : 1 dose Prevenar13 puis 1 dose Pneumovax 8 semaines après, rappel Pneumovax tous les 5 ans. Également recommandée chez l’insuffisant rénal, cardiaque, hépatique ou BPCO.'
	});
	if (age >= 65 && age <= 75) {
		vaccins.push({
			id: 'zona',
			title: 'Vaccination contre le zona',
			detail:
				'Recommandée pour toute personne âgée de 65 à 74 ans : 1 seule dose (Zostavax). Vaccin vivant atténué contre-indiqué chez les personnes immunodéprimées.'
		});
	}
	if (renal) {
		vaccins.push({
			id: 'hepatite-b',
			title: 'Vaccination contre l’hépatite B',
			detail:
				'Recommandée dès que le DFG passe sous les 45 mL/min/1,73 m². Contrôler la sérologie avant la primo-vaccination (schéma en 3 injections : HBVAXPRO 10 ou ENGERIX B20).'
		});
	}

	const cancers: { id: string; title: string; detail: string }[] = [];
	if (age < 25 || age >= 75 || (age < 50 && input.sexe === 'Homme')) {
		cancers.push({
			id: 'aucun',
			title: 'Pas de dépistage généralisé recommandé (sauf risque familial)',
			detail:
				'En dehors des critères d’âge et de sexe des programmes organisés, aucun dépistage généralisé n’est recommandé.'
		});
	}
	if (age >= 50 && age <= 74 && input.sexe === 'Femme') {
		cancers.push({
			id: 'sein',
			title: 'Mammographies tous les 2 ans (sein)',
			detail:
				'Toute femme de 50 à 74 ans, non à risque élevé, devrait bénéficier de mammographies tous les 2 ans, d’autant plus que le diabète augmente le risque de cancer du sein.'
		});
	}
	if (age >= 50 && age <= 74) {
		cancers.push({
			id: 'colorectal',
			title: 'Test immunologique tous les 2 ans (colorectal)',
			detail:
				'Dépistage du cancer colorectal de 50 à 74 ans, à risque modéré, tous les 2 ans par test immunologique OC Sensor.'
		});
	}
	if (age >= 25 && age < 66 && input.sexe === 'Femme') {
		cancers.push({
			id: 'col-uterus',
			title: 'Frottis cervico-vaginal tous les 3 ans (col de l’utérus)',
			detail:
				'Frottis recommandé à 25 ans, 26 ans, puis tous les 3 ans jusqu’à 65 ans révolus ; à interrompre seulement si les 2 derniers examens sont négatifs.'
		});
	}
	if (age >= 50 && age < 75 && input.sexe === 'Homme') {
		cancers.push({
			id: 'prostate',
			title:
				'Le dépistage systématique du cancer de la prostate par PSA n’est recommandé par aucune autorité sanitaire',
			detail:
				'Décision individuelle après information éclairée du patient (brochure InCa « Dépistage du cancer de la prostate : s’informer avant de décider »).'
		});
	}

	return {
		frcv,
		maladieCv,
		depistageAomi,
		scorePrevalent,
		score,
		risqueCv: { level, label: labels[level], explanation },
		ldlTarget,
		desir,
		objectifs,
		preventionCv,
		vaccins,
		cancers
	};
}
