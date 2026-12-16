import { PUBLIC_SITE_URL } from '$app/env/public';

export const site = {
	url: PUBLIC_SITE_URL,
	name: 'DiabeClic',
	title: 'DiabeClic, les quiz du diabète type 2, alimentation, insuline et plus',
	description:
		'DiabeClic vous propose des quiz sur le diabète de type 2 : alimentation, activité physique, médicaments, insuline et vie quotidienne',
	author: 'Jean-Baptiste Fron',
	facebook: 'https://www.facebook.com/diabeclic',
	/** Brand name used for `og:site_name` and JSON-LD `Organization`/`WebSite` nodes. */
	ogSiteName: 'DiabeClic, mieux vivre avec un diabète de type 2',
	logo: '/img/android-chrome-512x512.png',
	ogImage: '/img/og-image.jpg',
	ogImageAlt: 'DiabeClic, quiz et outils d’éducation thérapeutique sur le diabète de type 2',
	ogImageWidth: '1563',
	ogImageHeight: '818',
	copyright: '© 2015-2026 DiabeClic. Tous droits réservés.',
	license: {
		code: 'CC-BY-NC-4.0',
		name: 'Creative Commons Attribution - Pas d’Utilisation Commerciale 4.0 International',
		url: 'https://creativecommons.org/licenses/by-nc/4.0/deed.fr'
	}
} as const;

export const contactFormName = 'contact';
