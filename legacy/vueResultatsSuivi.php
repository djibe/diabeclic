<!---
// peser intro apres 80 ans
//HDL > 0.4 ???
//microalbu+
//dépression
PERMIS DE CONDUIRE
-->
<?php require 'controleurSuivi.php';
 ?>

<!-- PROFIL CV -->
<div class="col-lg-6 d-flex">
  <div class="card bg-primary text-white fadeIn">
    <h3 class="card-header card-title">Profil cardio-vasculaire</h3>
    <div class="card-body">
      <?php
		echo '<div class="d-flex flex-wrap p-2">
			<div class="d-flex flex-column align-items-center px-3">
				<small class="text-white-50">SEXE</small>
				<span class="h5 font-weight-bold">'.$_POST['sexe'].'</span>
			</div>
			<div class="d-flex flex-column align-items-center border-left px-3">
				<small class="text-white-50">AGE</small>
				<span class="h5 font-weight-bold">'.$_POST['age'].'</span>
			</div>
			<div class="d-flex flex-column align-items-center border-left px-3">
				<small class="text-white-50">TRAITEMENT</small>
				<span class="h5 font-weight-bold text-capitalize">'.$_POST['traitement'].'</span>
			</div>
			<div class="d-flex flex-column align-items-center border-left px-3">
				<small class="text-white-50">FRCV</small>
				<span class="h5 text-capitalize">'.$frcv.'</span>
			</div>
			<div class="d-flex flex-column align-items-center border-left px-3">
				<span class="typography-overline text-white-50">TABAGISME</span>
				<span class="h5 font-weight-bold text-capitalize">'.textIsSmoker().'</span>
			</div>
			<div class="d-flex flex-column align-items-center border-left px-3">
				<span class="typography-overline text-white-50">DIABETE</span>
				<span class="h5 font-weight-bold text-capitalize">'.textIsDiabetic().'</span>
			</div>
		</div>
		</div>';
		echo '<ul class="list-group list-group-flush pb-3">';
		if (isset($risqueISH)){
			echo '
				<li class="list-group-item bg-primary text-white d-flex justify-content-between"><span><strong>Risque cardiovasculaire OMS/SIH</strong><br>
			'.$risqueISH.'.</span>
			<a tabindex="0" class="btn btn-icon popover-suivi" title="Score WHO/ISH"
			data-content="Prédit à 10 ans le risque de survenue d\'<strong>infarctus du myocarde</strong> ou d\'<strong>AVC</strong> (fatal ou non) au cours de la prévention primaire. Calcul pour personne vivant en France, au Benelux ou en Suisse.<br>Le risque peut être sous-estimé en cas de : traitement antihypertenseur, limite supérieure de catégorie, obésité, sédentarité, hérédité, TG > 1,8g/L, etc...<br>
			<hr><strong>Source</strong><br><ul><li><a href=\'//ish-world.com/downloads/activities/colour_charts_24_Aug_07.pdf\' target=\'_blank\' rel=\'nofollow\'>WHO/ISH. 2007. Risk prediction charts</a></li>
			<li><a href=\'//ish-world.com/downloads/activities/PocketGL_French.pdf\' target=\'_blank\' rel=\'nofollow\'>OMS. 2007. Prévention des maladies cardiovasculaires. Guide de poche pour l\'évaluation et la prise en charge du risque cardiovasculaire</a></li></ul>"
			><i class="material-icons">info</i></a></li>';
		};

		echo '
			<li class="list-group-item bg-primary text-white d-flex justify-content-between"><span class="font-weight-bold">'.$risqueCV.'.</span>
			<a tabindex="0" class="btn btn-icon popover-suivi" title="Risque SCORE" data-content="'.$risqueCVExplication.'
			<hr><strong>Source</strong><br><a href='.$esc_dyslipidemies2019_url.' target=\'_blank\' rel=\'nofollow\'>'.$esc_dyslipidemies2019.'</a>"
			><i class="material-icons">info</i></a></li></ul>';
		?>
    </div>
  </div>

  <!-- Objectifs majeurs, ordre suit https://www.escardio.org/static_file/Escardio/Guidelines/Publications/_Summary%20card/Summary_CVD_Prevention-2016_Final%20for%20Web.pdf -->
  <div class="col-lg-6 d-flex">
    <div class="card fadeIn flex-fill">
      <div class="card-header">
        <h3 class="card-title">Objectifs majeurs</h3>
      </div>
      <ul class="list-group list-group-flush py-3">
        <?php
			echo arretTabac();
			
			echo regimeMediterraneen();
			
			echo activitePhysique(); // todo pop gen
			
			echo pertePoids();
			
			echo traitementHTA();
			
			echo objectifLDL();
			
			echo objectifHBA1C();
			?>
      </ul>
    </div>
  </div>

  <!-- CONTROLS -->
  <div class="col-12 d-flex justify-content-center pt-4 pb-1">
    <button type="button" class="btn btn-primary btn-lg mr-2" data-toggle="collapse"
      data-target="#div-prevention-detailed" aria-expanded="false" aria-controls="div-prevention-detailed">
      <i class="material-icons btn-icon-prepend mr-2" aria-hidden="true">assessment</i>Vue détaillée
    </button>
    <div class="d-none d-md-block d-print-none">
      <button type="submit" onclick="javascript:window.print()" class="btn btn-outline-primary btn-lg">
        <i class="material-icons btn-icon-prepend mr-2" aria-hidden="true">print</i>Imprimer
      </button>
    </div>
  </div>

  <div class="collapse show" id="div-prevention-detailed">
    <div class="container-fluid">
      <div class="row">
        <!-- PPS OK -->
        <?php
