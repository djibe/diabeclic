import { describe, expect, it } from 'vitest';
import {
	computeFindrisc,
	findriscImcPoints,
	type FindriscInput
} from '#lib/calculators/findrisc.ts';
import { computeStopBang, type StopBangInput } from '#lib/calculators/stopbang.ts';
import { computeIpaq, type IpaqInput } from '#lib/calculators/ipaq.ts';
import { computeIief5 } from '#lib/calculators/iief5.ts';
import {
	computePrevention,
	computeScore,
	type PreventionInput
} from '#lib/calculators/prevention.ts';
import { computeSuivi, type SuiviInput } from '#lib/calculators/suivi.ts';
import { imcCategory } from '#lib/calculators/imc.ts';

const findriscBase: FindriscInput = {
	agePoints: 2,
	weightKg: 70,
	heightCm: 175,
	waistPoints: 0,
	activityPoints: 0,
	fruitsPoints: 0,
	htaPoints: 0,
	prediabetesPoints: 0,
	familyPoints: 0
};

const stopbangBase: StopBangInput = {
	male: false,
	age50: false,
	snoring: false,
	tired: false,
	observed: false,
	hypertension: false,
	weightKg: 65,
	heightCm: 165,
	neckCircumference: false
};

const ipaqBase: IpaqInput = {
	intenseDays: 0,
	intenseHours: 0,
	intenseMinutes: 0,
	moderateDays: 0,
	moderateHours: 0,
	moderateMinutes: 0,
	walkDays: 0,
	walkEpisodes: 0
};

const preventionBase: PreventionInput = {
	sexe: 'Femme',
	age: 45,
	tabac: false,
	hta: false,
	heredite: false,
	pressionArterielle: 120,
	cholesterolTotal: 4,
	preventionSecondaire: false,
	avcRecent: false,
	aomi: false,
	ircModeree: false,
	ircSevere: false
};

const suiviBase: SuiviInput = {
	sexe: 'Homme',
	age: 60,
	anciennete: 20,
	diabete: 'type2',
	traitement: 'ado',
	equilibre: 'equilibre',
	agePlus75: null,
	tabac: false,
	hta: false,
	heredite: false,
	pressionArterielle: 130,
	cholesterolTotal: 5,
	preventionSecondaire: false,
	idm: false,
	avcRecent: false,
	aomi: false,
	aomiSymptomatique: false,
	ircModeree: false,
	ircSevere: false,
	retinopathie: false,
	microalbuminurie: false,
	neuropathie: false
};

const ids = (result: { recommendations: { id: string }[] }) =>
	result.recommendations.map((r) => r.id);

describe('IMC', () => {
	it('classifies IMC', () => {
		expect(imcCategory(17)).toBe('maigreur');
		expect(imcCategory(22)).toBe('normal');
		expect(imcCategory(27)).toBe('surpoids');
		expect(imcCategory(31)).toBe('obesite');
	});
});

describe('FINDRISC', () => {
	it('scores a low-risk profile as minime', () => {
		const r = computeFindrisc(findriscBase);
		expect(r.score).toBe(2);
		expect(r.category).toBe('minime');
		expect(r.riskPercent).toBe(1);
	});

	it('scores a high-risk profile as tres_eleve', () => {
		const r = computeFindrisc({
			agePoints: 3,
			weightKg: 95,
			heightCm: 170,
			waistPoints: 4,
			activityPoints: 2,
			fruitsPoints: 1,
			htaPoints: 2,
			prediabetesPoints: 5,
			familyPoints: 5
		});
		expect(r.imcPoints).toBe(3);
		expect(r.score).toBe(25);
		expect(r.category).toBe('tres_eleve');
		expect(r.riskPercent).toBe(50);
	});

	it('keeps legacy boundaries (IMC 30 = 1 point, score 20 = élevé)', () => {
		expect(findriscImcPoints(24.9)).toBe(0);
		expect(findriscImcPoints(25)).toBe(1);
		expect(findriscImcPoints(30)).toBe(1);
		expect(findriscImcPoints(30.1)).toBe(3);
		const r = computeFindrisc({
			agePoints: 3,
			weightKg: 95,
			heightCm: 170,
			waistPoints: 4,
			activityPoints: 2,
			fruitsPoints: 1,
			htaPoints: 2,
			prediabetesPoints: 0,
			familyPoints: 5
		});
		expect(r.score).toBe(20);
		expect(r.category).toBe('eleve');
	});

	it('assigns intermediate categories', () => {
		expect(computeFindrisc({ ...findriscBase, prediabetesPoints: 5 }).category).toBe('peu_eleve');
		expect(
			computeFindrisc({ ...findriscBase, prediabetesPoints: 5, familyPoints: 5 }).category
		).toBe('modere');
	});
});

