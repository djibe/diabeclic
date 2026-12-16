import { PUBLIC_SITE_URL } from '$app/env/public';

export const site = {
	url: PUBLIC_SITE_URL,
	name: 'DiabeClic',
	title: 'DiabeClic, les quiz du diabète type 2, alimentation, insuline et plus',
	description:
		"DiabeClic vous propose des quizz sur la maladie diabétique, la diététique, l'activité physique, les médicaments, l'insuline, l'impuissance et la vie quotidienne",
	author: 'Jean-Baptiste Fron',
	facebook: 'https://www.facebook.com/diabeclic',
	ogImage: '/img/og-image.jpg',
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
