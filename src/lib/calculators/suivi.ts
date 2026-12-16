/**
 * Suivi du diabète de type 1 / type 2 — plan de soins personnalisé.
 *
 * Port of the decision rules in `legacy/controleurSuivi.php` (the 102 KB legacy controller),
 * restructured as pure data + functions. Numeric targets follows the legacy controller as published
 * (HAS 2017 dyslipidémies, ESC 2019, SFD). The recommendation texts are condensed versions of the
 * legacy HTML fragments; every trigger condition mirrors the legacy condition for the fields
 * exposed by the form.
 */
export type SuiviSex = 'Homme' | 'Femme';
export type SuiviDiabetesType = 'type1' | 'type2';
export type SuiviTreatment = 'regime' | 'ado' | 'insuline';
export type SuiviBalance = 'equilibre' | 'desequilibre';
export type SuiviAge75 = 'vigoureux' | 'fragile' | 'dependant';

export interface SuiviInput {
	sexe: SuiviSex;
	age: number;
	/** years since diagnosis: 10 (<10), 15 (10-15), 20 (15-20), 21 (>20) */
	anciennete: number;
	diabete: SuiviDiabetesType;
	traitement: SuiviTreatment;
	equilibre: SuiviBalance;
	agePlus75: SuiviAge75 | null;
	tabac: boolean;
	hta: boolean;
	heredite: boolean;
	pressionArterielle: number;
	cholesterolTotal: number;
	preventionSecondaire: boolean;
	idm: boolean;
	avcRecent: boolean;
	aomi: boolean;
	aomiSymptomatique: boolean;
	ircModeree: boolean;
	ircSevere: boolean;
	retinopathie: boolean;
	microalbuminurie: boolean;
	neuropathie: boolean;
}

export type SuiviCategory =
	| 'objectifs'
	| 'pps'
	| 'hygiene'
	| 'biologie'
	| 'complications'
	| 'traitements'
	| 'insuline'
	| 'vaccins'
	| 'cancers';

export interface Recommendation {
	id: string;
	category: SuiviCategory;
	title: string;
	detail: string;
}

export type SuiviRisk = 'tres_eleve' | 'eleve';

export interface SuiviResult {
	frcv: number;
	risk: SuiviRisk;
	riskLabel: string;
	riskExplanation: string;
	/** LDL target in g/L (null after 80 years: individual decision). */
	ldlTarget: number | null;
	/** HbA1c target in % (null when age ≥ 75 without frailty assessment). */
	hba1cTarget: string | null;
	statinIndicated: boolean;
	categories: { id: SuiviCategory; label: string }[];
	recommendations: Recommendation[];
}

export const SUIVI_CATEGORIES: { id: SuiviCategory; label: string }[] = [
	{ id: 'objectifs', label: 'Objectifs majeurs' },
	{ id: 'pps', label: 'Plan de soin personnalisé' },
	{ id: 'hygiene', label: 'Mesures hygiéno-diététiques' },
	{ id: 'biologie', label: 'Surveillance biologique' },
	{ id: 'complications', label: 'Suivi des complications' },
	{ id: 'traitements', label: 'Traitements médicamenteux' },
	{ id: 'insuline', label: 'Traitement par insuline' },
	{ id: 'vaccins', label: 'Vaccinations' },
	{ id: 'cancers', label: 'Dépistage des cancers' }
];

