<script lang="ts">
	import Seo from '#lib/components/Seo.svelte';
	import Icon from '#lib/components/Icon.svelte';
	import ContactForm from '#lib/components/ContactForm.svelte';
	import { site } from '#lib/config/site.ts';
	import {
		availableThemes,
		educationThemes,
		quizStartHref,
		randomQuiz
	} from '#lib/content/themes.ts';

	let showBackToTop = $state(false);

	const quizTiles = [
		...availableThemes.map((theme) => {
			const quizTheme = { ...theme, profileKind: theme.profileKind };
			return {
				href: quizStartHref(quizTheme),
				color: theme.color,
				icon: theme.icon,
				label: theme.tileTitle
			};
		}),
		{
			href: `/quiz/${randomQuiz.id}`,
			color: randomQuiz.color,
			icon: randomQuiz.icon,
			label: randomQuiz.tileTitle
		}
	];

	const jsonLd = {
		'@context': 'http://schema.org',
		'@type': 'Organization',
		name: 'DiabeClic, les quiz diabète',
		description:
			'Tout ce qu’il faut savoir sur le diabète. Informations sûres et sans conflits d’intérêt.',
		url: site.url,
		logo: `${site.url}/img/android-chrome-512x512.png`,
		alternateName: 'DC',
		sameAs: [site.facebook]
	};

	function scrollToTop() {
		window.scrollTo({ top: 0, behavior: 'smooth' });
	}

	function onScroll() {
		showBackToTop = window.scrollY > 60;
	}
</script>

<svelte:window onscroll={onScroll} />

<Seo title={site.title} description={site.description} path="/" {jsonLd} />

<div id="page-top"></div>

<!-- Article intro -->
<article class="container-fluid" id="intro">
	<div class="container">
		<div class="row justify-content-center align-items-center text-dark py-5">
			<div class="col-lg-6 col-xl-5 col-xxl-4 text-center text-lg-start">
				<h1 class="display-1 text-white my-xl-5 fw-bold">
					Diabe<span class="px-2 text-white bg-rose rounded-3">Clic</span>
				</h1>
				<h2 class="h3 m-2 m-xl-4 text-white">
					<strong>Portail gratuit et indépendant</strong> d'information sur le
					<strong>diabète de type 2</strong>
					conçu par un médecin généraliste et les diabétologues de l'hôpital de Béthune (62).
				</h2>
				<h3 class="lead m-2 m-xl-4 text-white">
					DiabeClic vise à enrichir les connaissances des <strong>
						personnes vivant avec un diabète
					</strong>
					et de leur <strong>famille</strong> sur le diabète de type 2 au travers de quiz.
				</h3>
				<div class="mt-xl-5 mb-2 text-center">
					<a href="#intro-quiz" class="btn btn-round btn-lg btn-secondary mx-auto">Découvrir</a>
				</div>
			</div>
			<div class="d-none d-lg-block col-lg-6 col-xl-5 col-xxl-4 align-self-center text-center">
				<img
					class="img-fluid d-block mx-auto"
					src="/img/iphone-min.png"
					alt="DiabeClic, les quizz diabète sur smartphone"
					width="420"
					height="460"
				/>
			</div>
		</div>
	</div>
</article>

<!-- Article intro-quiz -->
<article
	class="row d-flex justify-content-center align-items-center bg-gris mx-0 py-5"
	id="intro-quiz"
>
	<div class="d-none d-md-flex col-lg-5 col-xl-4 flex-column align-items-center text-center">
		<Icon name="help" size={140} class="text-rose icone-intro" />
		<h2 class="d-none d-lg-block display-4 text-rose text-center">Les questions-réponses</h2>
	</div>
	<div class="col-lg-6 col-xxl-4">
		<div class="row">
			<div class="col-md-10 offset-md-1">
				<h2 class="display-4 my-xl-5 text-uppercase text-rose">Les quizz diabète</h2>
				<p class="lead my-4">
					Vous pouvez tester vos <strong>connaissances</strong> sur le diabète de type 2 au travers
					de
					<strong>quiz</strong>. Vous choisissez un thème, 10 questions se succèdent avec leurs
					corrections immédiates.
				</p>
				<p class="lead my-4">
					Relancez les quizz plusieurs fois, les questions seront toujours <strong>
						différentes
					</strong>.
				</p>
				<div class="my-xl-5 mb-2 text-center">
					<a href="#quiz" class="btn btn-round btn-primary btn-lg mx-auto">Choisir un quiz</a>
				</div>
			</div>
		</div>
	</div>