if ( isDiabetic() ){
echo '<div class="col-lg-6 d-flex">
    <div class="card fadeIn flex-fill">
        <!--<div class="form-header mx-4 bg-primary z-2">
			<h3 class="mb-0">Plan de soin personnalisé</h3>
		</div>-->
		<h3 class="card-header card-title text-primary">Plan de Soin Personnalisé</h3>
			<ul class="list-group list-group-flush py-3">';
				// Déclarer ALD diabète
				echo declarerALDdiabete();
				
				// Déclarer ALD AOMI
				echo declarerALDAOMI();

				// Objectifs HbA1C
				echo objectifHBA1C();
				
				// Suivi diabétologue
				echo suiviDiabetologique();
				
				// Suivi cardiologue
				echo suiviCardiologique();
				
				// Suivi néphrologique
				echo suiviNephrologique();
				
				// Cohorte
				echo cohorteCompare();
	echo '</ul>
	</div>
</div>';
}?>

        <!-- MESURES HYGIENO-DIETETIQUES OK -->
        <div class="col-lg-6 d-flex">
          <div class="card wow fadeIn flex-fill">
            <!--<div class="form-header mx-4 bg-primary z-2">-->
            <h3 class="card-header card-title text-primary">Mesures Hygiéno-Diététiques</h3>
            <ul class="list-group list-group-flush py-3">
              <?php
				// Tabac
				echo arretTabac();

				// Hypertension artérielle
				echo traitementHTA();
				echo traitementHTAGeriatrie();
				
				// Dépistage diabète todo
				//echo depistageDiabete();

				// Traitement IEC
				echo traitementIEC();
	
				// Apports sodés
				echo apportsSodes();
				
				// Apports protéiques
				echo apportsProteiques();
				
				// Perte de poids
				echo pertePoids();
					
				// Activité physique
				echo activitePhysique();
				
				// Alcool
				echo alcool();
				
				// Apnées du sommeil
				echo apneesSommeil();
				?>
            </ul>
          </div>
        </div>

        <!--SURVEILLANCE BIOLOGIQUE OK-->
        <div class="col-lg-6">
          <div class="card wow fadeIn">
            <h3 class="card-header card-title text-primary">Surveillance Biologique</h3>
            <ul class="list-group list-group-flush py-3">
              <?php
				//STATINES LDL, recos HAS dyslipidemie 2017
				echo objectifLDL();
				
				// Rythme de surveillance de l'HbA1C
				echo rythmeHBA1C();

				// Rythme créatininémie
				echo rythmeCreatininemie();
				
				// Rythme microalbuminurie
				echo surveillanceMicroalbuminurie();

				//Rythme ALAT
				echo surveillanceALAT();
			?>
            </ul>
          </div>
        </div>

        <!--SUIVI DES COMPLICATIONS OK-->
        <div class="col-lg-6">
          <div class="card wow fadeIn">
            <h3 class="card-header card-title text-primary">Suivi des complications</h3>
            <ul class="list-group list-group-flush py-3">
              <?php
				// Grossesse et diabète
				echo grossesseDiabetique();
				
				// Préservation capital veineux de l'IRC
				echo preservationCapitalVeineux();
				
				// Dépistage de la BPCO
				echo depistageBPCO();
				
				// Dépistage neuropathie et diabète
				echo depistageNeuropathieDiabetique();
				
				// Neuropathie diabétique
				echo neuropathieDiabetique();

				// ECG
				echo suiviECG();
				
				// IPS
				echo suiviIPS();
				
				// Aspirine
				echo suiviAspirine();

				// Épreuve d'effort
				echo suiviEpreuveEffort();

				// Dopplers
				echo suiviDopplers();

				// Anévrysme aorte abdominale AAA
				echo depistageAnevrysmeAorteAbdominale();

				// Échographie des artères rénales
				echo depistageStenoseArteresRenales();

				// Suivi diététicien
				echo suiviDieteticien();

				// Suivi ophtalmologue
				echo suiviOphtalmologique();

				// Suivi dentiste
				echo suiviOdontologique();

				// Dysfonction érectile
				echo depistageDysfonctionErectile();
				
				// Maladie coeliaque
				echo depistageMaladieCoeliaque();
			?>
            </ul>
          </div>
        </div>

        <!-- DIABETE: ADO OK -->
        <?php
	if ( adaptationADOetIRC() != false OR adaptationADOetAge() != false){
		echo '
		<div class="col-lg-6">
			<div class="card wow fadeIn">
				<h3 class="card-header card-title text-primary">Antidiabétiques oraux et IRC</h3>
					<ul class="list-group list-group-flush py-3">
						'. adaptationADOetIRC() .'
						'. adaptationADOetAge() .'
					</ul>
			</div>
		</div>';
	}
