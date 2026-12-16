<?php
session_start();
require_once 'controleur/controleur.php';
?>

<?php 
$titre = 'Suivi du diabète et plan de soins du patient diabétique';
$meta_robots= 'index, follow';
$meta_description = "Connaître le suivi médical optimal du diabète : cholestérol, hypertension, hémoglobine glyquée, vaccins. Le suivi est calculé d'après les dernières recommandations";
$meta_keywords= 'suivi,diabète,prévention,cardiovasculaire,HbA1C,LDL,cholestérol,statine';
?>

<?php ob_start();?>
<article class="bg-light" id="suivi">
  <header class="bandeau bg-primary">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9 text-white">
          <h1 class="font-weight-light">Le suivi du diabète et du patient diabétique</h1>
          <h2 class="font-weight-light typography-title">Le suivi optimal du <strong>diabète</strong> de votre patient
            d'après les dernières recommandations des sociétés savantes.</h2>
          <p class="text-white-secondary">Dernière mise à jour le <time datetime="2019-10-21">21 octobre 2019</time> par
            JB.</p>
        </div>
      </div>
    </div>
  </header>

  <section class="container">
    <div class="row justify-content-center" id="suivi-diabete">

      <?php if (isset($_POST['age'])){
						require 'vueResultatsSuivi.php';
					}else{
					echo '
				<div class="col-lg-10 col-xl-9">
					<div class="jumbotron card-over-top">
							<h2 class="lead mb-3">Calculer le suivi personnalisé du diabète</h2>
							<p>Complétez le questionnaire pour connaître le plan personnalisé de soins. Cela prend 1 minute maximum.<br>
							Cet assistant est réservé à l\'évaluation de la personne atteinte de diabète type 2.</p>
							<p><strong>Mise en garde : l\'outil n\'a bénéficié d\'aucune validation académique.</strong></p>
							<p class="mb-0 text-muted">Pour avoir une "appli" sur smartphone, sous Chrome faites Menu -> Ajouter à l\'écran d\'accueil.</p>
					</div>	
				</div>';}?>

      <div class="col-lg-10 col-xl-9 mb-2 mb-lg-5">
        <form method="post" id="form-prevention">
          <div class="card">
            <div class="bg-primary card-header">
              <h3 class="card-title text-white">Comorbidités de mon patient</h3>
            </div>
            <div class="card-body">

              <?php if (isset($_POST['age'])){echo '<p class="lead">Compléter un nouveau formulaire :</p>';}?>

              <div class="row form-group d-flex align-items-center">
                <div class="col-12">
                  <p class="lead font-weight-normal">1<span class="text-muted">/5</span> ) Facteurs de risque
                    cardiovasculaire</p>
                  <!--liste HAS 2017 dyslipidemies -->
                </div>
                <div class="col-lg-2">
                  <label>Diabète :</label>
                </div>
                <div class="col-lg-10">
                  <div class="btn-group btn-group-toggle" data-toggle="buttons">
                    <!--<label class="btn btn-secondary"><input type="radio" name="diabete" value="diabetenon"
                        required disabled>Non</label>-->
                    <label class="btn btn-secondary active"><input type="radio" name="diabete" value="type2"
                        checked>Type 2</label>
                    <label class="btn btn-secondary"><input type="radio" name="diabete" value="type1">Type 1</label>
                  </div>
                  <small class="form-text text-black-secondary">Pour l'instant l'appli ne fonctionne que pour le patient
                    avec un diabète.</small>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-lg-2">
                  <label>Autres :</label>
                </div>
                <div class="col-lg-10 d-flex">
                  <div class="btn-group-toggle" data-toggle="buttons">
                    <label class="btn btn-secondary"><input type="checkbox" name="tabac" id="tabac"><span
                        data-toggle="tooltip" title="Tabagisme actif ou sevré depuis moins de 3 ans"
                        data-container="body">Tabac</span></label>
                  </div>
                  <div class="btn-group-toggle ml-2" data-toggle="buttons">
                    <label class="btn btn-secondary"><input type="checkbox" name="HTA" id="HTA"><span
                        data-toggle="tooltip" title="Hypertension artérielle traitée ou non"
                        data-container="body">Hypertension</span></label>
                  </div>
                  <div class="btn-group-toggle ml-2" data-toggle="buttons">
                    <label class="btn btn-secondary"><input type="checkbox" name="heredite" id="heredite"><span
                        data-toggle="tooltip"
                        title="ATCD familial au 1er degré:<br>d'infarctus du myocarde ou<br>de mort subite chez un homme &le; 55 ans<br> ou une femme &le; 65 ans"
                        data-container="body">Hérédité</span></label>
                  </div>
                </div>
              </div>

              <div class="row form-group" id="div_HTA" style="display:none">
                <div class="col-lg-2">
                  <label for="pressionArterielle" class="" data-toggle="tooltip"
                    title="Moyenne des valeurs tensionnelles sur 2 consultations">Pression systolique:</label>
                </div>
                <div class="col-lg-10">
                  <input type="text" class="form-control" id="pressionArterielle" name="pressionArterielle" value="120">
                  <small class="form-text text-muted">Moyenne des valeurs tensionnelles sur 2 consultations</small>
                </div>
              </div>

              <div class="row form-group">
                <div class="col-lg-2">
                  <label for="cholesterolTotal" class="">Cholestérol total&nbsp;:</label>
                </div>
                <div class="col-lg-10">
                  <div class="input-group">
                    <input type="text" class="form-control" id="cholesterolTotal" name="cholesterolTotal" value="4">
                  </div>
                  <small class="form-text text-muted"><span id="conversionCholesterol">1.5</span> g/L</small>
                </div>
              </div>

              <div class="row form-group d-flex align-items-center">
                <div class="col-lg-2">
                  <label class="">Sexe :</label>
                </div>
                <div class="col-lg-10">
                  <div class="btn-group btn-group-toggle" data-toggle="buttons">
                    <label class="btn btn-secondary waves-attach"><input type="radio" name="sexe" value="Homme"
                        id="sexem" required><i class="fa fa-male fa-3x" aria-hidden="true" data-toggle="tooltip"
                        title="Homme"></i></label>
                    <label class="btn btn-secondary waves-attach"><input type="radio" name="sexe" value="Femme"
                        id="sexef"><i class="fa fa-female fa-3x" aria-hidden="true" data-toggle="tooltip"
                        title="Femme"></i></label>
                  </div>
                </div>
              </div>

              <div class="row form-group d-flex align-items-center">
                <div class="col-lg-2">
                  <label class="">Âge :</label><!-- Age -->
                </div>
                <div class="col-lg-10">
                  <div class="input-group">
                    <input type="number" min="10" max="100" step="1" name="age" id="age" class="form-control" required>
                    <span class="input-group-addon">ans</span>
                  </div>
                </div>
              </div>

              <div class="row form-group" id="age_plus75" style="display:none">
                <div class="col-lg-2">
                  <label class="">État de santé&nbsp;:</label>
                </div>
                <div class="col-lg-10">
                  <div class="btn-group btn-group-toggle" data-toggle="buttons" id="geriatrie">
                    <label class="btn btn-secondary"><input type="radio" name="age_plus75" value="vigoureux"><span
                        data-toggle="tooltip"
                        title="En bon état de santé, indépendant et bien intégré socialement,<br>autonome d’un point de vue décisionnel et fonctionnel,<br>assimilable aux adultes plus jeunes">Vigoureux</span></label>
                    <label class="btn btn-secondary"><input type="radio" name="age_plus75" value="fragile"><span
                        data-toggle="tooltip"
                        title="État de santé intermédiaire et à risque<br> de basculer dans la catégorie des malades.<br>Elles sont décrites comme une population vulnérable,<br>avec des limitations fonctionnelles motrices et<br>cognitives et une baisse des capacités d’adaptation">Fragile</span></label>
                    <label class="btn btn-secondary"><input type="radio" name="age_plus75" value="dependant"><span
                        data-toggle="tooltip"
                        title="Dépendantes, en mauvais état de santé<br>en raison d’une polypathologie chronique évoluée génératrice<br>de handicaps et d’un isolement social">Malade</span></label>
                  </div>
                </div>
              </div>

              <div class="row form-group mt-4" id="div_reprise_effort" style="display:none">
                <!-- remise effort -->
                <div class="col offset-lg-2">
                  <div class="custom-control custom-checkbox" data-toggle="tooltip"
                    title="Personne sédentaire reprenant une vie dynamique">
                    <input name="reprise_effort" id="reprise_effort" class="custom-control-input" tabindex="1"
                      type="checkbox">
                    <label class="custom-control-label" for="reprise_effort">Remise à l'effort</label>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="card card-body mt-2 mb-4" id="partie2" style="display:none">
            <div class="row form-group">
              <!-- Ancienneté -->
              <div class="col-12">
                <p class="lead font-weight-normal">2<span class="text-muted">/5</span> ) Ancienneté du diabète</p>
              </div>
              <div class="col offset-lg-2">
                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                  <label class="btn btn-secondary"><input type="radio" name="anciennete" value="10" id="moins10"
                      required>&lt; 10 ans</label>
                  <label class="btn btn-secondary"><input type="radio" name="anciennete" value="15" id="medium1015">10 à
                    15 ans</label>
                  <label class="btn btn-secondary"><input type="radio" name="anciennete" value="20" id="medium1520">15 à
                    20 ans</label>
                  <label class="btn btn-secondary"><input type="radio" name="anciennete" value="21" id="plus20">&gt; 20
                    ans</label>
                </div>
              </div>
            </div>

            <div id="partie3" style="display:none">
              <div class="row form-group mt-4">
                <div class="col-12">
                  <p class="lead font-weight-normal">3<span class="text-muted">/5</span> ) Comorbidités</p>
                </div>
                <div class="col-lg-10 offset-lg-2" id="complicationscv">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="preventionSecondaire" id="preventionSecondaire"
                      class="custom-control-input">
                    <label class="custom-control-label" for="preventionSecondaire"><span data-toggle="tooltip"
                        data-placement="top"
                        title="Antécédents :<br>- d'infarctus du myocarde (syndrome coronarien aigu)<br>- ou d'AVC">Prévention
                        secondaire</span></label>
                  </div>
                  <div id="div_preventionSecondaire" class="ml-lg-4" style="display:none">
                    <div class="custom-control custom-checkbox mt-2">
                      <input type="checkbox" name="IDM" value="8" id="IDM" class="custom-control-input">
                      <label class="custom-control-label" for="IDM"><span data-toggle="tooltip"
                          title="Infarctus du myocarde AVEC insuffisance cardiaque<br>OU atteinte du tronc commun<br>OU tritronculaire OU IVA proximale">Cardiopathie
                          ischémique</span></label>
                    </div>
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" name="AVCrecent" value="8" id="AVCrecent" class="custom-control-input">
                      <label class="custom-control-label" for="AVCrecent"><span data-toggle="tooltip"
                          title="Accident vasculaire cérébral<br>datant de moins de 6 mois">AVC récent</span></label>
                    </div>
                  </div>
                  <div class="custom-control custom-checkbox mt-2">
                    <input type="checkbox" name="AOMI" value="7" id="AOMI" class="custom-control-input">
                    <label class="custom-control-label" for="AOMI"><span data-toggle="tooltip"
                        title="AOMI">Artériopathie oblitérante<br>des membres inférieurs</span></label>
                  </div>

                  <div class="ml-lg-4" id="div_AOMISymptomatique" style="display:none">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" name="AOMISymptomatique" value="8" id="AOMISymptomatique"
                        class="custom-control-input">
                      <label class="custom-control-label" for="AOMISymptomatique"><span data-toggle="tooltip"
                          title="AOMI symptomatique<br>OU atteinte &ge; 2 territoires artériels symptomatiques">Artérite
                          symptomatique</span></label>
                    </div>
                  </div>

                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="retinopathie" value="retinopathie" id="retinopathie"
                      class="custom-control-input">
                    <label class="custom-control-label" for="retinopathie"><span data-toggle="tooltip"
                        title="Lésions de rétinopathie diabétique documentées">Rétinopathie</span></label>
                  </div>

                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="neuropathie" value="neuropathie" id="neuropathie"
                      class="custom-control-input">
                    <label class="custom-control-label" for="neuropathie"><span data-toggle="tooltip"
                        title="Lésions de neuropathie :<br>hypoesthésie, maux perforants, gastroparésie">Neuropathie</span></label>
                  </div>

                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="microalbuminurie" value="microalbuminurie" id="microalbuminurie"
                      class="custom-control-input">
                    <label class="custom-control-label" for="microalbuminurie"><span data-toggle="tooltip"
                        title="Microalbuminurie pathologique<br>observée de façon chronique sur échantillon urinaire<br>(comprise entre 30 et 300 mg/24h">Microalbuminurie</span></label>
                  </div>

                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="ircmoderee" value="7" id="ircmoderee" class="custom-control-input">
                    <label class="custom-control-label" for="ircmoderee" id="labelircmoderee"><span
                        data-toggle="tooltip"
                        title="Insuffisance rénale chronique modérée<br>avec DFG (CKD-EPI) de<br>30 à 59 mL/min/1,73m²">IRC
                        modérée</span></label>
                  </div>

                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="ircsevere" value="8" id="ircsevere" class="custom-control-input">
                    <label class="custom-control-label" for="ircsevere" id="labelircsevere"><span data-toggle="tooltip"
                        title="Insuffisance rénale chronique sévère<br>avec DFG (CKD-EPI) < 30 mL/min/1,73m²">IRC sévère
                        ou terminale</span></label>
                  </div>
                </div>
              </div>
              <div class="row form-group">
                <div class="col-12">
                  <p class="lead font-weight-normal">4<span class="text-muted">/5</span> ) Traitement du diabète</p>
                </div>
                <div class="col-lg-10 offset-lg-2">
                  <div class="btn-group btn-group-toggle" data-toggle="buttons">
                    <label class="btn btn-secondary waves-attach" data-toggle="tooltip"
                      title="Diabète à l'objectif sans aucun traitement"><input type="radio" name="traitement"
                        value="regime" required><i class="fa fa-plus-square fa-3x"></i><br><br>Régime seul</label>
                    <label class="btn btn-secondary waves-attach" data-toggle="tooltip"
                      title="Anti-diabétiques oraux<br>ou injectables hors insuline"><input type="radio"
                        name="traitement" value="ado" id="ado"><i
                        class="fa fa-plus-square fa-3x"></i><br><br>ADO</label>
                    <label class="btn btn-secondary waves-attach" data-toggle="tooltip"
                      title="Traitement par insuline<br>(lente ou rapide)"><input type="radio" name="traitement"
                        value="insuline" id="insuline"><i class="fa fa-eyedropper fa-3x"></i><br><br>Insuline</label>
                  </div>
                </div>
              </div>
            </div>

            <div class="row form-group" id="partie4" style="display:none">
              <div class="col-12">
                <p class="lead font-weight-normal">5<span class="text-muted">/5</span> ) Équilibre du diabète</p>
              </div>
              <div class="col-lg-10 offset-lg-2">
                <div class="custom-control custom-radio">
                  <input type="radio" name="equilibre" value="objectif" id="objectif" class="custom-control-input">
                  <label class="custom-control-label" for="objectif">Toujours à l'objectif</label>
                </div>
                <div class="custom-control custom-radio">
                  <input type="radio" name="equilibre" value="desequilibre" id="desequilibre"
                    class="custom-control-input">
                  <label class="custom-control-label" for="desequilibre">Déséquilibre ou modification de
                    traitement</label>
                </div>
              </div>
            </div>

            <div class="row form-group my-lg-3 my-xl-5" id="partie5" style="display:none">
              <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary btn-lg btn-rounded hoverable waves-attach waves-light"
                  id="envoyer"><i class="fa fa-cog fa-lg mr-2" aria-hidden="true"></i>Voir le plan de soins</button>
              </div>
            </div>
          </div>
        </form>
      </div>
      <!--col-->

    </div>
    <!--row-->

  </section><!-- container-->
