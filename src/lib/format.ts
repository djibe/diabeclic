/** Formats an ISO date (YYYY-MM-DD) as dd/mm/yyyy without timezone pitfalls. */
export function formatDate(iso: string): string {
	const match = /^(\d{4})-(\d{2})-(\d{2})/.exec(iso);
	if (!match) return iso;
	return `${match[3]}/${match[2]}/${match[1]}`;
}