?>

        <!-- DIABETE: INSULINE OK-->
        <?php
	if( $_POST['diabete'] !== 'diabetenon' AND $_POST['traitement'] === 'insuline'){
		echo '
		<div class="col-lg-6">
			<div class="card wow fadeIn">
				<h3 class="card-header card-title text-primary">Insuline</h3>
					<ul class="list-group list-group-flush py-3">
						'. insulineLecteurContinu() .'
						'. insulineChangementLecteur() .'
						'. insulineChangementAutopiqueur() .'
						'. insulineTailleAiguilles() .'
						'. insulineQuestionnaireHypoglycemie() .'
						'. insulineCirconstancesHypoglycemie() .'
						'. insulineStrategiesHypoglycemie() .'
						'. insulineResucrageHypoglycemie() .'
					</ul>
			</div>
		</div>
	';	
}?>


        <!-- PATIENT GERIATRIQUE TODO -->
        <?php 
	/*MMSE
	if ($_POST['age'] >= 75){
		echo '
			<div class="col-lg-6">
				<div class="card wow fadeIn">
					<h3 class="card-header card-title mb-0 text-primary">Bilan Gériatrique</h3>
					<div class="card-body">
						<ul class="list-group list-group-flush">';
						if ($_POST['age'] >= 80){
							echo '<li>&#201;chelle MMSE annuelle</li>';
						}
						if ($_POST['age_plus75'] == 'fragile' OR $_POST['age_plus75'] == 'malade'){
							echo '<li>&#201;valuation gériatrique</li>';
						}
						echo'</ul>
					</div>
				</div>
			</div>';
	}*/
