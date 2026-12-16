import { expect, test } from '@playwright/test';

test('home page: hero, quiz tiles and Netlify contact form with honeypot', async ({ page }) => {
	await page.goto('/');
	await expect(page.locator('h1')).toContainText('DiabeClic');
	await expect(page.locator('#bloc-tuiles a.tuile')).toHaveCount(7);
	await expect(page.locator('#contact-form')).toHaveAttribute('data-netlify', 'true');
	await expect(page.locator('#contact-form')).toHaveAttribute('netlify-honeypot', 'bot-field');
	await expect(page.locator('#contact-form input[name="form-name"]')).toHaveValue('contact');
	await expect(page.locator('#contact-form input[name="bot-field"]')).toHaveCount(1);
	await expect(page.locator('#contact-form input[name="email"]')).toBeVisible();
	await expect(page.locator('#contact-form textarea[name="message"]')).toBeVisible();
});

test('education page lists the theme questions and opens a correction', async ({ page }) => {
	await page.goto('/education/sexualite');
	await expect(page.locator('h1')).toContainText("Troubles sexuels de l'homme");
	await expect(page.locator('.faq-list details')).toHaveCount(16);
	await page.locator('.faq-list details summary').first().click();
	await expect(page.locator('.faq-list details').first()).toHaveAttribute('open', '');
	await expect(page.locator('.faq-list .correction').first()).toBeVisible();
});

test('complete a 10-question quiz, get corrections and the results page', async ({ page }) => {
	await page.goto('/quiz/activite');
	for (let i = 1; i <= 10; i++) {
		await expect(page.locator('.quiz-compteur')).toContainText(`Question ${i} / 10`);
		await page.locator('label[for="reponse-1"]').click();
		await page.getByRole('button', { name: 'Voir la réponse' }).click();
		await expect(page.getByText(/Vous avez répondu/)).toBeVisible();
		await expect(page.locator('.correction')).toBeVisible();
		await page.locator('#questionsuivante').click();
	}
	await expect(page).toHaveURL(/\/resultats$/);
	await expect(page.getByText('FIN DU QUIZ')).toBeVisible();
	await expect(page.getByText(/sur un total de 10 questions/)).toBeVisible();
});

test('quiz profile step computes the IMC profile and starts the quiz', async ({ page }) => {
	await page.goto('/quiz-profil/alimentation');
	await page.locator('#poids').fill('100');
	await page.locator('#taille').fill('170');
	await page.getByRole('button', { name: 'Commencer le quiz' }).click();
	await expect(page).toHaveURL(/\/quiz\/alimentation$/);
	await expect(page.locator('.quiz-compteur')).toContainText('Question 1 / 10');
});

test('results page redirects when no quiz has been completed', async ({ page }) => {
	await page.goto('/resultats');
	await expect(page).toHaveURL(/\/quiz$/);
});

test('Findrisc calculator renders a result card', async ({ page }) => {
	await page.goto('/findrisc');
	await page.locator('label[for="homme"]').click();
	await page.locator('label[for="age5564"]').click();
	await page.locator('label[for="taille-3"]').click();
	await page.locator('label[for="activitenon"]').click();
	await page.locator('label[for="fruitmoins"]').click();
	await page.locator('label[for="HTAnon"]').click();
	await page.locator('label[for="prediabetenon"]').click();
	await page.locator('label[for="ATCDnon"]').click();
	await page.getByRole('button', { name: 'Connaître mon score' }).click();
	await expect(page.locator('#resultats')).toBeVisible();
	await expect(page.locator('#resultats')).toContainText('9 points');
	await expect(page.locator('#resultats')).toContainText('peu élevé');
});

test('Suivi du diabète calculator renders recommendations', async ({ page }) => {
	await page.goto('/suivi-du-diabete');
	await page.getByRole('button', { name: 'Calculer le suivi personnalisé' }).click();
	await expect(page.locator('#resultats')).toBeVisible();
	await expect(page.locator('#resultats')).toContainText('Risque cardiovasculaire élevé');
	await expect(page.locator('#resultats')).toContainText('LDL cible < 0,7 g/L');
	await expect(page.getByText('Plan de soin personnalisé')).toBeVisible();
});

test('unknown page renders the French 404 page', async ({ page }) => {
	const response = await page.goto('/cette-page-nexiste-pas');
	expect(response?.status()).toBe(404);
	await expect(page.getByText("La page n'existe pas ou plus !")).toBeVisible();
});

test('sitemap and robots are served', async ({ request }) => {
	const sitemap = await request.get('/sitemap.xml');
	expect(sitemap.ok()).toBe(true);
	const xml = await sitemap.text();
	expect(xml).toContain('/education/alimentation');
	expect(xml).not.toContain('/education/vie');
	expect(xml).toContain('<lastmod>');
	const robots = await request.get('/robots.txt');
	const txt = await robots.text();
	expect(txt).toContain('Sitemap: https://www.diabeclic.com/sitemap.xml');
	// Quiz pages carry a noindex meta instead of being disallowed: crawlers must be able to read it.
	expect(txt).not.toContain('Disallow: /quiz');
});
