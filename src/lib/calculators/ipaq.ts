/**
 * IPAQ short form (7-day physical activity) — port of `legacy/vueIPAQ.php`.
 *
 * Faithfully reproduces the legacy MET computation:
 * - intense minutes = hours×60 + minutes (per day), × 8 METs
 * - moderate minutes = hours×60 + minutes (per day), × 4 METs
 * - walking = episodes × 6 minutes, × 3.3 METs
 * METs-minutes are therefore summed per-day durations, as the legacy calculator did.
 * Division-by-zero cases from the legacy code are guarded.
 */
export interface IpaqInput {
	intenseDays: number;
	intenseHours: number;
	intenseMinutes: number;
	moderateDays: number;
	moderateHours: number;
	moderateMinutes: number;
	walkDays: number;
	walkEpisodes: number;
	/** Only collected for the questionnaire; not used in scoring (legacy). */
	sittingHours?: number;
	sittingMinutes?: number;
}

export type IpaqLevel = 1 | 2 | 3;

export interface IpaqResult {
	level: IpaqLevel;
	levelLabel: 'faible' | 'modéré' | 'élevé';
	/** METs-minutes per week as displayed by the legacy page. */
	mets: number;
	intenseMinutes: number;
	moderateMinutes: number;
	walkMinutes: number;
	intenseMets: number;
	moderateMets: number;
	walkMets: number;
	totalDays: number;
}

export function computeIpaq(input: IpaqInput): IpaqResult {
	const intenseMinutes = input.intenseHours * 60 + input.intenseMinutes;
	const moderateMinutes = input.moderateHours * 60 + input.moderateMinutes;
	const walkMinutes = input.walkEpisodes * 6;

	const intenseMets = intenseMinutes * 8;
	const moderateMets = moderateMinutes * 4;
	const walkMets = walkMinutes * 3.3;

	let mets = intenseMets + moderateMets + walkMets;
	if (mets < 1) mets = 0;

	const totalDays = input.intenseDays + input.moderateDays + input.walkDays;

	// Legacy cascade: level 3 conditions first, then level 2 conditions overwrite it.
	let level: IpaqLevel | undefined;

	if (input.intenseDays >= 3 && intenseMets >= 1500) {
		level = 3;
	} else if (input.moderateDays > 0 && input.walkDays > 0 && totalDays >= 7 && mets >= 3000) {
		// Legacy checks isset() on the three day fields, which are always posted by the form.
		level = 3;
	}

	// Fix vs legacy: the level-2 cascade used to overwrite an already reached level 3,
	// which made the "élevé" level unreachable. Level 3 is now preserved.
	if (level !== 3) {
		if (input.intenseDays >= 3 && intenseMinutes / input.intenseDays >= 20) {
			level = 2;
		}
		if (input.moderateDays >= 5 && moderateMinutes / input.moderateDays >= 30) {
			level = 2;
		}
		if (input.walkDays >= 5 && input.moderateDays > 0 && walkMinutes / input.moderateDays >= 30) {
			level = 2;
		}
		if (totalDays >= 5 && mets >= 600) {
			level = 2;
		}
	}

	const finalLevel: IpaqLevel = level ?? 1;
	const levelLabel = finalLevel === 3 ? 'élevé' : finalLevel === 2 ? 'modéré' : 'faible';

	return {
		level: finalLevel,
		levelLabel,
		mets: Math.round(mets * 100) / 100,
		intenseMinutes,
		moderateMinutes,
		walkMinutes,
		intenseMets,
		moderateMets,
		walkMets,
		totalDays
	};
}
