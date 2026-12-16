/** Body mass index from kilograms and centimetres. */
export function computeImc(weightKg: number, heightCm: number): number {
	const meters = heightCm / 100;
	return weightKg / (meters * meters);
}

export type ImcCategory = 'maigreur' | 'normal' | 'surpoids' | 'obesite';

export function imcCategory(imc: number): ImcCategory {
	if (imc < 18.5) return 'maigreur';
	if (imc < 25) return 'normal';
	if (imc < 30) return 'surpoids';
	return 'obesite';
}