describe('STOP-BANG', () => {
	it('is low risk for an asymptomatic woman', () => {
		const r = computeStopBang(stopbangBase);
		expect(r.score).toBe(0);
		expect(r.risk).toBe('faible');
	});

	it('is high risk with 5 points', () => {
		const r = computeStopBang({
			...stopbangBase,
			male: true,
			age50: true,
			snoring: true,
			tired: true,
			neckCircumference: true,
			weightKg: 90,
			heightCm: 175 // IMC 29.4 < 35
		});
		expect(r.imc).toBe(29.4);
		expect(r.score).toBe(5);
		expect(r.risk).toBe('eleve');
	});

	it('is medium risk with 3–4 points', () => {
		const r = computeStopBang({
			...stopbangBase,
			age50: true,
			snoring: true,
			weightKg: 100,
			heightCm: 165 // IMC 36.7 > 35
		});
		expect(r.score).toBe(3);
		expect(r.risk).toBe('moyen');
	});

	it('uses the alternative rule (≥ 2 STOP items + male / BMI>35 / neck)', () => {
		const r = computeStopBang({
			...stopbangBase,
			snoring: true,
			tired: true // alt = 2, score = 2, BMI 23.9
		});
		expect(r.score).toBe(2);
		expect(r.alternativeScore).toBe(2);
		expect(r.risk).toBe('faible'); // female, BMI ≤ 35, neck false
		expect(computeStopBang({ ...stopbangBase, snoring: true, tired: true, male: true }).risk).toBe(
			'eleve'
		);
	});
});

describe('IPAQ', () => {
	it('is low for a sedentary person', () => {
		const r = computeIpaq(ipaqBase);
		expect(r.mets).toBe(0);
		expect(r.level).toBe(1);
		expect(r.levelLabel).toBe('faible');
	});

	it('scores moderate activity as level 2', () => {
		const r = computeIpaq({ ...ipaqBase, intenseDays: 3, intenseHours: 1, intenseMinutes: 10 });
		expect(r.intenseMinutes).toBe(70);
		expect(r.intenseMets).toBe(560);
		expect(r.mets).toBe(560);
		expect(r.level).toBe(2);
		expect(r.levelLabel).toBe('modéré');
	});

	it('reaches level 3 with intense activity (≥ 1500 METs-min)', () => {
		const r = computeIpaq({ ...ipaqBase, intenseDays: 3, intenseHours: 3, intenseMinutes: 20 });
		expect(r.intenseMets).toBe(1600);
		expect(r.level).toBe(3);
		expect(r.levelLabel).toBe('élevé');
	});

	it('adds walking and moderate METs', () => {
		const r = computeIpaq({
			...ipaqBase,
			moderateDays: 5,
			moderateMinutes: 150,
			walkDays: 5,
			walkEpisodes: 10
		});
		expect(r.moderateMinutes).toBe(150);
		expect(r.moderateMets).toBe(600);
		expect(r.walkMinutes).toBe(60);
		expect(r.walkMets).toBeCloseTo(198, 5);
		expect(r.mets).toBeCloseTo(798, 5);
		expect(r.level).toBe(2);
	});
});

describe('IIEF-5', () => {
	it('classifies severity bands', () => {
		expect(computeIief5({ 1: 5, 2: 5, 3: 5, 4: 5, 5: 5 }).severity).toBe('aucune');
		expect(computeIief5({ 1: 5, 2: 4, 3: 4, 4: 4, 5: 4 }).severity).toBe('legere');
		expect(computeIief5({ 1: 3, 2: 3, 3: 3, 4: 3, 5: 3 }).severity).toBe('legere_a_moderee');
		expect(computeIief5({ 1: 2, 2: 2, 3: 2, 4: 2, 5: 1 }).severity).toBe('moderee');
		expect(computeIief5({ 1: 1, 2: 1, 3: 1, 4: 1, 5: 1 }).severity).toBe('severe');
	});
});