?>


        <!-- VACCINATIONS OK -->
        <div class="col-lg-6">
          <div class="card wow fadeIn">
            <h3 class="card-header card-title text-primary">Vaccinations</h3>
            <ul class="list-group list-group-flush py-3">
              <?php
				// Grippe
				echo vaccinationGrippe();
				// DTCP
				echo vaccinationDTCP();
				// Pneumocoque
				echo vaccinationPneumocoque();
				// HPV
				echo vaccinationHPV();
				// Zona
				echo vaccinationZona();
				// Hépatite B
				echo vaccinationHepatiteB();
				// Hépatite A
				echo vaccinationHepatiteA();
				// ROR
				echo vaccinationROR();
				// Varicelle
				echo vaccinationVaricelle();
			?>
            </ul>
          </div>
        </div>

        <!-- CANCERS -->
        <!--Diabète augmente risque pancréas, sein, côlon-->
        <div class="col-lg-6 d-flex">
          <div class="card wow fadeIn flex-fill">
            <h3 class="card-header card-title text-primary">Dépistage des Cancers</h3>
            <ul class="list-group list-group-flush py-3">
              <?php
				// Aucun dépistage de cancer
				echo aucunDepistageCancer();
				// Dépistage sein
				echo depistageCancerSein();
				// Dépistage CCR
				echo depistageCancerColorectal();
				// Dépistage col utérus
				echo depistageCancerColUterus();
				// Dépistage prostate
				echo depistageCancerProstate();
				// Dépistage peau
				echo depistageCancerPeau();
			?>
            </ul>
          </div>
        </div>

        <!-- AUTRES -->
        <div class="col-lg-6">
          <div class="card wow fadeIn">
            <h3 class="card-header card-title text-primary">Santé générale</h3>
            <ul class="list-group list-group-flush py-3">
              <?php
				// Dépistage Glaucome
				echo depistageGlaucome();
			
				// Dépistage Chlamydia
				echo depistageChlamydia();
			?>
            </ul>
          </div>
        </div>


        <!--ETP-->
        <?php