</article>

<!-- Article quiz -->
<article class="row bg-sombre mx-0 py-5" id="quiz">
	<header class="col-12 text-center">
		<h2 class="display-4 text-uppercase text-orange my-4">Les quiz du diabète type 2 par thème</h2>
	</header>
	<div class="col-12 col-xl-10 col-xxl-8 mx-auto">
		<div class="row px-md-5 justify-content-around py-3" id="bloc-tuiles">
			{#each quizTiles as tile (tile.href)}
				<div class="col-6 col-lg-4">
					<a class="tuile bg-{tile.color}" href={tile.href}>
						<Icon name={tile.icon} size={54} label="" />
						<span>{tile.label[0]}<br />{tile.label[1]}</span>
					</a>
				</div>
			{/each}
		</div>
	</div>
</article>

<!-- Article blog -->
<article class="row bg-bleu align-items-center justify-content-center mx-0 py-5" id="index-blog">
	<div class="col-md-10 col-lg-5 col-xl-4 mb-4 mb-lg-0">
		<div class="card text-center p-4 h-100 justify-content-center">
			<Icon name="facebook" size={72} class="text-bleu mx-auto mb-3" />
			<h3 class="h4">DiabeClic sur Facebook</h3>
			<p class="mb-3">
				Retrouvez toutes les mises à jour et informations concernant DiabeClic sur notre page
				Facebook.
			</p>
			<a
				class="btn btn-primary btn-round mx-auto"
				href={site.facebook}
				target="_blank"
				rel="nofollow noopener"
			>
				Voir la page Facebook
			</a>
		</div>
	</div>
	<div class="col-lg-6 col-xl-5">
		<div class="row">
			<div class="col-11 col-md-10 mx-auto text-white">
				<h2 class="display-4 text-uppercase text-white mt-md-4">Le blog</h2>
				<p class="lead my-4 text-white">
					Retrouvez toutes les mises à jour et informations concernant DiabeClic sur
					<a class="text-white" href={site.facebook} target="_blank" rel="nofollow noopener">
						notre page Facebook
					</a>.
				</p>
			</div>
		</div>
	</div>
</article>

<!-- Article intro-liste -->
<article
	class="row bg-gris d-flex justify-content-center align-items-center mx-0 py-5"
	id="intro-liste"
>
	<header class="my-4 col-12 col-lg-5 col-xxl-4 text-bleu order-12 order-lg-1">
		<h2 class="h2 text-uppercase text-dark">
			<strong>Éducation thérapeutique<br />au cours du diabète</strong>
		</h2>
		<p class="font-weight-normal text-dark lead p-3 my-4">
			Vous avez accès à toutes les questions-réponses abordées au cours du diabète de type 2, triées
			par thème.<br />
			Vous pouvez ainsi passer rapidement en revue vos connaissances.
		</p>
		<div class="text-center my-xl-5">
			<a href="#liste" class="btn btn-round btn-secondary btn-lg">Choisir un thème</a>
		</div>
	</header>
	<div
		class="my-xl-5 d-none d-md-flex col-lg-4 offset-lg-1 col-xxl-4 flex-column align-items-center order-1 order-lg-2 text-center"
	>
		<Icon name="book" size={140} class="text-secondary icone-intro" />
		<p class="h4 text-secondary d-none d-lg-block">
			Avec DiabeClic, explorez l'ensemble des connaissances en rapport avec le diabète de type 2.
		</p>
	</div>
</article>

<!-- Article liste -->
<article class="row bg-violet mx-0 py-5" id="liste">
	<header class="col-12 text-center my-lg-4">
		<h2 class="text-uppercase">
			<span class="bg-primary rounded-3 px-3 py-2 d-inline-block">
				Les grandes questions du diabète par thème
			</span>
		</h2>
	</header>
	<div class="col-12 col-xl-10 mx-auto col-xxl-8">
		<div class="row my-5 text-center" id="liste-icones">
			{#each educationThemes as theme (theme.id)}
				<div class="col-6 col-lg-4 col-xl-3 mb-4">
					<a href="/education/{theme.id}" aria-label="Éducation : {theme.educationTitle}">
						<span class="education-icon bg-{theme.color}">
							<Icon name={theme.icon} size={34} />
						</span>
					</a>
					<h3 class="h4 mt-3">
						<a href="/education/{theme.id}" class="text-white">{theme.educationTitle}</a>
					</h3>
					<p class="lead text-white d-none d-md-block small-lg">{theme.educationText}</p>
				</div>
			{/each}
		</div>
	</div>
</article>

<!-- Article outils -->
<article
	class="row bg-jaune d-flex justify-content-center align-items-center mx-0 py-5"
	id="outils"
>
	<div class="col-lg-5 col-xl-4 flex-column align-items-center text-center text-lg-start">
		<Icon name="gear" size={140} class="icone-intro text-dark d-none d-md-block mx-lg-0" />
		<h2 class="h2 text-uppercase my-4">Les outils diabète</h2>
		<p class="lead text-justify">
			Nous vous proposons différents outils en rapport avec le <strong>diabète de type 2</strong> ou
			le
			<strong>risque cardiovasculaire</strong>.
		</p>
	</div>
	<div class="col-12 col-md-10 col-lg-7 col-xl-5 mt-4 mt-lg-0">
		<div class="card card-body shadow">
			<div id="outils-liste">
				<a href="/findrisc" class="list-group-item">
					<h3 class="h5 text-violet">Calculer mon risque de diabète</h3>
					<p class="text-dark mb-0">
						<strong>
							Le score FINDRISC permet de calculer avec précision le risque de développer un diabète
							de type 2
						</strong>. Le but étant de pouvoir réagir dès maintenant en cas de risque augmenté.
					</p>
				</a>
				<a href="/activite-physique-ipaq" class="list-group-item">
					<h3 class="h5 text-violet">Mon niveau d'activité physique</h3>
					<p class="text-dark mb-0">
						Calculer son niveau de dépense physique grâce au <strong>
							questionnaire IPAQ en version courte
						</strong>.
					</p>
				</a>
				<a href="/questionnaire-stop-bang" class="list-group-item">
					<h3 class="h5 text-violet">Mon risque d'avoir des apnées du sommeil</h3>
					<p class="text-dark mb-0">
						Le <strong>questionnaire STOP-BANG</strong> est le score le mieux validé au plan international
						pour prédire le risque d'apnées du sommeil chez un adulte.
					</p>
				</a>
				<a href="/hypoglycemie" class="list-group-item">
					<h3 class="h5 text-violet">Mon insuline et mes hypos</h3>
					<p class="text-dark mb-0">
						Avec de l'insuline, une hypoglycémie pourrait survenir. Préparez la prochaine
						consultation avec votre médecin afin d'en reparler.
					</p>
				</a>
				<a
					href="https://www.la-fabrique-a-menus.fr/front/"
					target="_blank"
					rel="nofollow noopener"
					class="list-group-item"
				>
					<h3 class="h5 text-violet">
						Composer des menus équilibrés <Icon name="external-link" size={16} class="ms-1" />
					</h3>
					<p class="text-dark mb-0">
						Découvrir ce qu'est une <strong>alimentation équilibrée</strong>, composer des menus
						équilibrés pour toute la semaine, c'est sur MangerBouger.fr et La Fabrique à menus !
					</p>
				</a>
				<a href="/suivi-du-diabete" class="list-group-item">
					<h3 class="h5 text-violet">Espace médecins (version beta)</h3>
					<p class="text-dark mb-0">
						Le <strong>Suivi du diabète</strong> par DiabeClic, calculez le suivi optimal pour votre patient
						ayant un diabète de type 2. Objectif glycémique, LDL, suivi écho, aspirine, épreuve d'effort
						...
					</p>
				</a>
			</div>
		</div>
	</div>
</article>

<!-- Article contact -->
<article class="row bg-primary px-lg-4 mx-0 py-5" id="contact">
	<div
		class="col-lg-4 offset-xl-1 d-flex flex-column align-items-center justify-content-center text-center text-lg-start mb-4 mb-lg-0"
	>
		<Icon name="mail" size={120} class="text-white icone-intro d-none d-md-block" />
		<h2 class="display-4 text-white text-uppercase">Écrivez-nous</h2>
		<p class="lead text-white font-weight-normal">
			Vous avez des suggestions pour améliorer DiabeClic&nbsp;? Nous sommes à votre écoute&nbsp;!
		</p>
	</div>
	<div class="col-md-10 offset-md-1 col-lg-7 offset-lg-0 col-xl-5 offset-xl-1">
		<ContactForm />
	</div>
</article>

<button
	type="button"
	class="btn btn-primary btn-lg back-to-top {showBackToTop ? 'visible' : ''}"
	id="back-to-top"
	aria-label="Haut de la page"
	title="Haut de la page"
	onclick={scrollToTop}
>
	<Icon name="arrow-up" size={26} />
</button>