export function computeSuivi(input: SuiviInput): SuiviResult {
	const recos: Recommendation[] = [];
	const add = (id: string, category: SuiviCategory, title: string, detail: string) => {
		recos.push({ id, category, title, detail });
	};

	const age = input.age;
	const isType1 = input.diabete === 'type1';
	const isType2 = input.diabete === 'type2';
	const onInsulin = input.traitement === 'insuline';
	const desequilibre = input.equilibre === 'desequilibre';
	const renal = input.ircModeree || input.ircSevere;
	const ascvd =
		input.preventionSecondaire ||
		input.idm ||
		input.avcRecent ||
		input.aomi ||
		input.aomiSymptomatique;
	// --- Cardiovascular risk (ESC 2019: diabetes = high risk; target-organ damage/CVD = very high) ---
	let frcv = 0;
	if (input.tabac) frcv++;
	if (input.hta) frcv++;
	if (input.heredite) frcv++;
	if ((age >= 50 && input.sexe === 'Homme') || (age >= 60 && input.sexe === 'Femme')) frcv++;

	const veryHigh =
		ascvd || input.ircSevere || input.ircModeree || input.microalbuminurie || input.retinopathie;
	const risk: SuiviRisk = veryHigh ? 'tres_eleve' : 'eleve';
	const riskLabel = veryHigh ? 'très élevé' : 'élevé';
	const riskExplanation = veryHigh
		? 'Diabète avec atteinte d’organe cible ou maladie cardiovasculaire : risque cardiovasculaire très élevé.'
		: 'Diabète sans complication évoluée : risque cardiovasculaire élevé.';

	// --- Objectifs majeurs ---
	if (input.tabac) {
		add(
			'arret-tabac',
			'objectifs',
			'Arrêt du tabac',
			'Le sevrage tabagique est primordial au cours du diabète. Proposer les substituts nicotiniques (remboursés sur ordonnance dédiée), l’application Tabac info service ou le 3989.'
		);
	}
	add(
		'regime-mediterraneen',
		'objectifs',
		'Régime méditerranéen',
		'Réduire les graisses saturées (viandes rouges, biscuits), privilégier les céréales complètes, les légumes, les fruits, le poisson et les huiles végétales (olive, colza, noix).'
	);
	add(
		'activite-physique',
		'objectifs',
		'Activité physique ≥ 2h30 par semaine',
		'Atteindre progressivement au moins 150 minutes d’activité modérée par semaine (ou 75 minutes d’activité vigoureuse) et 2 à 3 séances de renforcement musculaire. Limiter la sédentarité prolongée.'
	);
	if (isType2 && age < 75) {
		add(
			'perte-poids',
			'objectifs',
			'Négocier une perte de poids (5-10 %)',
			'En cas de surpoids ou d’obésité, une perte de poids de 5 à 10 % améliore le contrôle glycémique et les facteurs de risque cardiovasculaire.'
		);
	}
	if (age < 65) {
		add(
			'traitement-hta',
			'objectifs',
			'Objectif tensionnel 130/80 mmHg',
			'Surveillance par automesure tensionnelle trimestrielle. Prendre le traitement antihypertenseur le soir. Réduction du sel, activité physique et alimentation équilibrée font partie du traitement.'
		);
	} else {
		add(
			'traitement-hta',
			'objectifs',
			'Objectif tensionnel ~< 135/75 mmHg',
			'PAS de 130 à 139 mmHg et PAD de 70 à 89 mmHg sans hypotension orthostatique ; automesure tensionnelle trimestrielle ; traitement antihypertenseur le soir.'
		);
	}
	if (input.hta && age >= 80) {
		add(
			'traitement-hta-geriatrie',
			'objectifs',
			'Maximum 3 antihypertenseurs après 80 ans',
			'Pour éviter la iatrogénie, la cible tensionnelle est adaptée et il ne faut pas dépasser une trithérapie antihypertensive.'
		);
	}

	// --- LDL target & statin ---
	let ldlTarget: number | null = null;
	let statinIndicated = false;
	if (age >= 80) {
		add(
			'objectif-ldl',
			'objectifs',
			'Peser le bénéfice de la poursuite du traitement hypolipémiant',
			'Évaluation au cas par cas de la poursuite d’un traitement hypolipémiant après 80 ans. Ne jamais introduire une statine après 80 ans.'
		);
	} else if (veryHigh) {
		ldlTarget = 0.55;
		statinIndicated = true;
		add(
			'objectif-ldl',
			'objectifs',
			'LDL cible < 0,55 g/L et statine systématique',
			'Du fait du très haut risque cardiovasculaire : objectif LDL < 0,55 g/L (ou réduction d’au moins 50 % de la valeur initiale), statine systématique. Contrôle du bilan lipidique 3 mois après chaque changement de dose. Ajouter l’ézétimibe si la cible n’est pas atteinte sous statine à dose maximale tolérée.'
		);
	} else {
		ldlTarget = 0.7;
		statinIndicated = true;
		add(
			'objectif-ldl',
			'objectifs',
			'LDL cible < 0,7 g/L',
			'Du fait du haut risque cardiovasculaire : objectif LDL < 0,7 g/L (ou réduction d’au moins 50 % de la valeur initiale). Contrôle du bilan lipidique 3 mois après chaque changement de dose de statine.' +
				(isType1
					? ' Discuter un traitement par statine en prévention athérosclérotique quel que soit l’âge ou le LDL de base.'
					: '')
		);
	}

	// --- HbA1c target ---
	let hba1cTarget: string | null;
	let hba1cDetail: string;
	if (age >= 75) {
		const profile = input.agePlus75 ?? 'fragile';
		if (profile === 'dependant') {
			hba1cTarget = '≤ 9 %';
			hba1cDetail =
				'Personne âgée « malade » : la priorité est d’éviter les complications aiguës (déshydratation, coma hyperosmolaire) et les hypoglycémies. Glycémies capillaires préprandiales entre 1 et 2 g/L et/ou HbA1c < 9 %.';
		} else if (profile === 'fragile') {
			hba1cTarget = '≤ 8 %';
			hba1cDetail =
				'Personne âgée fragile : contrôle glycémique limité à 8 %, ce qui diminue le risque d’hypoglycémies et les complications iatrogènes.';
		} else {
			hba1cTarget = '≤ 7 %';
			hba1cDetail =
				'Personne âgée vigoureuse : objectif personnalisé vers 7 %, comme la plupart des personnes diabétiques.';
		}
	} else if (input.aomiSymptomatique || input.ircSevere || input.avcRecent) {
		hba1cTarget = '≤ 8 %';
		hba1cDetail =
			'Un contrôle glycémique moins strict est préférable en cas d’artériopathie symptomatique, d’insuffisance rénale chronique sévère ou terminale, ou d’AVC récent.';
	} else if (input.retinopathie || input.ircModeree) {
		hba1cTarget = '≤ 7 %';
		hba1cDetail =
			'En cas de rétinopathie diabétique ou d’insuffisance rénale chronique modérée (stade 3), un contrôle glycémique ≤ 7 % permet de ralentir l’évolution des complications.';
	} else if (input.anciennete <= 15) {
		hba1cTarget = '≤ 6,5 %';
		hba1cDetail =
			'Objectif de 7 % en l’absence de comorbidités graves ou de complication cardiovasculaire évoluée. Préférer 6,5 % en cas d’espérance de vie > 15 ans sans maladie cardiovasculaire évoluée.';
	} else {
		hba1cTarget = '≤ 7 %';
		hba1cDetail =
			'Objectif de 7 % en l’absence de comorbidités graves ou de complication cardiovasculaire évoluée. Préférer 6,5 % en cas d’espérance de vie > 15 ans sans maladie cardiovasculaire évoluée.';
	}
	add('objectif-hba1c', 'objectifs', `HbA1c cible ${hba1cTarget}`, hba1cDetail);

	// --- Plan de soin personnalisé ---
	add(
		'ald-diabete',
		'pps',
		'Déclarer l’ALD n°8 et délivrer le Guide Patient HAS Diabète',
		'L’ALD permet le remboursement à 100 % des soins en rapport avec le diabète et l’accès au programme d’accompagnement.'
	);
	if (input.aomi) {
		add(
			'ald-aomi',
			'pps',
			'Délivrer le guide patient HAS artériopathie',
			'La prise en charge de l’AOMI s’inscrit dans le cadre de l’ALD et du guide patient de la HAS.'
		);
	}
	add(
		'suivi-diabetologique',
		'pps',
		'Liste des indications au suivi spécialisé',
		'Adresser au diabétologue en cas de diabète compliqué, de déséquilibre glycémique persistant, de traitement par insuline ou de situation particulière (grossesse, sujet âgé, pédiatrie).'
	);
	add(
		'suivi-cardiologique',
		'pps',
		'Suivi annuel par un cardiologue',
		'Les maladies cardiovasculaires sont la 1re cause de décès des personnes diabétiques. Un suivi cardiologique annuel est recommandé, a fortiori en présence d’autres facteurs de risque ou de complications.'
	);
	if (input.ircSevere) {
		add(
			'suivi-nephrologique',
			'pps',
			'Suivi par un néphrologue systématique',
			'Insuffisance rénale sévère ou terminale : co-suivi néphrologique systématique pour organiser la néphroprotection et anticiper le traitement de remplacement.'
		);
	}
	add(
		'cohorte-compare',
		'pps',
		'Proposer de rejoindre la cohorte ComPaRe',
		'ComPaRe (AP-HP) est une cohorte de patients atteints de maladies chroniques ouverte à tous les volontaires.'
	);

	// --- Mesures hygiéno-diététiques ---
	if (input.hta || input.aomi || input.retinopathie || input.microalbuminurie || renal) {
		add(
			'traitement-iec',
			'hygiene',
			'IEC ou ARA2',
			'En cas d’hypertension artérielle ou d’atteinte rénale (microalbuminurie, IRC, rétinopathie, AOMI) : IEC (ou ARA2 en cas d’intolérance), sans association des deux classes, avec contrôle de la créatininémie et de la kaliémie.'
		);
	}
	if (input.hta) {
		add(
			'apports-sodes',
			'hygiene',
			'Réduire les apports en sel à < 3 g/j',
			'Régime hyposodé strict dans le cadre de la néphroprotection et de l’hypertension artérielle : limiter le sel ajouté, les plats préparés, le pain et le fromage.'
		);
	}
	if (renal) {
		add(
			'apports-proteiques',
			'hygiene',
			'Apports protéiques de 0,8 à 1 g/kg/j',
			'Dans le cadre de la néphroprotection, limiter les apports en protéines à 0,8–1 g/kg de poids par jour.'
		);
		add(
			'suivi-dieteticien',
			'hygiene',
			'Suivi par un diététicien',
			'Accompagnement diététique nécessaire en cas d’insuffisance rénale pour adapter les apports en protéines, sodium, potassium et phosphore.'
		);
	}
	if (isType2) {
		add(
			'apnees-sommeil',
			'hygiene',
			'Dépister les apnées du sommeil',
			'25 à 50 % des personnes diabétiques de type 2 présentent un syndrome d’apnées obstructives du sommeil. Utiliser le questionnaire STOP-BANG.'
		);
	}

	// --- Surveillance biologique ---
	if (desequilibre || onInsulin) {
		add(
			'rythme-hba1c',
			'biologie',
			'HbA1c tous les 3 mois',
			'L’HbA1c devrait être contrôlée tous les 3 mois (rythme habituel).'
		);
	} else {
		add(
			'rythme-hba1c',
			'biologie',
			'HbA1c tous les 6 mois',
			'Une personne sans traitement à risque d’hypoglycémies et ayant toujours des résultats d’HbA1c à sa cible peut bénéficier d’un contrôle tous les 6 mois.'
		);
	}
	add(
		'rythme-creatininemie',
		'biologie',
		'Créatininémie annuelle (DFG estimé)',
		'Dépistage annuel de la maladie rénale chronique : évaluation du DFG (CKD-EPI) et de la microalbuminurie une fois par an ; rythme rapproché selon le néphrologue en cas d’IRC.'
	);
	add(
		'surveillance-microalbuminurie',
		'biologie',
		'Microalbuminurie sur échantillon annuelle',
		'La néphropathie diabétique est la 1re cause de dialyse en France. Rechercher une microalbuminurie au moins une fois par an.'
	);
	if (ldlTarget !== null && ldlTarget <= 1) {
		add(
			'surveillance-alat',
			'biologie',
			'Surveillance des ALAT annuelle',
			'Dosage des ALAT 2 mois après chaque changement de dose de statine, puis 1 fois par an tant qu’elles restent < 3N.'
		);
	}

	// --- Suivi des complications ---
	if (input.sexe === 'Femme' && age < 45) {
		add(
			'grossesse-diabetique',
			'complications',
			'Grossesse programmée, suivi diabétologique et objectif d’HbA1c < 6,5 %',
			'La grossesse doit être programmée avec un suivi endocrinologique rapproché et un objectif d’HbA1c < 6,5 % avant la conception.'
		);
	}
	if (renal) {
		add(
			'preservation-capital-veineux',
			'complications',
			'Préservation du capital veineux',
			'En vue d’une éventuelle fistule artério-veineuse, épargner les vaisseaux d’un bras (pas de prélèvements ni de perfusion) dès que le DFG baisse.'
		);
	}
	if (age >= 40 || input.tabac) {
		add(
			'depistage-bpco',
			'complications',
			'Dépister la BPCO',
			'Indications : âge ≥ 40 ans, tabagisme actif ou sevré > 10 paquets-années, symptômes respiratoires. Spirométrie à discuter.'
		);
	}
	add(
		'depistage-neuropathie',
		'complications',
		'Examen annuel des pieds au monofilament',
		'Dépistage annuel par examen des pieds au monofilament de 10 g et palpation des pouls pédieux et tibiaux postérieurs.'
	);
	if (input.neuropathie) {
		add(
			'neuropathie',
			'complications',
			'Soins podologiques 4 à 6 fois par an',
			'Neuropathie diabétique : soins de pédicurie réguliers, éducation à l’inspection quotidienne des pieds et chaussures fermées adaptées.'
		);
	}
	add(
		'suivi-ecg',
		'complications',
		'Électrocardiogramme de repos annuel',
		'ECG de repos annuel pour tous les diabétiques selon la HAS ; chez les diabétiques hypertendus ou en suspicion de maladie cardiovasculaire pour l’ESC.'
	);
	add(
		'suivi-ips',
		'complications',
		'Mesure annuelle de l’Index de Pression Systolique (IPS)',
		'Rechercher une artériopathie oblitérante des membres inférieurs par la mesure de l’IPS, en particulier après 40 ans ou en présence de facteurs de risque.'
	);
	if (input.aomi) {
		add(
			'suivi-aspirine',
			'complications',
			'Aspirine 75-325 mg/j',
			'Pour l’artériopathie symptomatique, l’aspirine est systématique en prévention secondaire (75 à 325 mg/j). En cas d’allergie, utiliser le clopidogrel 75 mg/j.'
		);
		add(
			'suivi-dopplers',
			'complications',
			'Échodopplers artériels TSA + membres inférieurs',
			'Rythme de suivi des échodopplers à planifier avec l’angiologue.'
		);
	} else if ((input.ircModeree && age < 75) || input.ircSevere) {
		add(
			'suivi-aspirine',
			'complications',
			'Aspirine 75 mg/j',
			'Insuffisance rénale chronique : aspirine 75 mg/j en prévention secondaire, hors IRC modérée liée à l’âge.'
		);
	} else if (risk === 'eleve' || risk === 'tres_eleve') {
		add(
			'suivi-aspirine',
			'complications',
			'Aspirine faible dose (à considérer)',
			'Chez les diabétiques à risque cardiovasculaire élevé ou très élevé, un traitement par aspirine faible dose 75-100 mg/j peut être considéré en l’absence de contre-indication formelle (IIb). Considérer l’ajout d’un IPP pour la prévention du saignement gastrique.'
		);
	}
	if (
		(input.hta && age >= 50) ||
		input.tabac ||
		input.aomiSymptomatique ||
		(ascvd && (input.hta || input.tabac || input.heredite))
	) {
		add(
			'suivi-epreuve-effort',
			'complications',
			'Discuter l’épreuve d’effort',
			'Chez le patient diabétique à haut risque cardiovasculaire (angor, artériopathie symptomatique, plusieurs facteurs de risque), discuter l’épreuve d’effort selon les recommandations SFC 2018 (voir la fiche « Indications à l’épreuve d’effort »).'
		);
	}
	if (input.sexe === 'Homme' && age >= 65 && age < 75 && input.tabac) {
		add(
			'depistage-aaa',
			'complications',
			'Dépistage de l’anévrisme de l’aorte abdominale',
			'Échographie abdominale une seule fois chez l’homme de 65 à 74 ans fumeur ou ancien fumeur.'
		);
	}
	if (input.aomi && renal) {
		add(
			'depistage-stenose-renale',
			'complications',
			'Échodoppler des artères rénales',
			'En cas d’artériopathie et d’insuffisance rénale, le doppler rénal cherche une sténose des artères rénales.'
		);
	}
	if (onInsulin || input.retinopathie || desequilibre) {
		add(
			'suivi-ophtalmologique',
			'complications',
			'Suivi ophtalmologique annuel',
			'Le suivi ophtalmologique, en complément du contrôle tensionnel, doit rester au moins annuel en cas de traitement par insuline, de rétinopathie avérée ou de diabète déséquilibré.'
		);
	} else {
		add(
			'suivi-ophtalmologique',
			'complications',
			'Suivi par ophtalmologue tous les 2 ans (si PA contrôlée)',
			'Le suivi ophtalmologique peut être réalisé tous les 2 ans si la personne est traitée par ADO avec un équilibre glycémique et tensionnel satisfaisant.'
		);
	}
	add(
		'suivi-odontologique',
		'complications',
		'Suivi dentaire annuel',
		'Le diabète expose à un surcroît de pathologies bucco-dentaires et la bouche est une porte d’entrée infectieuse : consultation dentaire au moins annuelle et brossage biquotidien.'
	);
	if (input.sexe === 'Homme') {
		add(
			'depistage-dysfonction-erectile',
			'complications',
			'Aborder la dysfonction érectile',
			'1 diabétique sur 2 présente une dysfonction érectile, marqueur de risque cardiovasculaire. Proposer le questionnaire IIEF-5.'
		);
	}
	if (isType1) {
		add(
			'depistage-coeliaque',
			'complications',
			'Dépistage de la maladie cœliaque',
			'Environ 10 % des personnes diabétiques de type 1 développent une maladie cœliaque : dosage des IgA anti-transglutaminase.'
		);
	}
	if (age >= 40 || input.hta) {
		add(
			'depistage-glaucome',
			'complications',
			'Dépistage opportuniste du glaucome',
			'Le glaucome doit être dépisté à l’occasion d’un examen ophtalmologique chez les personnes de plus de 40 ans, hypertendues ou diabétiques.'
		);
	}
	add(
		'suivi-psychologique',
		'complications',
		'Proposer un suivi psychologique',
		'Il est recommandé de proposer systématiquement un suivi psychologique : en France, 27 % des personnes diabétiques se déclarent dépressives.'
	);

	// --- Traitements médicamenteux ---
	if (input.traitement !== 'regime' && renal) {
		add(
			'adaptation-ado-irc',
			'traitements',
			input.ircSevere
				? 'Metformine contre-indiquée en IRC sévère'
				: 'Poursuite de la metformine à dose diminuée',
			input.ircSevere
				? 'En IRC sévère ou terminale (DFG < 30 mL/min/1,73 m²) : arrêt de la metformine. Discuter les alternatives (iSGLT2 selon DFG, insuline) avec le néphrologue.'
				: 'En IRC modérée (DFG 30-59) : poursuite de la metformine à dose diminuée (dose maximale adaptée au DFG) et contrôle rapproché de la fonction rénale.'
		);
	}
	if (age >= 75) {
		add(
			'adaptation-ado-age',
			'traitements',
			'Adaptation des antidiabétiques oraux après 75 ans',
			'Répaglinide et analogues du GLP-1 ne doivent pas être poursuivis après 75 ans. Les autres traitements peuvent être poursuivis à dose adaptée et selon la fonction rénale.'
		);
	}

	// --- Insuline ---
	if (onInsulin) {
		add(
			'insuline-lecteur',
			'insuline',
			'Lecteur de glycémie tous les 4 ans',
			'En France, aucun lecteur de glycémie n’est validé pour une durée supérieure à 4 ans ; ils sont garantis pendant ces 4 ans.'
		);
		add(
			'insuline-autopiqueur',
			'insuline',
			'Autopiqueur tous les ans',
			'L’usure du ressort détériore la qualité des piqûres : changer l’autopiqueur tous les ans et ne pas réutiliser les lancettes.'
		);
		add(
			'insuline-aiguilles',
			'insuline',
			'Aiguilles de 4 mm pour stylo injecteur',
			'Quel que soit l’âge, le sexe, l’IMC ou le site d’injection, les aiguilles employées doivent être de 4 mm.'
		);
		add(
			'insuline-hypoglycemies',
			'insuline',
			'Questionnaire sur les hypoglycémies à chaque consultation',
			'Faire le point sur les hypoglycémies à chaque consultation et vérifier le resucrage : dès que la glycémie est ≤ 0,70 g/L, prendre 15 g de glucides rapides, contrôler 15 minutes après.'
		);
	}

	// --- Vaccinations ---
	add(
		'vaccin-grippe',
		'vaccins',
		'Vaccination antigrippale annuelle',
		'Vaccination recommandée tous les ans et remboursée en cas de diabète.'
	);
	if (age >= 18 && age < 65) {
		add(
			'vaccin-dtcp',
			'vaccins',
			'Rappel dT(ca)Polio tous les 20 ans',
			'Rappel à 25 ans, 45 ans, 65 ans puis tous les 10 ans (BoostrixTetra, Repevax).'
		);
	} else if (age >= 65) {
		add(
			'vaccin-dtcp',
			'vaccins',
			'Rappel dT(ca)Polio tous les 10 ans',
			'À partir de 65 ans : rappel tous les 10 ans (dTPolio seul — Revaxis — si pas de contact avec des nourrissons).'
		);
	}
	add(
		'vaccin-pneumocoque',
		'vaccins',
		'Vaccination pneumocoque',
		'Recommandée chez la personne diabétique : 1 dose Prevenar13 puis 1 dose Pneumovax 8 semaines après, rappel Pneumovax tous les 5 ans.'
	);
	if (age >= 65 && age <= 74) {
		add(
			'vaccin-zona',
			'vaccins',
			'Vaccination zona',
			'Recommandée pour toute personne âgée de 65 à 74 ans (1 dose de vaccin vivant atténué, contre-indiqué en cas d’immunodépression).'
		);
	}
	if (renal) {
		add(
			'vaccin-hepatite-b',
			'vaccins',
			'Vaccination hépatite B',
			'Recommandée dès que le DFG passe sous 45 mL/min/1,73 m² ; contrôler la sérologie avant la primo-vaccination (3 injections).'
		);
	}

	// --- Cancers ---
	if (input.sexe === 'Femme' && age >= 50 && age <= 74) {
		add(
			'cancer-sein',
			'cancers',
			'Mammographies tous les 2 ans (sein)',
			'Dépistage organisé du cancer du sein de 50 à 74 ans, tous les 2 ans.'
		);
	}
	if (age >= 50 && age <= 74) {
		add(
			'cancer-colorectal',
			'cancers',
			'Test immunologique tous les 2 ans (colorectal)',
			'Dépistage organisé du cancer colorectal de 50 à 74 ans par test immunologique tous les 2 ans.'
		);
	}
	if (input.sexe === 'Femme' && age >= 25 && age < 66) {
		add(
			'cancer-col-uterus',
			'cancers',
			'Frottis cervico-vaginal tous les 3 ans (col de l’utérus)',
			'Frottis à 25 ans, 26 ans, puis tous les 3 ans jusqu’à 65 ans révolus.'
		);
	}
	if (input.sexe === 'Homme' && age >= 50 && age < 75) {
		add(
			'cancer-prostate',
			'cancers',
			'Pas de dépistage systématique du cancer de la prostate par PSA',
			'Aucune autorité sanitaire ne recommande le dépistage systématique par PSA : décision partagée avec le patient après information.'
		);
	}
	if (recos.every((r) => r.category !== 'cancers')) {
		add(
			'cancer-aucun',
			'cancers',
			'Pas de dépistage généralisé recommandé',
			'En dehors des critères d’âge et de sexe des programmes organisés, aucun dépistage généralisé n’est recommandé (sauf risque familial).'
		);
	}

	return {
		frcv,
		risk,
		riskLabel,
		riskExplanation,
		ldlTarget,
		hba1cTarget,
		statinIndicated,
		categories: SUIVI_CATEGORIES,
		recommendations: recos
	};
}
