import { computeImc } from '#lib/calculators/imc.ts';

/**
 * STOP-BANG questionnaire — port of `legacy/vueSTOPBANG.php` (`scoreSTOPBANG()`).
 * The "alternative" score counts the four STOP items only (snoring, tired, observed, pressure).
 */
export interface StopBangInput {
	male: boolean;
	age50: boolean;
	snoring: boolean;
	tired: boolean;
	observed: boolean;
	hypertension: boolean;
	weightKg: number;
	/** centimetres */
	heightCm: number;
	/** neck circumference ≥ 43 cm (men) / 41 cm (women) */
	neckCircumference: boolean;
}

export type StopBangRisk = 'eleve' | 'moyen' | 'faible';

export interface StopBangResult {
	score: number;
	alternativeScore: number;
	imc: number;
	risk: StopBangRisk;
}

export function computeStopBang(input: StopBangInput): StopBangResult {
	let score = 0;
	let alternativeScore = 0;

	if (input.snoring) {
		score++;
		alternativeScore++;
	}
	if (input.tired) {
		score++;
		alternativeScore++;
	}
	if (input.observed) {
		score++;
		alternativeScore++;
	}
	if (input.hypertension) {
		score++;
		alternativeScore++;
	}

	const imc = computeImc(input.weightKg, input.heightCm);
	if (imc > 35) score++;
	if (input.age50) score++;
	if (input.neckCircumference) score++;
	if (input.male) score++;

	let risk: StopBangRisk;
	if (
		score >= 5 ||
		(alternativeScore >= 2 && input.male) ||
		(alternativeScore >= 2 && imc > 35) ||
		(alternativeScore >= 2 && input.neckCircumference)
	) {
		risk = 'eleve';
	} else if (score >= 3) {
		risk = 'moyen';
	} else {
		risk = 'faible';
	}

	return { score, alternativeScore, imc: Math.round(imc * 10) / 10, risk };
}

export const STOPBANG_RESULTS: Record<StopBangRisk, { title: string; paragraphs: string[] }> = {
	eleve: {
		title: 'Votre risque de présenter des apnées du sommeil est élevé !',
		paragraphs: [
			'Il est impératif que vous en reparliez avec votre médecin afin qu’il vous oriente vers un centre de médecine du sommeil. Le diagnostic d’apnées du sommeil est très probable et doit être écarté du fait des complications qu’il peut engendrer.',
			'Toutefois, le diagnostic n’est pas certain, seule l’étude de votre sommeil permettra de conclure. En effet, si le questionnaire STOP-BANG permet de dépister 9 personnes sur 10 qui ont des apnées du sommeil (il est très sensible), 4 personnes sur 10 ayant un score positif au questionnaire ne souffrent pas d’apnées du sommeil. Donc l’hypothèse d’apnées du sommeil doit être écartée chez vous, elle est très probable mais pas certaine. Les complications des apnées du sommeil imposent d’étayer le diagnostic (hypertension artérielle, accidents de la route, altération de la qualité de vie, ...).'
		]
	},
	moyen: {
		title: 'Votre risque de présenter des apnées du sommeil est moyen.',
		paragraphs: [
			'Réévaluez avec votre médecin l’ensemble de vos symptômes afin qu’il puisse vous orienter si besoin vers un centre de médecine du sommeil.',
			'C’est important pour votre santé et votre qualité de vie !'
		]
	},
	faible: {
		title: 'Votre risque de présenter des apnées du sommeil est faible.',
		paragraphs: [
			'Néanmoins, vous pouvez souffrir d’autres troubles du sommeil !',
			'Si vous avez une fatigue ou une somnolence persistante, consultez votre médecin traitant afin d’identifier et d’explorer d’autres causes de ces symptômes.',
			'Vous pourrez ensemble évaluer l’opportunité de consulter un médecin du sommeil.'
		]
	}
};
