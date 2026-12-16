<?php
session_start();
include 'controleur/controleur.php';
?>

<?php 
$titre = "Savoir si je suis impuissant";
$meta_robots= 'index, follow';
$meta_description = "Questionnaire officiel pour savoir si je suis impuissant ou la gravité des troubles de l'érection.";
$meta_keywords= 'score,STOP,BANG,questionnaire STOP-BANG,apnée,apnées,sommeil,apnées du sommeil,diabète';
$meta_canonical = 'https://www.diabeclic.com/questionnaire-stop-bang';
$meta_ogimage = 'og-stopbang.png';
$meta_ogwidth = '1200';
$meta_ogheight = '600';

$style="
.card-input-element+.card {
  height: calc(36px + 2*1rem);
  font-weight: bold;
  color: #757575;
  -webkit-box-shadow: none;
  box-shadow: none;
  border: 2px solid transparent;
  border-radius: 4px;
  margin: .5rem;
}

.card-input-element+.card:hover {
  cursor: pointer;
}

.card-input-element:checked+.card {
  border: 2px solid #6FD3D5;
  color: #6FD3D5;
  -webkit-transition: all .3s;
  -o-transition: all .3s;
  transition: all .3s;
}
";
?>

<?php ob_start();?>
<section class="bg-gris" id="findrisc">
	<header class="bg-primary bandeau">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-10 col-xl-8 text-white">
					<h1>Dépister l'impuissance et la dysfonction érectile</h1>
					<h2>Le <strong>questionnaire IIEF-5</strong></h2>
					<h3 class="lead">Ce questionnaire en 5 questions courtes permet d'évaluer votre fonction sexuelle au cours des 6 derniers mois.</h3>
					<p class="text-muted font-weight-normal text-small">Dernière mise à jour le <time datetime="2019-06-10">10 juin 2019</time> par JB.</p>
				</div>
			</div>
		</div>
	</header>
	
	<div class="container">
		<div class="row d-flex justify-content-center">
		<div class="col-lg-10 col-xl-8">
			<?php if ( isset($_POST['sexe']) ){
				echo '<div class="card card-body card-over-top shadow-lg animated fadeInUp">';
				conclusionSTOPBANG();
				echo '</div>';
				echo '
				<div class="container-fluid mb-lg-4">
				<div class="row">
					<div class="col-sm d-flex">
						<div class="card card-body flex-fill">
							<h4 class="card-title text-primary">Questionnaire IPAQ</h4>
							<p class="card-text">Automesure du niveau d\'activité physique.</p>
							<a href="/activite-physique-ipaq" class="stretched-link"></a>
						</div>
					</div>
					<div class="col-sm d-flex">
						<div class="card card-body flex-fill">
							<h4 class="card-title text-primary">Score Findrisc</h4>
							<div><p class="card-text">Automesure du risque de survenue de diabète.</p>
							<a href="/findrisc" class="stretched-link"></a></div>
						</div>
					</div>
					<div class="col-sm d-flex">
						<div class="card card-body flex-fill">
							<h4 class="card-title text-primary">Suivi du diabète</h4>
							<p class="card-text">Plan personnalisé de soins pour la personne diabétique.</p>
							<a href="/suivi-du-diabete" class="stretched-link"></a>
						</div>
					</div>
				</div>
			</div>';
				}
			?>
			<div class="card
				<?php if (!isset($_POST['sexe'])){echo 'card-over-top';}?>
				">
				
				<div class="card-body">
					<?php if (isset($_POST['sexe'])){
					echo '<h4 class="text-secondary mb-5">Compléter un nouveau questionnaire IIEF5 (version courte)</h4>';
					}?>
					<p class="mb-lg-5">Au cours des 6 derniers mois :</p>
					<form method="post" id="form-dysfonction-erectile">
						<div class="row">						
							<div class="col-12">
								<p class="font-weight-bold">1) À quel point étiez-vous sûr de pouvoir avoir une érection et de la maintenir&nbsp;?</p>
							</div>
							<div class="col-12 mt-3 d-flex justify-content-center">
								<label>
								  <input required type="radio" name="question-1" id="reponse1" value="1" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-row justify-content-between align-items-center">
								  Pas sûr du tout
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-1" id="possible2" value="2" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-row justify-content-between align-items-center">
								  Pas très sûr
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-1" id="possible3" value="3" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-row justify-content-between align-items-center">
								  Moyennement sûr
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-1" id="possible4" value="4" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-row justify-content-between align-items-center">
								  Sûr
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-1" id="possible5" value="5" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-row justify-content-between align-items-center">
								  Très sûr
								  </div>
								</label>
							</div>
						</div>	
						<hr role="presentation">
						<div class="row">
							<div class="col-12">
								<p class="font-weight-bold">2) Lorsque vous avez eu des érections à la suite de stimulations sexuelles, avec quelle fréquence votre pénis a-t-il été suffisamment dur pour permettre la pénétration&nbsp;?</p>
							</div>
							<div class="col-12 mt-3 d-flex flex-wrap justify-content-center">
								<label>
								  <input type="radio" name="question-2" id="reponse21" value="0" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  Je n'ai pas été stimulé sexuellement
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-2" id="reponse22" value="1" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  Presque jamais ou jamais
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-2" id="reponse23" value="2" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>Rarement</span>
								  <span class="text-muted font-weight-normal">Beaucoup - que la moitié du temps</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-2" id="reponse24" value="3" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>Quelquefois</span>
								  <span class="text-muted font-weight-normal">Environ la moitié du temps</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-2" id="reponse25" value="4" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>La plupart du temps</span>
								  <span class="text-muted font-weight-normal">Beaucoup + que la moitié du temps</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-2" id="reponse26" value="5" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>Presque tout le temps </span>
								  <span class="">ou tout le temps</span>
								  </div>
								</label>
							</div>
						</div>
						<hr role="presentation">
						<div class="row">
							<div class="col-12">
								<p class="font-weight-bold">3) Lorsque vous avez essayé d'avoir des rapports sexuels, avec quelle fréquence avez-vous pu rester en érection après avoir pénétré votre partenaire&nbsp;?</p>
							</div>
							<div class="col-12 mt-3 d-flex flex-wrap justify-content-center">
								<label>
								  <input type="radio" name="question-3" id="reponse31" value="0" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  <span>Je n'ai pas essayé d'avoir de rapports sexuels</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-3" id="reponse32" value="1" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  <span>Presque jamais ou jamais</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-3" id="reponse33" value="2" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>Rarement</span>
								  <span class="text-muted font-weight-normal">Beaucoup - que la moitié du temps</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-3" id="reponse34" value="3" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>Quelquefois</span>
								  <span class="text-muted font-weight-normal">Environ la moitié du temps</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-3" id="reponse35" value="4" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>La plupart du temps</span>
								  <span class="text-muted font-weight-normal">Beaucoup + que la moitié du temps</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-3" id="reponse36" value="5" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>Presque tout le temps </span>
								  <span class="">ou tout le temps</span>
								  </div>
								</label>
							</div>
						</div>
						<hr role="presentation">
						<div class="row">
							<div class="col-12">
								<p class="font-weight-bold">4) Pendant vos rapports sexuels, à quel point vous a-t-il été difficile de rester en érection jusqu'à la fin de ces rapports&nbsp;?</p>
							</div>
							<div class="col-12 mt-3 d-flex flex-wrap justify-content-center">
								<label>
								  <input type="radio" name="question-4" id="reponse41" value="0" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  <span>Je n'ai pas essayé d'avoir de rapports sexuels</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-4" id="reponse42" value="1" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  <span>Extrêmement difficile</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-4" id="reponse43" value="2" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  <span>Très difficile</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-4" id="reponse44" value="4" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  <span>Difficile</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-4" id="reponse45" value="5" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  <span>Pas difficile</span>
								  </div>
								</label>
							</div>
						</div>
						<hr role="presentation">
						<div class="row">
							<div class="col-12">
								<p class="font-weight-bold">5) Lorsque vous avez essayé d'avoir des rapports sexuels, avec quelle fréquence en avez-vous  été satisfait&nbsp;?</p>
							</div>
							<div class="col-12 mt-3 d-flex flex-wrap justify-content-center">
								<label>
								  <input type="radio" name="question-5" id="reponse51" value="0" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  <span>Je n'ai pas essayé d'avoir de rapports sexuels</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-5" id="reponse52" value="1" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex justify-content-center align-items-center">
								  <span>Presque jamais ou jamais</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-5" id="reponse53" value="2" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>Rarement</span>
								  <span class="text-muted font-weight-normal">Beaucoup - que la moitié du temps</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-5" id="reponse54" value="3" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>Quelquefois</span>
								  <span class="text-muted font-weight-normal">Environ la moitié du temps</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-5" id="reponse55" value="4" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>La plupart du temps</span>
								  <span class="text-muted font-weight-normal">Beaucoup + que la moitié du temps</span>
								  </div>
								</label>
								<label>
								  <input type="radio" name="question-5" id="reponse56" value="5" class="card-input-element d-none">
								  <div class="card card-body bg-light d-flex flex-column justify-content-center align-items-center">
								  <span>Presque tout le temps </span>
								  <span class="">ou tout le temps</span>
								  </div>
								</label>
							</div>
						</div>
						
						<div class="text-center mt-3 my-lg-5">
							<button type="submit" class="btn btn-primary btn-lg shadow-hvr" style="border-radius:23px" id="envoyer" aria-label="Connaître mon score">
								<i class="fa fa-cog fa-lg mr-2" aria-hidden="true"></i>Connaître mon score
							</button>
						</div>
					</form>
				</div>
			</div>
			<div class="card card-body">
				<h4 class="lead mt-0">Bibliographie</h4>
				<ol class="text-small">
					<li class="mb-1"><a href="//www.urofrance.org/fileadmin/medias/scores/score-IIEF5.pdf" target="_blank" rel="nofollow noopener">Urofrance. Score IIEF5 version abrégée</a></li>
				</ol>
			</div>
		</div>
		</div><!--row-->
	</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js"></script>
<script>
$(function() {

});
</script>
<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
  {
    "@type": "ListItem",
    "position": 1,
    "item": {
	  "@type": "WebSite",
      "@id": "https://www.diabeclic.com#outils",
      "name": "Les outils du diabète",
	  "image": "https://www.diabeclic.com/img/android-chrome-512x512.png"
    }
  },{
    "@type": "ListItem",
    "position": 2,
    "item": {
	  "@type": "WebPage",
      "@id": "https://www.diabeclic.com/questionnaire-IIEF5-impuissance",
      "name": "Dépister l'impuissance et la dysfonction érectile"
    }
  }]
}
</script>
<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>