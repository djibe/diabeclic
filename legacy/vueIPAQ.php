<?php
session_start();
require_once 'controleur/controleur.php';
?>

<?php 
$titre = "Calculer mon niveau d'activité physique avec le score IPAQ";
$meta_robots = 'index, follow';
$meta_description = "Le questionnaire international IPAQ sur l'activité physique permet de connaître son niveau réel d'activité physique avec quelques questions";
$meta_keywords = 'IPAQ, auto-questionnaire, international, physical, activity, activité, physique, diabète';
$meta_canonical = 'https://www.diabeclic.com/activite-physique-ipaq';
$style = "";
?>

<?php
//questionnaire activite physique Ricci et Gagnon
if (isset($_POST['verification'])){
	$verification = 1;
}

//intense
if (isset($_POST['intenseheures'])){
	$intense_minutes = $_POST['intenseheures'] * 60;
}
if (isset($_POST['intenseminutes'])){
	$intense_minutes += $_POST['intenseminutes'];
}
if (isset($intense_minutes)){
	$intense_METS = $intense_minutes * 8;
	$METS = $intense_METS;
}

//moderee
if (isset($_POST['modereeheures'])){
	$moderee_minutes = $_POST['modereeheures'] * 60;
}
if (isset($_POST['modereeminutes'])){
	$moderee_minutes += $_POST['modereeminutes'];
}
if (isset($moderee_minutes)){
	$moderee_METS = $moderee_minutes * 4;
	$METS += $moderee_METS;
}

//marche
if (isset($_POST['marcheepisodes'])){
	$marche = $_POST['marcheepisodes'];
}
if (isset($marche)){
	$marche_minutes = $marche * 6;
	$marche_METS = $marche_minutes * 3.3;
	$METS += $marche_METS;
}
// Niveau 0
if (isset($verification) AND $METS < 1){
	$METS = 0;
}

//Niveau d'activité
//eleve = niveau 3
if( isset($_POST['intensejours']) ){
	if( $_POST['intensejours'] >= 3 AND $intense_METS >= 1500 ){
		$niveau = 3;
	}
	else if( isset($_POST['modereejours']) AND isset($_POST['marchejours']) AND isset($METS) ){
		if ( ($_POST['intensejours'] + $_POST['modereejours'] + $_POST['marchejours'] >= 7) AND $METS >= 3000 ){
			$niveau = 3;
		}
	}
}
//modere = niveau 2
if(isset($_POST['intensejours'])){
	if( $_POST['intensejours'] >= 3 AND ($intense_minutes/$_POST['intensejours'] >= 20) ){
		$niveau = 2;
	}
}
if( isset($_POST['modereejours']) AND isset($moderee_minutes) ){
	if( $_POST['modereejours'] >= 5 AND ($moderee_minutes/$_POST['modereejours'] >= 30) ){
		$niveau = 2;
	}
}
if( isset($_POST['marchejours']) AND isset($marche_minutes) ){
	if( $_POST['marchejours'] >= 5 AND $marche_minutes/$_POST['modereejours'] >= 30){
		$niveau = 2;
	}
}
if( isset($_POST['intensejours']) AND isset($_POST['modereejours']) AND isset($_POST['marchejours']) ){
	if(( $_POST['intensejours'] + $_POST['modereejours'] + $_POST['marchejours'] >= 5 ) AND $METS >= 600 ){
		$niveau = 2;
	}
}
//faible = 1
if (!isset($niveau)){
	$niveau = 1;
}

//explications
switch($niveau){
	case 1: 
		$niveau_string = "faible";
		break;
	case 2:
		$niveau_string = "modéré";
		break;
	case 3:
		$niveau_string = "élevé";
		break;
}
?>
<?php ob_start();?>

<div class="bg-light" id="findrisc">
<header class="bg-orange bandeau">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-sm-10 col-xl-8">
					<h1>Évaluer mon niveau d'activité physique avec l'IPAQ</h1>
					<h2><strong>Questionnaire d'activité IPAQ,</strong> pour faire le point sur mon activité physique de la vie quotidienne.</h2>
					<p class="font-weight-light">Dernière mise à jour le <time datetime="2018-09-27">27 septembre 2018</time> par JB</p>
				</div>
			</div>
		</div>
</header>

