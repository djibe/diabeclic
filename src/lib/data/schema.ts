import { z } from 'zod';

/** Themes that can own questions. `random` is a quiz mode, not a theme. */
export const questionThemeSchema = z.enum([
	'alimentation',
	'activite',
	'traitements',
	'insuline',
	'suivi',
	'sexualite',
	'vie'
]);

/** Optional patient profiles used to pick specific questions. */
export const profileSchema = z.enum(['neuropathie', 'rapide', 'obesite']);

export const sourceSchema = z.object({
	id: z.number().int().positive(),
	title: z.string().min(1),
	url: z.string().min(1)
});

export const questionSchema = z.object({
	id: z.number().int().positive(),
	theme: questionThemeSchema,
	statement: z.string().min(1),
	explanation: z.string().min(1),
	answer: z.boolean(),
	profile: profileSchema.nullable(),
	updatedAt: z.string().regex(/^\d{4}-\d{2}-\d{2}$/),
	sources: z.array(sourceSchema).max(3)
});

export const questionBankSchema = z.object({
	version: z.literal(1),
	license: z.literal('CC-BY-NC-4.0'),
	attribution: z.string().min(1),
	source: z.string().min(1),
	sources: z.array(sourceSchema),
	questions: z.array(questionSchema)
});

export type QuestionTheme = z.infer<typeof questionThemeSchema>;
export type Profile = z.infer<typeof profileSchema>;
export type Source = z.infer<typeof sourceSchema>;
export type Question = z.infer<typeof questionSchema>;
export type QuestionBank = z.infer<typeof questionBankSchema>;
