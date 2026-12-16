/**
 * Converts `legacy/diabeclic.sql` (phpMyAdmin dump of the original PHP app)
 * into the typed JSON content bank in `src/lib/data/questions.json`.
 *
 * Run with: npm run import:sql
 *
 * Only the content tables are migrated: `questions` and `sources`.
 * The mutable legacy tables (counters, membres, questionnaires) are intentionally dropped.
 */
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { questionBankSchema, type Question, type Source } from '../src/lib/data/schema.ts';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const SQL_PATH = resolve(root, 'legacy/diabeclic.sql');
const OUT_PATH = resolve(root, 'src/lib/data/questions.json');

type SqlValue = string | number | null;

/**
 * Parses the VALUES tuples of an INSERT statement starting at `startIndex`
 * (just after the `VALUES` keyword), reading directly from the full SQL text
 * so semicolons or parentheses inside string literals are never mistaken for syntax.
 */
function parseTuples(sql: string, startIndex: number): { rows: SqlValue[][]; end: number } {
	const rows: SqlValue[][] = [];
	let i = startIndex;
	const n = sql.length;
	const valuesText = sql;

	const skipWs = () => {
		while (i < n && /\s/.test(valuesText[i])) i++;
	};

	const parseString = (): string => {
		i++; // opening quote
		let out = '';
		while (i < n) {
			const ch = valuesText[i];
			if (ch === '\\') {
				const next = valuesText[i + 1] ?? '';
				i += 2;
				switch (next) {
					case '0':
						out += '\0';
						break;
					case 'b':
						out += '\b';
						break;
					case 'n':
						out += '\n';
						break;
					case 'r':
						out += '\r';
						break;
					case 't':
						out += '\t';
						break;
					case 'Z':
						out += '\x1a';
						break;
					case "'":
					case '"':
					case '\\':
						out += next;
						break;
					default:
						// Unknown escape: keep the character (MySQL drops the backslash)
						out += next;
				}
				continue;
			}
			if (ch === "'") {
				if (valuesText[i + 1] === "'") {
					out += "'";
					i += 2;
					continue;
				}
				i++;
				return out;
			}
			out += ch;
			i++;
		}
		throw new Error('Unterminated SQL string literal');
	};

	while (i < n) {
		skipWs();
		if (i >= n) break;
		if (valuesText[i] === ',') {
			i++;
			continue;
		}
		if (valuesText[i] === ';') {
			i++;
			break;
		}
		if (valuesText[i] !== '(') {
			throw new Error(`Unexpected character "${valuesText[i]}" at offset ${i}`);
		}
		i++;
		const row: SqlValue[] = [];
		for (;;) {
			skipWs();
			if (valuesText[i] === ')') {
				i++;
				break;
			}
			if (valuesText[i] === "'") {
				row.push(parseString());
			} else {
				let raw = '';
				while (i < n && valuesText[i] !== ',' && valuesText[i] !== ')') {
					raw += valuesText[i];
					i++;
				}
				const trimmed = raw.trim();
				if (trimmed.toUpperCase() === 'NULL') row.push(null);
				else row.push(Number(trimmed));
			}
			skipWs();
			if (valuesText[i] === ',') {
				i++;
				continue;
			}
			if (valuesText[i] === ')') {
				i++;
				break;
			}
			throw new Error(`Malformed tuple near offset ${i}`);
		}
		rows.push(row);
	}
	return { rows, end: i };
}

/** Extracts every INSERT statement of a table as objects keyed by column name. */
function parseInsert(sql: string, table: string): Record<string, SqlValue>[] {
	const marker = `INSERT INTO \`${table}\` (`;
	const result: Record<string, SqlValue>[] = [];
	let searchFrom = 0;
	for (;;) {
		const start = sql.indexOf(marker, searchFrom);
		if (start === -1) break;
		const columnsEnd = sql.indexOf(') VALUES', start);
		const columns = sql
			.slice(start + marker.length, columnsEnd)
			.split(',')
			.map((c) => c.trim().replace(/^`|`$/g, ''));
		const valuesStart = columnsEnd + ') VALUES'.length;
		const { rows: tuples, end } = parseTuples(sql, valuesStart);
		for (const tuple of tuples) {
			if (tuple.length !== columns.length) {
				throw new Error(`Column count mismatch in ${table}: ${tuple.length} != ${columns.length}`);
			}
			const obj: Record<string, SqlValue> = {};
			columns.forEach((col, idx) => (obj[col] = tuple[idx]!));
			result.push(obj);
		}
		searchFrom = end;
	}
	return result;
}