if ( $_POST['diabete'] != 'diabetenon' ){
	echo '<div class="col-lg-6 d-flex">
	<div class="card wow fadeIn flex-fill">
		<h3 class="card-header card-title text-primary">Éducation Thérapeutique</h3>
			<ul class="list-group list-group-flush py-3">';
			// diabete proposer suivi psychologique
			echo proposerSuiviPsychologiqueDiabete();
			// diabete proposer séances ETP
			echo proposerSéancesETPDiabete();
			// diabete proposer associations patients
			echo proposerAssociationPatientsDiabete();
	echo '		</ul>
	</div>
</div>';
}?>

        <!-- IMPRIMER -->
        <div class="d-none d-md-block col-md-12 d-print-none text-center">
          <button type="submit" onclick="javascript:window.print()" class="btn btn-primary btn-lg my-5">
            <i class="material-icons btn-icon-prepend mr-2" aria-hidden="true">print</i>Imprimer
          </button>
        </div>

      </div>
    </div>
  </div>

  <!--BIBLIOGRAPHIE-->
  <div class="col-lg-6 d-flex hidden-print">
    <div class="card fadeIn flex-fill">
      <h3 class=" card-header card-title border-0">Bibliographie</h3>
      <div class="card-body">
        <p>Quand aucune source n'est citée (pas de bouton <i class="material-icons text-black-secondary">info</i> ou
          aucune source mentionnée), les recommandations françaises, <a
            href="//www.has-sante.fr/portail/jcms/c_2012486/fr/actualisation-du-referentiel-de-pratiques-de-l-examen-periodique-de-sante-eps-prevention-et-depistage-du-diabete-de-type-2-et-des-maladies-liees-au-diabete"
            target="_blank" rel="nofollow noopener">HAS. Octobre 2014. Prévention et dépistage du diabète de type 2 et
            des
            maladies liées au diabète</a>, s'appliquent, confortées par des recommandations plus récentes.</p>
      </div>
    </div>
  </div>

  <!-- MISES A JOUR OK -->
  <div class="col-lg-6 d-flex hidden-print">
    <div class="card fadeIn flex-fill">
      <h3 class="card-header card-title">Mises à jour</h3>
      <div class="card-body">
        <ul class="list-unstyled py-3" style="max-height: 10rem;overflow-y: scroll">
          <li><time datetime="2020-04-12" class="d-block text-muted">12/04/2020</time>
            Carnet de santé vaccinal 2020.
          </li>
          <li><time datetime="2020-02-29" class="d-block text-muted">29/02/2020</time>
            Intégration des dernières recommandations vaccinales de la SFD.
          </li>
          <li><time datetime="2019-12-20" class="d-block text-muted">20/12/2019</time>
            Ajout vaccination papillomavirus des garçons.
          </li>
          <li><time datetime="2019-12-06" class="d-block text-muted">06/12/2019</time>
            MAJ objectifs LDL, aspirine, abréviation des bibliographies
          </li>
          <li><time datetime="2019-11-03" class="d-block text-muted">03/11/2019</time>
            MAJ des vaccins, simplification du code
          </li>
          <li>
            <time datetime="2019-10-21" class="d-block text-muted">21/10/2019</time>
            Mise à jour du calcul du risque cardiovasculaire (ESC 2019), capteur de glycémie en continu (DT1)
          </li>
          <li>
            <time datetime="2019-09-02" class="d-block text-muted">02/09/2019</time>
            Dépistage du cancer de la prostate (recommandations des urologues européens EAU), correction des liens
            cassés,
            amélioration de l'affichage
          </li>
          <li>
            <time datetime="2019-05-20" class="d-block text-muted">20/05/2019</time>
            Amélioration de l'impression<br>
            Ajout du dépistage de Chlamydia, mise à jour des statistiques des cancers, retrait de l'aspirine en
            prévention
            primaire (en attendant de relire les recommandations)
          </li>
          <li>
            <time datetime="2019-02-21" class="d-block text-muted">21/02/2019</time>
            Ajout du diabète de type 1 et du dépistage de la BPCO.
          </li>
          <li>
            <time datetime="2018-12-28" class="d-block text-muted">28/12/2018</time>
            Dernières recommandations de la dysfonction érectile et ajout des grades de la neuropathie diabétique.
          </li>
          <li>
            <time datetime="2018-12-07" class="d-block text-muted">07/12/2018</time>
            Toute l'interface du plan de soin a été retravaillée en profondeur. Actualisation de références
            bibliographiques et correction de bugs mineurs. Je vais pouvoir m'attaquer à l'interface de profilage du
            patient.
          </li>
          <li>
            <time datetime="2018-11-15" class="d-block text-muted">15/11/2018</time>
            1er jet de la nouvelle version de l'algorithme de suivi du diabète. Revisité en surface ET en profondeur.
            Paré
            pour l'avenir et accueillir le suivi de la personne non diabétique !
          </li>
          <li>
            <time datetime="2018-04-25" class="d-block text-muted">25/04/2018</time>
            Alignement sur le calendrier vaccinal 2018. Ajout du dépistage du cancer de la peau.
          </li>
          <li>
            <time datetime="2017-07-16" class="d-block text-muted">16/07/2017</time>
            Correction de 2 bugs dans le risque cardiovasculaire (IRC modérée et non tabagique) + développement de
            l'outil
            pour les non diabétiques
          </li>
          <li>
            <time class="d-block text-muted">27/06/2017</time>
            Améliorations de la lisibilité, ajout de "En savoir +", recos sur le rein diabétique SFD 2011, cohorte
            ComPaRe
          </li>
          <li>
            <time class="d-block text-muted">12/06/2017</time>
            Ajout des IEC pour la rétinopathie, cibles en apports sodés
          </li>
          <li>
            <time class="d-block text-muted">04/05/2017</time>
            Correction de bugs, intégration du cholestérol total, améliorations graphiques, recommandations vaccinales
            2017
          </li>
          <li>
            <time class="d-block text-muted">20/04/2017</time>
            Adaptation des recommandations des dyslipidémies selon l'HAS 2017
          </li>
          <li>
            <time class="d-block text-muted">15/04/2017</time>
            Intégration du calcul du risque cardio-vasculaire selon ISH/OMS (en prévention primaire)
          </li>
        </ul>
      </div>
    </div>
  </div>