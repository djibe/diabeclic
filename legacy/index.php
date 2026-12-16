<?php
session_start();
unset($_SESSION['numeroquestion']);
if (!isset($_SESSION['questions_faites'])){
	$_SESSION['questions_faites'] = array();
}

$titre = 'DiabeClic, les quiz du diabète type 2, alimentation, insuline et plus';
$meta_robots= 'index, follow';
$meta_description = "DiabeClic vous propose des quizz sur la maladie diabétique, la diététique, l'activité physique, les médicaments, l'insuline, l'impuissance et la vie quotidienne";
$meta_keywords= 'diabète, type 2, sucré, quiz, quizz, alimentation, diététique, activité physique, sport, insuline, piqure, aiguille, médicaments, traitements, impuissance, dysfonction érectile, cardiovasculaire, AVC, neuropathie, cardiopathie, infarctus, myocarde';
$style= 'article{content-visibility: auto;}';
?>

<?php ob_start();?>
<div id="fb-root"></div>
<script async defer crossorigin src="https://connect.facebook.net/fr_FR/sdk.js#xfbml=1&version=v9.0&appId=1167200500072267&autoLogAppEvents=1" nonce="T6WUUlDi"></script>
<main class="container-fluid" id="index">
	<!-- article intro -->
	<article class="row justify-content-center align-items-stretch text-dark" id="intro">
		<div class="col-lg-6 col-xl-5 col-xxl-4">
			<h1 class="display-1 text-white my-xl-5 wow fadeInLeft one">Diabe<span class="px-1 text-white bg-rose border-rounded z-2">Clic</span></h1>
			<h2 class="h3 m-2 m-xl-4"><strong>Portail gratuit et indépendant</strong> d'information sur le <strong>diabète de type 2</strong> conçu par un médecin généraliste et les diabétologues de l'hôpital de Béthune (62).</h2>
			<h3 class="lead font-weight-normal m-2 m-xl-4">DiabeClic vise à enrichir les connaissances des <strong>personnes vivant avec un diabète</strong> et de leur <strong>famille</strong> sur le diabète de type 2 au travers de quiz.</h3>
			<div class="mt-xl-5 mb-2 text-center">
				<a href="#intro-quiz" class="btn btn-round btn-lg btn-secondary mx-auto page-scroll ripple">Découvrir</a>
			</div>
		</div>
		<div class="d-none d-lg-block col-lg-6 col-xl-5 col-xxl-4 align-self-center">
			<img class="img-fluid d-block mx-auto" src="img/iphone-min.png" alt="DiabeClic, les quizz diabète" id="image-intro">
		</div>
	</article>
	<!-- article intro-quiz -->
	<article class="row d-flex justify-content-center align-items-center bg-gris" id="intro-quiz">
		<div class="d-none d-md-flex col-lg-5 col-xl-4 flex-column wow fadeInLeft align-items-center" data-wow-offset="300">
			<i class="fa fa-question-circle-o text-rose icone-intro"></i>
			<h3 class="d-none d-lg-block display-4 text-rose text-center">Les questions-réponses</h3>
		</div>
				
		<div class="col-lg-6 col-xxl-4">
			<div class="row wow fadeIn one">
				<div class="col-md-10 offset-md-1">
					<h3 class=" display-4 my-xl-5 text-uppercase text-rose">Les quizz diabète</h3><!--ARTICLE H3-->
					<p class="lead my-4 font-weight-normal">Vous pouvez tester vos <strong>connaissances</strong> sur le diabète de type 2 au travers de <strong>quiz</strong>. Vous choisissez un thème, 10 questions se succèdent avec leurs corrections immédiates.</p>
					<p class="lead my-4 font-weight-normal">Relancez les quizz plusieurs fois, les questions seront toujours <strong>différentes</strong>.</p>
					
					<div class="my-xl-5 mb-2 text-center">
						<a href="#quiz" class="btn btn-round btn-primary btn-lg mx-auto page-scroll ripple">Choisir un quiz</a>
					</div>		
				</div>
			</div>
		</div>
	</article>
    <!--  article QUIZ -->
    <article class="row bg-sombre" id="quiz">
			<header class="col-12 text-center">
				<h2 class="display-4 text-uppercase text-orange my-4">Les quiz du diabète type 2 par thème</h2><!--ARTICLE-->
			</header>
			<div class="col-12 col-xl-10 col-xxl-8 mx-auto">
				<div class="row wow fadeIn one px-md-5 d-flex justify-content-around flex-wrap" data-wow-offset="100" id="bloc-tuiles">
				
					<div class="col-6 col-lg-4">
						<a class="btn btn-lg btn-block hvr-grow tuile ripple bg-alimentation" href="/quiz-profil/alimentation" role="button"><i class="fa fa-cutlery fa-5x" aria-hidden="true"></i>
						<br>Diabète et<br>alimentation</a>
					</div>
					<div class="col-6 col-lg-4">
						<a class="btn btn-lg btn-block hvr-grow tuile ripple bg-activite" href="/quiz/activite" role="button"><i class="fa fa-bicycle fa-5x" aria-hidden="true"></i>
						<br>Diabète et<br>activité physique</a>
					</div>
					<div class="col-6 col-lg-4">
						<a class="btn btn-lg btn-block hvr-grow tuile ripple bg-traitement" href="/quiz/traitements" role="button"><i class="fa fa-plus-square fa-5x" aria-hidden="true"></i>
						<br>Traitements<br>médicamenteux</a>
					</div>
					<div class="col-6 col-lg-4">
						<a class="btn btn-lg btn-block hvr-grow tuile ripple bg-insuline" href="/quiz-profil/insuline" role="button"><i class="fa fa-eyedropper fa-5x" aria-hidden="true"></i>
						<br>Insuline et<br>surveillance <span class="d-none d-sm-inline">glycémique</span></a>
					</div>
					<div class="col-12 col-lg-4">
						<a class="btn btn-lg btn-block hvr-grow tuile ripple bg-suivi" href="/quiz-profil/suivi" role="button"><i class="fa fa-heartbeat fa-5x" aria-hidden="true"></i>
						<br>Suivi médical<br>et complications</a>
					</div>
					<div class="col-6 col-lg-4">
						<a class="btn btn-lg btn-block hvr-grow tuile ripple bg-random" href="/quiz/random" role="button"><i class="fa fa-question-circle fa-5x" aria-hidden="true"></i>
						<br>Questions<br>au hasard</a>
					</div>
					<div class="col-6 col-lg-4">
						<a class="btn btn-lg btn-block hvr-grow tuile ripple bg-sexualite" href="/quiz/sexualite" role="button"><i class="fa fa-mars fa-5x" aria-hidden="true"></i>
						<br>Sexualité<br>masculine</a>
					</div>
					<div class="col-6 col-lg-4">
						<a class="btn btn-lg btn-block hvr-grow tuile ripple bg-vie" href="/quiz/vie" role="button"><i class="fa fa-users fa-5x" aria-hidden="true"></i>
						<br>Vie<br>quotidienne</a>
					</div>
					<div class="col-6 col-lg-4">
						<a class="btn btn-lg btn-block hvr-grow tuile ripple bg-travail" href="/quiz/vie" role="button"><i class="fa fa-briefcase fa-5x" aria-hidden="true"></i>
						<br>Diabète<br>et travail</a>
					</div>
				</div>
			</div>
    </article>
	
	<!-- article blog -->
	<article class="row bg-bleu align-items-center justify-content-center" id="index-blog">
		<div class="col-md-10 col-lg-6 col-xl-5 col-xxl-4 wow fadeIn one mt-2">
			<div class="fb-page" data-href="https://www.facebook.com/diabeclic/" data-tabs="timeline" data-width="500" data-height="600" data-small-header="true" data-adapt-container-width="true" data-hide-cover="true" data-show-facepile="true" data-lazy="true"><blockquote cite="https://www.facebook.com/diabeclic/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/diabeclic/">DiabeClic</a></blockquote></div>
		</div>
		<div class="col-lg-6 col-xl-5 col-xxl-4 wow fadeIn one">
			<div class="row d-none d-lg-block">
				<div class="col-lg-4 offset-lg-4">
					<i class="fa fa-rss text-white icone-intro" aria-hidden="true"></i>
				</div>
			</div>
			<div class="row">
				<div class="col-11 col-md-10 mx-auto">
					<h3 class="display-4 text-uppercase text-white mt-md-4">Le blog</h3>
					<p class="lead font-weight-normal text-justify text-white ripple my-4">Retrouvez toutes les mises à jour et informations concernant DiabeClic sur <a class="text-white text-shadow" href="https://www.facebook.com/diabeclic" target="_blank" rel="nofollow noopener" title="Consulter notre page Facebook">notre page facebook</a>.</p>
				</div>
			</div>
		</div>
	</article>
	
	<!-- article intro-liste -->
	<article class="row bg-gris d-flex justify-content-center align-items-center" id="intro-liste">
	
		<header class="my-5 col-12 col-lg-5 col-xxl-4 text-bleu order-12">
			<h3 class="h2 text-uppercase"><strong>Éducation thérapeutique<br>au cours du diabète</strong></h3><!--ARTICLE H1-->
			
			<p class="font-weight-normal text-dark lead p-3 my-4">Vous avez accès à toutes les questions-réponses abordées au cours du diabète de type 2, triées par thème.<br>Vous pouvez ainsi passer rapidement en revue vos connaissances.</p>
					
			<div class="text-center my-xl-5">
				<a href="#liste" class="btn btn-round btn-secondary btn-lg page-scroll shadow-hvr ripple">Choisir un thème</a>
			</div>
		</header>
		<div class="my-xl-5 d-none d-md-flex col-lg-4 offset-lg-1 col-xxl-4 flex-column align-items-center">
			<i class="fa fa-book text-secondary icone-intro"></i>
			<h2 class="h4 text-secondary d-none d-lg-block">Avec DiabeClic, explorez l'ensemble des connaissances en rapport avec le diabète de type 2.</h2><!--ARTICLE H2-->
		</div>	
	</article>
	
	<!-- article Liste -->
	<article class="row bg-violet" id="liste">
			<header class="col-12 text-center my-lg-4">
				<h2 class="text-uppercase text-marron-fonce"><span class="bg-primary border-rounded px-3 py-2 z-2">Les grandes questions du diabète par thème</span></h2><!--ARTICLE-->
			</header>
			<div class="col-12 col-xl-10 mx-auto col-xxl-8">
				<div class="row my-5 text-center wow fadeIn one" id="liste-icones">
				
					<div class="col-6 col-lg-3 z-rounded">
						<a href="/education/alimentation">
							<span class="fa-stack fa-4x hvr-grow">
								<i class="fa fa-circle fa-stack-2x"></i>
								<i class="fa fa-cutlery fa-stack-1x icone-liste"></i>
							</span>
						</a>
						<h2 class=""><a href="/education/alimentation" class="text-white">Alimentation</a></h2><!--ARTICLE H2-->
						<p class="lead text-white d-none d-md-block">Au cours du diabète, une alimentation équilibrée et sans excès est primordiale</p>
					</div>	
						<div class="col-6 col-lg-3 z-rounded">
							<a href="/education/activite"><span class="fa-stack fa-4x hvr-grow">
							  <i class="fa fa-circle fa-stack-2x"></i>
							  <i class="fa fa-bicycle fa-stack-1x icone-liste"></i>
							</span></a>
							<h2><a href="/education/activite" class="text-white">Activité physique</a></h2>
							<p class="lead text-white d-none d-md-block">En savoir plus sur l'activité physique, les activités et comment elles participent au contrôle glycémique</p>
						</div>
						<div class="col-6 col-lg-3 z-rounded">
							<a href="/education/traitements"><span class="fa-stack fa-4x hvr-grow">
							  <i class="fa fa-circle fa-stack-2x"></i>
							  <i class="fa fa-plus-square fa-stack-1x icone-liste"></i>
							</span></a>
							<h2><a href="/education/traitements" class="text-white">Médicaments</a></h2>
							<p class="lead text-white d-none d-md-block">Vérifiez vos connaissances concernant les médicaments du diabète de type 2</p>
						</div>
						
						<div class="col-6 col-lg-3 z-rounded"><!--travail-->
							<a href="/education/vie"><span class="fa-stack fa-4x hvr-grow">
							  <i class="fa fa-circle fa-stack-2x"></i>
							  <i class="fa fa-briefcase fa-stack-1x icone-liste"></i>
							</span></a>
							<h2><a href="/education/vie" class="text-white">Travail</a></h2>
							<p class="lead text-white d-none d-md-block">Marier travail et diabète de type 2. Pour tout savoir.</p>
						</div>
						
						<div class="col-6 col-lg-3 z-rounded">
							<a href="/education/insuline"><span class="fa-stack fa-4x hvr-grow">
							  <i class="fa fa-circle fa-stack-2x"></i>
							  <i class="fa fa-eyedropper fa-stack-1x icone-liste"></i>
							</span></a>
							<h2><a href="/education/insuline" class="text-white">Insuline et<br>auto-surveillance</a></h2>
							<p class="lead text-white d-none d-md-block">Bien connaître le traitement par insuline contribue à renforcer la sécurité et les bénéfices du traitement</p>
						</div>
						
						<div class="col-6 col-lg-3 z-rounded">
							<a href="/education/suivi"><span class="fa-stack fa-4x hvr-grow">
							  <i class="fa fa-circle fa-stack-2x"></i>
							  <i class="fa fa-heartbeat fa-stack-1x icone-liste"></i>
							</span></a>
							<h2><a href="/education/suivi" class="text-white">Suivi médical et<br>complications</a></h2>
							<p class="lead text-white d-none d-md-block">Le suivi de la maladie chronique, les complications du diabète et leur suivi</p>
						</div>
						
						<!--<div class="clearfix visible-xs visible-sm visible-md"></div>-->
						
						<div class="col-6 col-lg-3 z-rounded">
							<a href="/education/sexualite"><span class="fa-stack fa-4x hvr-grow">
							  <i class="fa fa-circle fa-stack-2x"></i>
							  <i class="fa fa-mars fa-stack-1x icone-liste"></i>
							</span></a>
							<h2><a href="/education/sexualite" class="text-white">Sexualité masculine</a></h2>
							<p class="lead text-white d-none d-md-block">Découvrir les problèmes masculins et les traitements de l'impuissance</p>
						</div>
						
						<div class="col-6 col-lg-3 z-rounded"><!--vie-->
							<a href="/education/vie"><span class="fa-stack fa-4x hvr-grow">
							  <i class="fa fa-circle fa-stack-2x"></i>
							  <i class="fa fa-users fa-stack-1x icone-liste"></i>
							</span></a>
							<h2><a href="/education/vie" class="text-white">Vie quotidienne</a></h2>
							<p class="lead text-white d-none d-md-block">Les choses qui changent avec un diabète de type 2</p>
						</div>
				</div><!--row -->
			</div>
	</article><!--article liste-->
 
	<!-- article outils -->
	<article class="row bg-jaune d-flex justify-content-center align-items-center" id="outils">
		<div class="col-lg-5 col-xl-4 flex-column align-items-center wow fadeInLeft one">
			<i class="d-none d-md-flex align-self-center fa fa-cogs icone-intro" aria-hidden="true"></i>
			<h3 class="h2 text-uppercase my-4">Les outils diabète</h3>
			<p class="lead text-justify">Nous vous proposons différents outils en rapport avec le <strong>diabète de type 2</strong> ou le <strong>risque cardiovasculaire</strong>.</p>
		</div>
		<div class="col-12 col-md-8 offset-md-2 col-lg-7 offset-lg-0 col-xl-5 offset-xl-0 wow fadeIn two">
			<div class="card card-body shadow">
				<div class="list-group">
					<a href="/findrisc" class="list-group-item">
						<h4 class="text-violet">Calculer mon risque de diabète</h4>
						<p class="text-dark text-justify"><strong>Le score FINDRISC permet de calculer avec précision le risque de développer un diabète de type 2</strong>. Le but étant de pouvoir réagir dès maintenant en cas de risque augmenté.</p>
					</a>
					<a href="/activite-physique-ipaq" class="list-group-item">
						<h4 class="text-violet">Mon niveau d'activité physique</h4>
						<p class="text-dark text-justify">Calculer son niveau de dépense physique grâce au <strong>questionnaire IPAQ en version courte</strong>.</p>
					</a>
					<a href="/questionnaire-stop-bang" class="list-group-item">
						<h4 class="text-violet">Mon risque d'avoir des apnées du sommeil</h4>
						<p class="text-dark text-justify">Le <strong>questionnaire STOP-BANG</strong> est le score le mieux validé au plan international pour prédire le risque d'apnées du sommeil chez un adulte.</p>
					</a>
					<a href="/hypoglycemie" class="list-group-item">
						<h4 class="text-violet">Mon insuline et mes hypos</h4>
						<p class="text-dark text-justify">Avec de l'insuline, une hypoglycémie pourrait survenir. Préparez la prochaine consultation avec votre médecin afin d'en reparler.</p>
					</a>
					<a href="//www.la-fabrique-a-menus.fr/front/" target="_blank" rel="nofollow noopener" class="list-group-item link-noicon">
						<h4 class="text-violet">Composer des menus équilibrés <i class="fa fa-external-link ml-3" aria-hidden="true"></i></h4>
						<p class="text-dark text-justify">Découvrir ce qu'est une <strong>alimentation équilibrée</strong>, composer des menus équilibrés pour toute la semaine, c'est sur MangerBouger.fr et La Fabrique à menus !</p>
					</a>
					<a href="/suivi-du-diabete" class="list-group-item">
						<h4 class="text-violet">Espace médecins (version beta)</h4>
						<p class="text-dark text-justify">Le <strong>Suivi du diabète</strong> par DiabeClic, calculez le suivi optimal pour votre patient ayant un diabète de type 2. Objectif glycémique, LDL, suivi écho, aspirine, épreuve d'effort ...</p>
					</a>
				</div>
			</div>
		</div>
	</article>
	<!-- article Contact -->
	<article class="row bg-primary px-lg-4" id="contact">
		<div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1 flex-column align-items-center wow fadeIn one">
			<i class="d-none d-md-block fa fa-envelope-o text-white icone-mail" aria-hidden="true"></i>
			<h3 class="display-4 text-white text-uppercase">Écrivez-nous</h3>
			<p class="lead text-white text-justify font-weight-normal">Vous avez des suggestions pour améliorer DiabeClic&nbsp;? Nous sommes à votre écoute&nbsp;!</p>
		</div>	
		<div class="col-md-10 offset-md-1 mt-md-4 col-lg-6 offset-lg-0 col-xl-5 offset-xl-1 wow fadeInRight three bg-marron p-2 p-lg-5 border-rounded z-2">
			<form action="mail.php" method="post" id="contact-form">
				<div class="form-group" id="form-email">
					<input type="email" name="email" id="contact-email" class="form-control form-control-lg" placeholder="VOTRE EMAIL *" required autocomplete="email" oninput="setCustomValidity('')" oninvalid="setCustomValidity('Merci de renseigner votre e-mail')">
				</div>
				<div class="form-group">
					<textarea name="message" id="contact-message" class="form-control form-control-lg" rows="4" placeholder="VOTRE MESSAGE *" required oninput="setCustomValidity('')" oninvalid="setCustomValidity('Merci de nous en dire un peu plus ;-)')"></textarea>
				</div>
				<!--<div class="form-group offset-md-2">
					<div class="g-recaptcha" data-sitekey="6Le9XiITAAAAAHHKmQ3VcLmdST74hw5_hML3jhtM"></div>
				</div>-->
				<div class="text-center">
					<button type="submit" name="submit" class="btn btn-primary btn-lg ripple" id="envoyer">Envoyer <i class="fa fa-paper-plane fa-lg ml-2"></i></button>
				</div>
			</form>
		</div>
	</article>
	<!-- A LIRE : Tout savoir sur le diabète, mangerbouger
	appli : Le monde de Twip, objectif Cardinal, DiVe-->
	
	<aside>
		<a id="back-to-top" href="#page-top" class="btn btn-primary btn-lg back-to-top ripple" role="button" data-toggle="tooltip" title="Haut de la page"><span class="fa fa-arrow-up fa-2x"></span></a>
	</aside>