</article>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-touchspin@4.2.5/dist/jquery.bootstrap-touchspin.min.js"></script>


<script>
$(function() {
  //SAFARI bug popover focus
  /*var isSafari = navigator.userAgent.indexOf("Safari") > -1;
    if (isSafari){
		$('.btn-link').attr('data-trigger','click');
	}*/

  //partie1
  //HTA
  $('#HTA').on('click change', function() {
    if (this.checked) {
      $('#div_HTA').slideDown("slow");
    } else {
      $('#div_HTA').slideUp("slow");
      $('#pressionArterielle').val("120");
    }
  });

  //> 75 ans et activité physique
  $('input[name="age_plus75"]').on('keyup change', function() {
    if ($(this).val() == 'vigoureux') {
      $('#div_reprise_effort').slideDown("slow");
    } else {
      $('#div_reprise_effort').slideUp("slow");
      $('#reprise_effort').attr('checked', false);
    }
  });

  $("input[name='sexe']").add("input[name='age']").on('keyup change click', function() {

    if ($("input[name='sexe']").val().length > 0 && $("input[name='age']").val() >= 75) {
      $('#age_plus75').slideDown("slow");

    } else if ($("input[name='sexe']").val().length > 0 && $("input[name='age']").val() >= 45 && $(
        "input[name='age']").val() < 75) {
      $('#age_plus75').slideUp("slow");
      $('#div_reprise_effort').slideDown("slow");
      $('#partie2').slideDown("slow");

    } else if ($("input[name='sexe']").val().length > 0 && $("input[name='age']").val() >= 10 && $(
        "input[name='age']").val() < 45) {
      $('#div_reprise_effort').slideUp("slow");
      $('#reprise_effort').attr('checked', false);
      $('#partie2').slideDown("slow");

    } else {
      $('#reprise_effort').attr('checked', false);
      $('#partie2').add('#age_plus75').add('#div_reprise_effort').add('#partie3').slideUp("slow");
    }
  });

  $("input[name='age_plus75']").on('change', function() {
    if ($("input[name='age_plus75']").val().length > 0) {
      $('#partie2').slideDown("slow");
    }
  });


  //partie2
  $("input[name='anciennete']").on('keyup change', function() {
    if ($("input[name='anciennete']").val().length > 0) {
      $('#partie3').slideDown("slow");
    } else {
      $('#partie3').slideUp("slow");
    }
  });


  $('#AOMI').on('click', function() {
    if (this.checked) {
      $('#div_AOMISymptomatique').slideDown("slow");
    } else {
      $('#div_AOMISymptomatique').slideUp("slow");
      $('#AOMISymptomatique').attr('checked', false);
    }
  });

  $('#preventionSecondaire').on('click', function() {
    if (this.checked) {
      $('#div_preventionSecondaire').slideDown("slow");
    } else {
      $('#div_preventionSecondaire').slideUp("slow");
      $('#IDM').add('#AVCrecent').attr('checked', false);
    }
  });

  // IRC en mode radio
  $('#ircmoderee').on('click', function() {
    if ($('#ircsevere').is(':checked')) {
      $('#labelircsevere').trigger('click');
    }
  });
  $('#ircsevere').on('click', function() {
    if ($('#ircmoderee').is(':checked')) {
      $('#labelircmoderee').trigger('click');
    }
  });

  //partie3
  $("input[name='traitement']").on('keyup change', function() {
    if ($("input[name='traitement']").val().length > 0) {
      $('#partie4').slideDown("slow");
    } else {
      $('#partie4').slideUp("slow");
    }
  });

  //partie4
  $("input[name='equilibre']").on('keyup change', function() {
    if ($("input[name='equilibre']").val().length > 0) {
      $('#partie5').slideDown("slow");
    } else {
      $('#partie5').slideUp("slow");
    }
  });
});

$("[name='pressionArterielle']").TouchSpin({
  min: 120,
  max: 200,
  step: 10,
  postfix: 'mmHg',
  buttondown_class: 'btn btn-link',
  buttonup_class: 'btn btn-link'
});

$("[name='cholesterolTotal']").TouchSpin({
  min: 0,
  step: 1,
  postfix: 'mmol/L',
  buttondown_class: 'btn btn-link',
  buttonup_class: 'btn btn-link'
});

$("[name='cholesterolTotal']").TouchSpin().on('change', function() {
  cholesterolTotalEnG = Math.round($("[name='cholesterolTotal']").val() / 2.59 * 10) / 10;
  $('#conversionCholesterol').text(cholesterolTotalEnG);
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
      "@type": "WebSite",
      "@id": "https://www.diabeclic.com#outils",
      "name": "Les outils du diabète",
      "image": "https://www.diabeclic.com/img/android-chrome-512x512.png"
    }
  }, {
    "@type": "ListItem",
    "position": 2,
    "item": {
      "@type": "WebPage",
      "@id": "https://www.diabeclic.com/suivi-du-diabete",
      "name": "Calculer un plan de soins personnalisé pour le patient diabétique"
    }
  }]
}
</script>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>