const str = (v: SqlValue | undefined): string => (v === null || v === undefined ? '' : String(v));
const num = (v: SqlValue | undefined): number => Number(v ?? 0);

/**
 * The legacy explanations were authored by the site's doctors and only ever
 * contain plain text + entities + a few external <a> links. We rebuild anchors
 * with a strict allowlist so no other markup or attribute can slip into {@html}.
 */
function sanitizeExplanation(input: string): string {
	const normalized = input.replace(/\r\n?/g, '\n').trim();
	const withoutUnknownTags = normalized.replace(
		/<\/?([a-zA-Z][a-zA-Z0-9]*)\b[^>]*>/g,
		(tag, name) => {
			const lower = String(name).toLowerCase();
			if (lower !== 'a') return '';
			return tag;
		}
	);
	return withoutUnknownTags.replace(/<a\b([^>]*)>/gi, (_tag, attrs: string) => {
		const hrefMatch = /href\s*=\s*"([^"]*)"/i.exec(attrs);
		const href = (hrefMatch?.[1] ?? '').trim();
		if (!/^(https?:\/\/|mailto:)/i.test(href)) return '';
		const safeHref = href.replace(/"/g, '&quot;');
		return `<a href="${safeHref}" target="_blank" rel="nofollow noopener">`;
	});
}

function main() {
	const sql = readFileSync(SQL_PATH, 'utf8');

	const sourceRows = parseInsert(sql, 'sources');
	const sources: Source[] = sourceRows
		.map((row) => ({
			id: num(row.id_source),
			title: str(row.source_nom).trim(),
			url: str(row.source_http).trim()
		}))
		.filter((s) => s.id > 0)
		.sort((a, b) => a.id - b.id);

	const sourceById = new Map(sources.map((s) => [s.id, s]));

	const warnings: string[] = [];
	const questionRows = parseInsert(sql, 'questions');

	const questions: Question[] = questionRows
		.map((row) => {
			const id = num(row.id_question);
			const rawSources = [row.id_source1, row.id_source2, row.id_source3]
				.map(num)
				.filter((sid) => sid > 0);
			const seen = new Set<number>();
			const linked: Source[] = [];
			for (const sid of rawSources) {
				if (seen.has(sid)) continue;
				seen.add(sid);
				const source = sourceById.get(sid);
				if (!source) {
					warnings.push(`Question ${id}: unknown source id ${sid}`);
					continue;
				}
				linked.push(source);
			}
			const profile = str(row.profil).trim();
			return {
				id,
				theme: str(row.theme).trim() as Question['theme'],
				statement: str(row.intitule).replace(/\r\n?/g, '\n').trim(),
				explanation: sanitizeExplanation(str(row.correction)),
				answer: num(row.bonne_reponse) === 1,
				profile: profile === '' ? null : (profile as Question['profile']),
				updatedAt: str(row.date_modification).trim().slice(0, 10),
				sources: linked
			};
		})
		.sort((a, b) => a.id - b.id);

	// Questions without any source are valid, but surfacing them keeps the bibliography honest.
	for (const q of questions) {
		if (q.sources.length === 0) warnings.push(`Question ${q.id} has no source`);
	}

	const bank = questionBankSchema.parse({
		version: 1,
		license: 'CC-BY-NC-4.0',
		attribution: 'DiabeClic — Jean-Baptiste Fron et les diabétologues du CH de Béthune',
		source: 'legacy/diabeclic.sql',
		sources,
		questions
	});

	mkdirSync(dirname(OUT_PATH), { recursive: true });
	writeFileSync(OUT_PATH, JSON.stringify(bank, null, '\t') + '\n', 'utf8');

	const byTheme: Record<string, number> = {};
	const byProfile: Record<string, number> = {};
	for (const q of questions) {
		byTheme[q.theme] = (byTheme[q.theme] ?? 0) + 1;
		const key = q.profile ?? '(none)';
		byProfile[key] = (byProfile[key] ?? 0) + 1;
	}

	console.log(`Imported ${questions.length} questions and ${sources.length} sources → ${OUT_PATH}`);
	console.log('Questions by theme:', byTheme);
	console.log('Questions by profile:', byProfile);
	if (warnings.length > 0) {
		console.log(`\n${warnings.length} warning(s):`);
		for (const w of warnings) console.log(' - ' + w);
	}
}

main();