describe('Prévention cardiovasculaire', () => {
	it('computes SCORE codes and ranges', () => {
		const low = computeScore(preventionBase);
		expect(low.code).toBe('H0T0A4P2C4');
		expect(low.value).toBe(0.5);
		expect(low.rangeLabel).toBe('< 1 %');

		const high = computeScore({
			...preventionBase,
			sexe: 'Homme',
			age: 60,
			tabac: true,
			pressionArterielle: 160,
			cholesterolTotal: 6
		});
		expect(high.code).toBe('H1T1A6P6C6');
		expect(high.value).toBe(5);
		expect(high.rangeLabel).toBe('5 à 9 %');
	});

	it('explains why SCORE cannot be computed', () => {
		expect(computeScore({ ...preventionBase, age: 30 }).reason).toContain('avant 40 ans');
		expect(computeScore({ ...preventionBase, ircModeree: true }).reason).toContain(
			'insuffisance rénale'
		);
		expect(computeScore({ ...preventionBase, pressionArterielle: 190 }).reason).toContain(
			'180/110'
		);
	});

	it('returns a low-risk prevention plan for a healthy 45-year-old woman', () => {
		const r = computePrevention(preventionBase);
		expect(r.frcv).toBe(0);
		expect(r.risqueCv.level).toBe('faible');
		expect(r.ldlTarget).toBe('< 1,9 g/L');
		expect(r.depistageAomi).toBe(0);
		expect(r.preventionCv.some((p) => p.id === 'aomi')).toBe(false);
		expect(r.cancers.map((c) => c.id)).toEqual(['col-uterus']);
		expect(r.vaccins.map((v) => v.id)).toContain('grippe');
		expect(r.vaccins.map((v) => v.id)).not.toContain('zona');
	});

	it('handles secondary prevention, age ≥ 65 and vaccinations', () => {
		const r = computePrevention({
			...preventionBase,
			sexe: 'Homme',
			age: 72,
			tabac: true,
			hta: true,
			pressionArterielle: 150,
			cholesterolTotal: 5,
			aomi: true
		});
		expect(r.maladieCv).toBe(true);
		expect(r.risqueCv.level).toBe('tres_eleve');
		expect(r.ldlTarget).toBe('< 0,7 g/L');
		expect(r.score.calculable).toBe(false);
		expect(r.objectifs.length).toBeGreaterThan(0);
		expect(r.objectifs[0]).toContain('après 65 ans');
		expect(r.depistageAomi).toBe(1);
		expect(r.scorePrevalent).toBe(6);
		expect(r.preventionCv.map((p) => p.id)).toContain('tabac');
		expect(r.preventionCv.find((p) => p.id === 'aomi')?.title).toContain('indications classiques');
		expect(r.vaccins.map((v) => v.id)).toEqual(
			expect.arrayContaining(['grippe', 'dtcp', 'pneumocoque', 'zona'])
		);
		expect(r.vaccins.find((v) => v.id === 'dtcp')?.title).toContain('10 ans');
		expect(r.cancers.map((c) => c.id)).toEqual(expect.arrayContaining(['colorectal', 'prostate']));
	});

	it('classifies moderate IRC as high risk (legacy fix) and blocks SCORE', () => {
		const r = computePrevention({ ...preventionBase, sexe: 'Homme', age: 55, ircModeree: true });
		expect(r.score.calculable).toBe(false);
		expect(r.risqueCv.level).toBe('eleve');
		expect(r.ldlTarget).toBe('< 1 g/L');
		expect(r.vaccins.map((v) => v.id)).toContain('hepatite-b');
	});

	it('computes the DESIR risk for ages 30–64', () => {
		const male = computePrevention({
			...preventionBase,
			sexe: 'Homme',
			age: 55,
			tabac: true,
			hta: true,
			tourTaille: 2
		});
		expect(male.desir).toEqual({ score: 4, risk: '21 %' });

		const female = computePrevention({
			...preventionBase,
			sexe: 'Femme',
			age: 55,
			tourTaille: 3,
			atcdFamilialDiabete: true
		});
		expect(female.desir).toEqual({ score: 4, risk: '15 %' });

		expect(computePrevention({ ...preventionBase, age: 70, tourTaille: 2 }).desir).toBeNull();
	});
});

