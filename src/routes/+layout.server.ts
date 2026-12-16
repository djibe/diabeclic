import { questions, sources } from '#lib/content/questions.ts';

/** Only tiny aggregate counts are sent to the layout; the 400 KB bank stays on the server. */
export function load() {
	return {
		stats: {
			questionCount: questions.length,
			sourceCount: sources.length
		}
	};
}