<main class="container">		
	<section class="row justify-content-center">
		<div class="col-md-10 col-xl-8">
				<?php if (!isset($verification)){
					echo '
					<div class="card card-body card-over-top">
						<h3 class="lead">L\' <strong>International Physical Activity Questionnaire</strong> est le questionnaire international le mieux validé pour estimer son niveau d\'activité physique.</h3>
						<p>Sa version courte, présentée ici, est tout aussi fiable.</p>
						<p>Nous nous intéressons aux différents types d’activités physiques que vous réalisez <strong>dans votre vie quotidienne</strong>.<br>
						Les questions suivantes portent sur le temps que vous avez passé à être actif physiquement au cours des <strong>7 derniers jours</strong>. Répondez à chacune de ces questions même si vous ne vous considérez pas comme une personne active. Les questions concernent les activités physiques que vous réalisez au travail, lorsque vous êtes chez vous, durant vos déplacements et pendant votre temps libre.</p>
					</div>
				';}
				?>
		</div>

				<?php
				if (isset($verification)){
					echo '
		<div class="col-md-10 col-xl-8">
					<div class="card card-body card-over-top">
							<h3 class="text-center">Mon niveau d\'activité physique</h3>
							<p>Votre niveau d\'activité physique est <span class="badge badge-info h5">'.$niveau_string.'</span>.<p>
							Votre énergie dépensée dans la semaine correspond à <span class="badge badge-info h6">'.$METS.'</span> METs-minutes (1 MET = 1kcal/kg/heure)</p>
							<p>L\'Organisation Mondiale de la Santé recommande une dépense équivalente de <span class="badge badge-info h6">600 à 1200</span> METs-minute par semaine pour l\'entretien d\'une bonne santé et la prévention des maladies cardio-vasculaires (chez les adultes de 18 à 64 ans).</p>
							<p class="font-weight-bold">Cela représente un minimim de 150 minutes d\'activités d\'intensité modérée par semaine.</p>
					</div>
		</div>
					';

					unset($METS);
				}
				// améliorations : résultat avec couleurs, bien ou pas, conséquences bénéfiques
				?>
					
				<form method="post" id="form-IPAQ">
							
		<div class="col-md-10 col-xl-8 mx-auto" id="bloc1">
			<div class="card card-body">
						<h3>1) Activités intenses des 7 derniers jours</h3>
						<p>Pensez à toutes les activités intenses que vous avez faites au cours des 7 derniers jours. Les activités physiques intenses font référence aux activités qui vous demandent un effort physique important et vous font respirer beaucoup plus difficilement que normalement. Pensez seulement aux activités que vous avez effectuées pendant au moins 10 minutes d’affilée.</p>
							
							<!--1a-->
							<div class="form-group">
							<label>Au cours des 7 derniers jours, combien y a-t-il eu de jours au cours desquels vous avez fait des <strong>activités physiques intenses</strong> comme porter des charges lourdes, bêcher, faire du VTT, de la natation ou jouer au football ?</label>
							<div class="input-group">
								<input type="number" class="form-control" step="1" min="1" max="7" pattern="[0-9]*" name="intensejours" id="intensejours">
								<div class="input-group-addon">jours</div>
							</div>
							</div>
							<div class="form-check">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox" name="intensenon" id="intensenon" value="0">
                                    Je n’ai pas eu d’activité physique intense
                                    <span class="form-check-sign"></span>
                                </label>
                            </div>
							
							
							<!--1b-->
					<div id="bloc1b" style="display:none">				
							<div class="form-group">
								<label class=" col-12">Au total, combien de temps avez-vous passé à faire des <strong>activités intenses au cours des 7 derniers jours ?</strong></label>
								<div class="col-12 col-md-4 col-md-offset-4">
								<div class="input-group">
								<input type="number" class="form-control" step="1" max="70" pattern="[0-9]*" name="intenseheures" id="intenseheures">
								<div class="input-group-addon">heure(s)</div>
								</div>
								</div>
							</div>
								
							<div class="form-group">
								<div class="col-12 col-md-4 col-md-offset-4">
								<div class="input-group">
									<input type="number" class="form-control" step="1" max="59" pattern="[0-9]*" name="intenseminutes" id="intenseminutes">
									<div class="input-group-addon">minute(s)</div>
								</div>
								</div>
							</div>
							
							<div class="form-group">
								<div class="form-check">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox" name="intensetempsnon" id="intensetempsnon">
                                    Je ne sais pas
                                    <span class="form-check-sign"></span>
                                </label>
								</div>
							</div>
					</div><!--bloc1b-->	
			</div>
		</div><!--bloc1-->								
							
							
							<!--bloc 2-->
		<div class="col-md-10 col-xl-8 mx-auto" id="bloc2" style="display:none">
			<div class="card card-body">
							<h3>2) Activités modérées des 7 derniers jours</h3>
							<p>Pensez à toutes les activités modérées que vous avez faites au cours des 7 derniers jours. Les activités physiques modérées font référence aux activités qui vous demandent un effort physique modéré et vous font respirer un peu plus difficilement que normalement. Pensez seulement aux activités que vous avez effectuées pendant au moins 10 minutes d’affilée (ex: marche rapide, gymnastique ou yoga, tondre la pelouse).</p>

							<div class="form-group">
							<label>Au cours des 7 derniers jours, combien y a-t-il eu de jours au cours desquels vous avez fait des activités physiques modérées comme porter des charges légères, passer l’aspirateur, faire du vélo tranquillement ou jouer au volley-ball ? Ne pas inclure la marche.</label>
							<div class="input-group">
								<input type="number" class="form-control" step="1" min="1" max="7" pattern="[0-9]*" name="modereejours" id="modereejours">
								<div class="input-group-addon">jour(s)</div>
							</div>
							</div>
							
							<div class="form-check">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox"  name="modereenon" id="modereenon">
                                    Je n’ai pas eu d’activité physique modérée
                                    <span class="form-check-sign"></span>
                                </label>
							</div>
							
							<!--bloc 2b-->
							<div id="bloc2b" style="display:none">
							
							<div class="form-group">
								<label>Au total, combien de temps avez-vous passé à faire des <strong>activités modérées au cours des 7 derniers jours ?</strong></label>
								<div class="input-group">
									<input type="number" class="form-control"step="1" max="70" pattern="[0-9]*" name="modereeheures" id="modereeheures">
									<div class="input-group-addon">heure(s)</div>
								</div>
							</div>
							
							<div class="form-group">
								<div class="input-group">
									<input type="number" class="form-control" step="1" max="59" pattern="[0-9]*" name="modereeminutes" id="modereeminutes">
									<div class="input-group-addon">minute(s)</div>
								</div>
							</div>
							
							<div class="form-check">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox"  name="modereetempsnon" id="modereetempsnon">
                                    Je ne sais pas
                                    <span class="form-check-sign"></span>
                                </label>
							</div>
							</div><!--bloc2b-->
			</div><!--bloc2-->
		</div>
							
		<!--bloc 3-->
		<div class="col-md-10 col-xl-8 mx-auto" id="bloc3">
			<div class="card card-body">
							<h3>3) La marche des 7 derniers jours</h3>
							<p>Pensez au temps que vous avez passé à marcher au moins 10 minutes d’affilée au cours des 7 derniers jours. Cela comprend la marche au lycée et à la maison, la marche pour vous rendre d’un lieu à un autre, et tout autre type de marche que vous auriez pu faire pendant votre temps libre pour la détente, le sport ou les loisirs.</p>

							<div class="form-group">
							<label>Au cours des 7 derniers jours, combien y a-t-il eu de jours au cours desquels vous avez marché pendant <strong>au moins 10 minutes d’affilée</strong> ?</label>
							<div class="input-group">
								<input type="number" class="form-control" step="1" min="1" max="7" pattern="[0-9]*" name="marchejours" id="marchejours">
								<div class="input-group-addon">jour(s)</div>
							</div>
							</div>
							
							<div class="form-check">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox"  name="marchenon" id="marchenon">
                                    Je n’ai pas fait de marche
                                    <span class="form-check-sign"></span>
                                </label>
							</div>
							
							<!--bloc 3b-->
							<div id="bloc3b">
							
							<div class="form-group">
							<label>Au total, combien d’épisodes de marche <strong>d’au moins 10 minutes d’affilée</strong>, avez-vous effectué au cours des 7 derniers jours ?</label>
							<div class="input-group">
								<input type="number" step="1" max="210" pattern="[0-9]*" name="marcheepisodes" id="marcheepisodes" class="form-control">
								<div class="input-group-addon">épisodes</div>
							</div>
							</div>
							
							<div class="form-check">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox"  name="marchetempsnon" id="marchetempsnon">
                                    Je ne sais pas
                                    <span class="form-check-sign"></span>
                                </label>
							</div>
							</div>
			</div>
		</div><!--bloc3-->
							
							<!--bloc 4-->
		<div class="col-md-10 col-xl-8 mx-auto" id="bloc4">
			<div class="card card-body">
							<h3>4) Temps passé assis au cours des 7 derniers jours</h3>
							<p>La dernière question porte sur le temps que vous avez passé assis pendant les jours de semaine, au cours des 7 derniers jours. Cela comprend le temps passé assis au lycée, à la maison, lorsque vous étudiez et pendant votre temps libre. Il peut s’agir par exemple du temps passé assis à un bureau, chez des amis, à lire, à être assis ou allongé pour regarder la télévision, devant un écran.</p>

							<div class="form-group">
								<label>Au cours des 7 derniers jours, pendant les jours de semaine, combien de temps, en moyenne, avez vous passé <strong>assis</strong> ?</label>
								<div class="input-group">
									<input type="number" step="1" max="70" pattern="[0-9]*" name="assisheures" id="assisheures" class="form-control">
									<div class="input-group-addon">heure(s)</div>
								</div>
							</div>
							
							<div class="form-group">
								<div class="input-group">
									<input type="number" step="1" max="59" pattern="[0-9]*" name="assisminutes" id="assisminutes" class="form-control">
									<div class="input-group-addon">minutes(s)</div>
								</div>
							</div>
							
							<div class="form-check">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox"  name="assisnon" id="assisnon">
                                    Je ne sais pas
                                    <span class="form-check-sign"></span>
                                </label>
							</div>
			</div>
		</div><!--bloc4-->
		
		<div class="col-md-10 col-xl-8 mx-auto">
			<input type="hidden" name="verification" value="1">

							<button type="submit" class="btn btn-primary btn-lg shadow-hvr ripple my-5" id="envoyer">
								<i class="fa fa-cog fa-lg mr-2" aria-hidden="true"></i>Calculer ma dépense physique
							</button>
					</form>
		</div>
					
					

		<div class="col-md-10 col-xl-8">			
			<div class="card card-body">
								<h4>Bibliographie</h4>
								<ol>
									<li><a href="//www.sfdiabete.org/sites/www.sfdiabete.org/files/files/ressources/1-s2.0-s1262363613000530.pdf" target="_blank" rel="nofollow noopener">SFD 2013 - Activité physique et diabète de type 2</a></li>
									<li><a href="//apps.who.int/iris/bitstream/handle/10665/44436/9789242599978_fre.pdf;jsessionid=67678A2CE5320416852138E971162032?sequence=1" target="_blank" rel="nofollow noopener">OMS 2010 - Recommandations mondiales sur l'activité physique pour la santé</a></li>
									<li><a href="//www.ncbi.nlm.nih.gov/pubmed/12900694" target="_blank" rel="nofollow noopener">Craig CL & Al 2003 - International physical activity questionnaire: 12-country reliability and validity</a></li>
								</ol>
						</div>
		</div>
	</section><!--row-->
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js"></script>
<script>
$(function(){
   $('#bloc3').hide();$('#bloc3b').hide();$('#bloc4').hide();$('#envoyer').hide();
   
//bloc1
   $('#intensenon').on('change', function(){
	   //ok
		if(this.checked){
			$('#intensejours').add('#intenseheures').add('#intenseminutes').val('');
			$('#intensetempsnon').attr('checked', false);
			$('#bloc1b').slideUp();
			$('#bloc2').slideDown("slow");
		}else{
			$('#bloc2').slideUp();
		}
	});

   $('#intensejours').on('keyup change', function(){
	   //ok
	  if($(this).val().length){
		$('#intensenon').attr('checked', false);
		$('#bloc1b').slideDown("slow");
		$('#bloc2').slideUp();
	  }else{
		$('#intenseheures').add('#intenseminutes').val('');
		$('#intensetempsnon').attr('checked', false);
		$('#bloc1b').slideUp("slow");
		}
	});

   $('#intenseheures').add('#intenseminutes').on('keyup change', function(){
	   //ok
	  if($(this).val().length){
		$('#intensetempsnon').attr('checked', false);
		$('#bloc2').slideDown("slow");
	  }
	  if ($('#intenseheures').val().length ==0 && $('#intenseminutes').val().length ==0){
		$('#bloc2').slideUp();
	  }
	});

	$('#intensetempsnon').click(function(){
			//ok
		if($(this).is(':checked')){
			$('#intenseheures').add('#intenseminutes').val('');
			$('#bloc2').slideDown("slow");
		}else{
			$('#bloc2').slideUp("slow");
		}
	});

//bloc2
   $('#modereenon').change(function(){
    if(this.checked){
		$('#modereejours').add('#modereeheures').add('#modereeminutes').val('');
		$('#modereetempsnon').attr('checked', false);
        $('#bloc2b').slideUp();
		$('#bloc3').slideDown("slow");
    }else{
		$('#bloc3').slideUp();
	}
	});
	
	$('#modereejours').on('keyup change', function(){
		if($(this).val().length){
			$('#modereenon').attr('checked', false);
			$('#bloc2b').slideDown("slow");
			$("#bloc3").slideUp("slow");
		}else{
			$('#bloc2b').slideUp("slow");
		}
	});
	
	$('#modereeheures').add('#modereeminutes').on('keyup change', function(){
		if($(this).val().length){
			$('#modereetempsnon').attr('checked', false);
			$('#bloc3').slideDown("slow");
		}
	});
	
	$('#modereetempsnon').click(function(){
		if($(this).is(':checked')){
			$('#modereeheures').add('#modereeminutes').val('');
			$("#bloc3").slideDown("slow");
		}else{
			$("#bloc3").slideUp("slow");
		}
	});

//bloc3
$('#marchenon').change(function(){
    if(this.checked){
		$('#marchejours').add('#marcheepisodes').val('');
		$('#marchetempsnon').attr('checked', false);
        $('#bloc3b').slideUp();
		$('#bloc4').slideDown("slow");
    }else{
		$('#bloc4').slideUp();
	}
	});
	
	$('#marchejours').on('keyup change', function(){
		if($(this).val().length){
			$('#marchenon').attr('checked', false);
			$('#bloc3b').slideDown("slow");
		}else{
			$('#marcheepisodes').val('');
			$('#marchetempsnon').attr('checked', false);
			$('#bloc3b').slideUp("slow");
		}
	});

 	$('#marcheepisodes').on('keyup change', function(){
	  if($(this).val().length){
		$('#marchetempsnon').attr('checked', false);
		$('#bloc4').slideDown("slow");
	  }else{
		  $('#bloc4').slideUp("slow");
	  }
	});
	
	$('#marchetempsnon').click(function(){
	if($(this).is(':checked')){
		$('#marcheepisodes').val('');
		$("#bloc4").slideDown("slow");
	}else{
		$("#bloc4").slideUp("slow");
	}
	});
 
//bloc4 
	$('#assisnon').change(function(){
		if(this.checked){
			$('#assisheures').add('#assisminutes').val('');
			$('#envoyer').slideDown();
		}else{
			$('#envoyer').slideUp();
		}
	});
	
	$('#assisheures').add('#assisminutes').on('keyup change', function(){
	  if($(this).val().length){
		$('#assisnon').attr('checked', false);
		$('#envoyer').slideDown();
	  }
	  if ($('#assisheures').val().length ==0 && $('#assisminutes').val().length ==0){
		$('#envoyer').slideUp();
	  }
	});
	
});
</script>
<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "item": {
      "@id": "https://www.diabeclic.com#outils",
      "name": "Les outils du diabète"
    }
  },{
    "@type": "ListItem",
    "position": 2,
    "item": {
      "@id": "https://www.diabeclic.com/activite-physique-ipaq",
      "name": "Évaluer mon niveau d'activité physique pour la santé"
    }
  }]
}
</script>
<script type="application/ld+json">
{	"@context": "http://schema.org",
	"@type": "Article",
	"headline": "Évaluer mon niveau d'activité physique avec l'IPAQ",
	"mainEntityOfPage": "True",
	"articleSection": "Outils",
	"author": "JB",
	"publisher": {
		"@type": "Organization",
		"name": "DiabeClic",
		"logo": {
			"@type": "imageObject",
			"url": "https://www.diabeclic.com/img/android-chrome-192x192.png"
		}
	},
	"about": "activité physique",
	"inLanguage": "fr",
	"keywords": "questionnaire activité physique IPAQ",
	"url": "https://www.diabeclic.com/activite-physique-ipaq",
	"datePublished": "2016-10-28",
	"dateCreated": "2016-10-28",
	"dateModified": "2018-09-27",
	"articleBody" : "L'International Physical Activity Questionnaire (IPAQ) est le questionnaire international le mieux validé pour estimer son niveau d'activité physique. Sa version courte, présentée ici, est tout aussi fiable. Nous nous intéressons aux différents types d’activités physiques que vous réalisez dans votre vie quotidienne. Les questions suivantes portent sur le temps que vous avez passé à être actif physiquement au cours des 7 derniers jours. Répondez à chacune de ces questions même si vous ne vous considérez pas comme une personne active. Les questions concernent les activités physiques que vous réalisez au travail, lorsque vous êtes chez vous, durant vos déplacements et pendant votre temps libre.",
	"image": {
		"@type": "imageObject",
		"url": "https://www.diabeclic.com/img/activite-physique-small-min.jpg",
		"height": "533",
		"width": "800"
	}
}
</script>
<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>