describe('Suivi du diabète', () => {
	const base = suiviBase;

	it('sets LDL and HbA1c targets for an uncomplicated diabetic patient', () => {
		const r = computeSuivi(base);
		expect(r.risk).toBe('eleve');
		expect(r.ldlTarget).toBe(0.7);
		expect(r.hba1cTarget).toBe('≤ 7 %');
		expect(r.statinIndicated).toBe(true);
		expect(ids(r)).toContain('objectif-ldl');
		expect(ids(r)).toContain('vaccin-grippe');
		expect(ids(r)).toContain('suivi-ophtalmologique');
		expect(r.recommendations.find((x) => x.id === 'suivi-ophtalmologique')?.title).toContain(
			'2 ans'
		);
		expect(ids(r)).toContain('rythme-hba1c');
		expect(r.recommendations.find((x) => x.id === 'rythme-hba1c')?.title).toBe(
			'HbA1c tous les 6 mois'
		);
	});

	it('targets HbA1c ≤ 6.5 % when diabetes duration is ≤ 15 years', () => {
		expect(computeSuivi({ ...base, anciennete: 10 }).hba1cTarget).toBe('≤ 6,5 %');
		expect(computeSuivi({ ...base, anciennete: 21 }).hba1cTarget).toBe('≤ 7 %');
	});

	it('adapts targets for very high risk patients', () => {
		const r = computeSuivi({ ...base, aomi: true, aomiSymptomatique: true, ircSevere: true });
		expect(r.risk).toBe('tres_eleve');
		expect(r.ldlTarget).toBe(0.55);
		expect(r.hba1cTarget).toBe('≤ 8 %');
		const all = ids(r);
		expect(all).toEqual(
			expect.arrayContaining([
				'suivi-aspirine',
				'suivi-nephrologique',
				'adaptation-ado-irc',
				'vaccin-hepatite-b',
				'objectif-hba1c'
			])
		);
		expect(all).not.toContain('insuline-lecteur');
	});

	it('handles geriatric profiles and stops statins targets after 80', () => {
		const fragile = computeSuivi({ ...base, age: 82, agePlus75: 'fragile', hta: true });
		expect(fragile.ldlTarget).toBeNull();
		expect(fragile.hba1cTarget).toBe('≤ 8 %');
		expect(ids(fragile)).toContain('traitement-hta-geriatrie');
		// Zona vaccine is recommended between 65 and 74 only (legacy rule).
		expect(ids(fragile)).not.toContain('vaccin-zona');
		expect(ids(computeSuivi({ ...base, age: 70 }))).toContain('vaccin-zona');

		expect(computeSuivi({ ...base, age: 85, agePlus75: 'dependant' }).hba1cTarget).toBe('≤ 9 %');
		expect(computeSuivi({ ...base, age: 80, agePlus75: 'vigoureux' }).hba1cTarget).toBe('≤ 7 %');
	});

	it('adds insulin-specific recommendations', () => {
		const r = computeSuivi({ ...base, traitement: 'insuline', equilibre: 'desequilibre' });
		const all = ids(r);
		expect(all).toEqual(
			expect.arrayContaining([
				'insuline-lecteur',
				'insuline-autopiqueur',
				'insuline-aiguilles',
				'insuline-hypoglycemies'
			])
		);
		expect(r.recommendations.find((x) => x.id === 'rythme-hba1c')?.title).toBe(
			'HbA1c tous les 3 mois'
		);
		expect(r.recommendations.find((x) => x.id === 'suivi-ophtalmologique')?.title).toContain(
			'annuel'
		);
	});

	it('covers cancer screening by age and sex', () => {
		const woman = computeSuivi({ ...base, sexe: 'Femme', age: 55 });
		expect(ids(woman)).toEqual(
			expect.arrayContaining(['cancer-sein', 'cancer-colorectal', 'cancer-col-uterus'])
		);
		expect(ids(woman)).not.toContain('cancer-prostate');

		const youngMan = computeSuivi({ ...base, sexe: 'Homme', age: 30 });
		expect(ids(youngMan)).toContain('cancer-aucun');
	});
});