</main>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js" crossorigin></script>
<script>
$(function(){
	$(window).on('load scroll', function() {
	  if ($(document).scrollTop() > 60) {$('.navbar').addClass('bg-primary').css('box-shadow','0 6px 10px -4px rgba(0, 0, 0, 0.15)');
	  }else{ $('.navbar').removeClass('bg-primary').css('box-shadow','none');}
	});
	
	//$(this).scrollTop()>50?$("#back-to-top").fadeIn():$("#back-to-top").fadeOut()}),$("#back-to-top").click(function(){return $("#back-to-top").tooltip("hide"),$("body,html").animate({scrollTop:0},800),!1}),$("#back-to-top").tooltip("show");
	$(window).scroll(function(){$(this).scrollTop()>50?$("#back-to-top").fadeIn():$("#back-to-top").fadeOut()}),$("#back-to-top").click(function(){return $("#back-to-top").tooltip("hide"),$("body,html").animate({scrollTop:0},800),!1}),$("#back-to-top").tooltip("show"),$("#contact-form").submit(function(){return""===$.trim($("#contact-email").val())||""===$.trim($("#contact-message").val())?($("#form-email").addClass("has-error").addClass("has-feedback"),!1):void 0});

	// Add scrollspy to <body>
	$('body').scrollspy({target: ".navbar", offset: 60});
	// Add smooth scrolling on all links inside the navbar
	/*$(".page-scroll").on('click', function(e){
		if (this.hash !== ""){
		  e.preventDefault();
		  var hash = this.hash;
		  $('html, body').animate({scrollTop: $(hash).offset().top}, 900, 'swing', function(){
			window.location.hash = hash;
		  });
		}
	});*/
});
</script>
<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "Organization",
  "name": "DiabeClic, les quiz diabète",
  "description": "Tout ce qu'il faut savoir sur le diabète. Informations sures et sans conflits d'intérêt.",
  "url": "https://www.diabeclic.com",
  "logo": "https://www.diabeclic.com/img/android-chrome-512x512.png",
  "alternateName": "DC",
  "sameAs": [
    "https://www.facebook.com/diabeclic"
  ]
}
</script>
<!--<script defer async src="https://www.google.com/recaptcha/api.js?hl=fr"></script>-->
	
<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>