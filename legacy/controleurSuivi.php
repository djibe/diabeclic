<?php $style=".card {margin-top: 1rem;}.btn-icon {box-shadow: none !important;}.btn-icon:hover,.btn-icon:focus, .btn-icon:active{background-color: transparent;background-image: none;}.popover-suivi:hover{color:inherit;}"?>
<?php
	// rendu de l'affichage
	function renderRecommandation($intitule, $title, $content){
		return '<li class="list-group-item d-flex align-items-center justify-content-between">
			<span>'. $intitule .'</span>
			<a tabindex="0" class="btn btn-icon popover-suivi" title="'. $title .'" data-content="'. $content .'"><span class="material-icons">info</span></a>
		</li>';
	}
	
	function renderLinkExternal($url, $name, $source=true){
		if ($source === false){
			//lien n'est pas biblio
			return "<a href=".$url." target='_blank' rel='nofollow noopener'>". $name ."</a>";
		}else{
			return "<a href=".$url." target='_blank' rel='nofollow noopener'><small>". $name ."</small></a>";
		}
	}
	
	function renderLinkInternal($url, $name){
		return "<a href=".$url." target='_blank'>". $name ."</a>";
	}

	// BIBLIOGRAPHIE
	// ANSM
	$ansm_metformine = "ANSM. Metformine et risque d’acidose lactique en cas d’insuffisance rénale - Point d'Information. 29 Janvier 2018";
	$ansm_metformine_url = '//ansm.sante.fr/S-informer/Points-d-information-Points-d-information/Metformine-et-risque-d-acidose-lactique-en-cas-d-insuffisance-renale-Point-d-Information';
	
	// HAS
	$has_rcv = "HAS. Février 2017. Fiche mémo - Évaluation du risque cardio-vasculaire";
	$has_rcv_url = 'https://www.portailvasculaire.fr/sites/default/files/docs/2017_has_risque_cardiovasculaire_fiche_memo.pdf';
	$has_mrc = "HAS. Février 2012. Maladie rénale chronique de l'adulte";
	$has_mrc_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/2012-04/guide_parcours_de_soins_mrc_web.pdf';
	$has_LDL = "HAS. 2017. Fiche mémo. Principales dyslypidémies";
	$has_LDL_url = 'https://www.portailvasculaire.fr/sites/default/files/docs/2017_has_dyslipidemies_prise_en_charge_synthese_0.pdf';
	$has_DT1et2 = "HAS. mars 2014. Diabète  de type 1 et diabète de type 2";
	$has_DT1et2_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/lap_diab_actualis__3_juillet_07_2007_07_13__11_43_37_65.pdf';
	$has_AOMI = "Haute Autorité de Santé (HAS). Recommandations pour la pratique clinique : Prise en charge de l’artériopathie chronique oblitérante athéroscléreuse des membres inférieurs  (indications médicamenteuses, de revascularisation  et de rééducation) - Argumentaire. avr 2006.";
	$has_AOMI_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/AOMI_recos.pdf';
	$has_AOMI_actes = "HAS. Novembre 2016. Actes et prestations - Artériopathie oblitérante des membres inférieurs";
	$has_AOMI_actes_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/liste_actes_presta_aomi_ald3.pdf';
	$has_HTA = "HAS. Septembre 2016. Prise en charge de l'hypertension artérielle de l'adulte"; 
	$has_HTA_url = 'https://www.has-sante.fr/portail/jcms/c_2059286/fr/prise-en-charge-de-l-hypertension-arterielle-de-l-adulte';
	$has_antiplaquettaire = "ANSM/HAS. Juin 2012. Bon usage des agents antiplaquettaires";
	$has_antiplaquettaire_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/2012-07/12irp06_reco_agents_antiplaquettaires.pdf';
	$has_AAA = "HAS. Novembre 2012. Dépistage et prévention des AAA";
	$has_AAA_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/2013-02/aaa_fiche_med_vfinale.pdf';
	$has_DT2 = "HAS. Janvier 2013. Stratégie médicamenteuse du contrôle glycémique du diabète de type 2";
	$has_DT2_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/2013-02/10irp04_argu_diabete_type_2.pdf';
	$has_cancerSein = "HAS. Février 2015. Dépistage et Prévention du cancer du sein";
	$has_cancerSein_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/2015-04/refces_k_du_sein_vf.pdf';
	$has_cancerColorectal = "HAS. Juin 2013. Dépistage et prévention du cancer colorectal";
	$has_cancerColorectal_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/2013-08/referentieleps_format2clic_kc_colon-vfinale_2013-08-30_vf_mel_2013-08-30_12-18-6_653.pdf';
	$has_cancerColUterus = "HAS. Juin 2013. Dépistage et prévention du cancer du col de l'utérus";
	$has_cancerColUterus_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/2013-08/referentieleps_format2clic_kc_col_uterus_2013-30-08__vf_mel.pdf';
	$has_BPCO = "HAS. Juin 2014. Bronchopneumopathie chronique obstructive";
	$has_BPCO_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/2012-04/guide_parcours_de_soins_bpco_finale.pdf';
	$has_depistageChlamydia = "HAS. Septembre 2018. Réévaluation de la stratégie de dépistage des infections à Chlamydia trachomatis";
	$has_depistageChlamydia_url = 'https://www.has-sante.fr/portail/upload/docs/application/pdf/2018-10/recommandation_en_sante_publique__reevaluation_de_la_strategie_de_depistage_des_infection_a_chlamydia_trachomatis_vf.pdf';
	
	// SFD
	$sfd_vaccin = "Sultan A et al. Référentiel de la Société francophone du diabète (SFD) : vaccination chez la personne diabétique. Médecine des Maladies Métaboliques. 1 févr 2020;14(1):46-57.";
	$sfd_vaccin_url = 'http://www.sciencedirect.com/science/article/pii/S1957255720000322';
	$sfd_objectifs_glycemiques = "SFD. Prise de position de la SFD sur la prise en charge médicamenteuse de l’hyperglycémie du patient diabétique de type 2. Octobre 2017.";
	$sfd_objectifs_glycemiques_url = 'https://www.sfdiabete.org/sites/www.sfdiabete.org/files/files/ressources/prise_de_position_sfd_diabete_type_2.pdf';
	$sfd_objectifs_glycemiques2019 = "SFD. Prise de position de la SFD sur la prise en charge médicamenteuse de l’hyperglycémie du patient diabétique de type 2 - 2019. Décembre 2019.";
	$sfd_objectifs_glycemiques2019_url = 'https://www.sfdiabete.org/sites/www.sfdiabete.org/files/files/ressources/mmm_2019_ndeg8_prise_de_position_sfd_dt2_tt_v_finale.pdf';
	$sfd_retinopathie = "Massin P et al. Référentiel pour le dépistage et la surveillance des complications oculaires du patient diabétique. Validé par la Société Francophone du Diabète (SFD) et par la Société Française d’Ophtalmologie (SFO). Médecine Mal Métaboliques. Décembre 2016;10(8):774-84.";
	$sfd_retinopathie_url = 'https://www.sfdiabete.org/sites/www.sfdiabete.org/files/files/ressources/referentiel_complications_oculaires_sfd_sfo_mmm.pdf';
	$sfd_mrc = "Bonnet F et al. Expert consensus on management of diabetic patients with impairment of renal function. Diabetes Metab 2011(Suppl 2);37:S1-S25. doi: 10.1016/S1262-3636(11)70961-2";
	$sfd_mrc_url = 'https://www.sfdiabete.org/sites/www.sfdiabete.org/files/files/ressources/dm_2011_ref_rein_dt2.pdf';
	$sfd_SAOS = "Borel et al. Prise en charge du syndrome d’apnées obstructives du sommeil chez la personne vivant avec un diabète: contexte, dépistage, indications et modalités de traitement. Position de la Société Francophone du Diabète (SFD), de la Société Française de Recherche et Médecine du Sommeil (SFRMS) et de la Société de Pneumologie de Langue Française (SPLF). Médecine des Maladies Métaboliques. 1 sept 2018;12:S1-21.";
	$sfd_SAOS_url = 'https://www.sfdiabete.org/sites/www.sfdiabete.org/files/files/ressources/position_sfd_splf_sfrms_saos_et_diab_mmm_2018.pdf';
	
	// IDF
	$idf_dt2_primary = "IDF. 2017. IDF Clinical Practise Recommandations for managing Type 2 Diabetes in Primary Care";
	$idf_dt2_primary_url = 'https://www.idf.org/our-activities/care-prevention/type-2-diabetes.html';
	$idf_dt2_apnoea = "IDF 2008. Sleep apnoea and type 2 diabetes";
	$idf_dt2_apnoea_url = 'https://www.idf.org/component/attachments/attachments.html?id=707&task=download';
	$idf_oral_health = "IDF. Oral health for people with diabetes. 2009.";
	$idf_oral_health_url = 'https://www.idf.org/component/attachments/attachments.html?id=729&task=download';
	
	// Ministère santé
	$ministereSante_vaccination = "Ministère de la Santé. Mars 2020. Calendrier des vaccinations et recommandations vaccinales 2020";
	$ministereSante_vaccination_url	= 'https://solidarites-sante.gouv.fr/IMG/pdf/calendrier_vaccinal_29juin20.pdf';
	$ministereSante_PNNS = "Ministère du Travail, de l’Emploi et de la Santé. Programme national nutrition santé 2011-2015. juillet 2011.";
	$ministereSante_PNNS_url = 'https://solidarites-sante.gouv.fr/IMG/pdf/PNNS_2011-2015.pdf';
	
	// ESC - Société Européenne de Cardiologie
	$esc_prevention2016 = 'Piepoli MF et al. 2016 European Guidelines on cardiovascular disease prevention in clinical practice. The Sixth Joint Task Force of the European Society of Cardiology and Other Societies on Cardiovascular Disease Prevention in Clinical Practice. Eur Heart J. 1 août 2016;37(29):2315-81.';
	$esc_prevention2016_url = "https://academic.oup.com/eurheartj/article/37/29/2315/1748952";	
	$esc_diabetes2019 = "Cosentino F et al. 2019 ESC Guidelines on diabetes, pre-diabetes, and cardiovascular diseases developed in collaboration with the EASDThe Task Force for diabetes, pre-diabetes, and cardiovascular diseases of the European Society of Cardiology (ESC) and the European Association for the Study of Diabetes (EASD). Eur Heart J.";
	$esc_diabetes2019_url = 'https://academic.oup.com/eurheartj/advance-article/doi/10.1093/eurheartj/ehz486/5556890';
	$esc_dyslipidemies2019 = "Mach F et al. 2019 ESC/EAS Guidelines for the management of dyslipidaemias: lipid modification to reduce cardiovascular risk. The Task Force for the management of dyslipidaemias of the European Society of Cardiology (ESC) and European Atherosclerosis Society (EAS). Eur Heart J.";
	$esc_dyslipidemies2019_url = 'https://academic.oup.com/eurheartj/advance-article/doi/10.1093/eurheartj/ehz455/5556353';
	
	
	// Société française de cardiologie
	$sfc_epreuveEffort = "Puel J et al. Identification of myocardial ischemia in the diabetic patient Joint ALFEDIAM and SFC recommendations. Diabetes Metab. avr 2004;30(2, Part 3):3S3-3S18.";
	$sfc_epreuveEffort_url = 'https://www.sfcardio.fr/sites/default/files/pdf/RECOM-puel.pdf';
	$sfc_epreuveEffort_2018 = "Marcadet D-M et al. French Society of Cardiology guidelines on exercise tests (part 1 & 2): Indications for exercise tests in cardiac diseases. Archives of Cardiovascular Diseases. 1 janv 2019;112(1):56-66. (VF)";
	$sfc_epreuveEffort_2018_url = 'https://www.sfcardio.fr/sites/default/files/Groupes/GERS/RECOMMANDATIONS/2018-08-13_recommandations-sfc-2018-epreuves-effort.pdf';
	
	// Agence européenne du médicament
	$emea_metformine ="EMEA. Metformine Article-31 referral - Changes to product information. 14 October 2016";
	$emea_metformine_url = 'https://www.ema.europa.eu/documents/referral/metformin-article-31-referral-changes-product-information_en.pdf';
	
	// Autres
	$dysfonction_erectile = "Gérard R. et al. 2014. L'amélioration du soutien et de l'information est nécessaire pour les personnes atteintes d'un diabète de type 2 non-insulino-traitées : données françaises de la seconde étude internationale Diabetes Attitudes Wishes and Needs (DAWN2)";
	$dysfonction_erectile_url = 'https://www.sciencedirect.com/science/article/pii/S126236361472350X?via%3Dihub';
	$url_none = '#';
	$fitter = "Anders H. Frid & al. Sept 2016. New Insulin Delivery Recommandations (FITTER)";
	$fitter_url = 'https://www.mayoclinicproceedings.org/article/S0025-6196(16)30321-4/abstract';
	$diabetesCare_hypo = "Seaquist ER et al. Hypoglycemia and Diabetes: A Report of a Workgroup of the American Diabetes Association and The Endocrine Society. Diabetes Care. 15 avr 2013;DC_122480.";
	$diabetesCare_hypo_url = 'https://care.diabetesjournals.org/content/diacare/early/2013/04/12/dc12-2480.full.pdf';
	$incaMemoDepistageCancers = "InCa. Novembre 2018. Dépistage des cancers : recommandations et conduites à tenir";
	$incaMemoDepistageCancers_url = 'https://www.e-cancer.fr/content/download/250875/3470457/file/Depistage_des_cancers_recommandations_et_conduites_a_tenir_mel_20181114.pdf';
	$incaTestImmunologique = "InCa. Août 2015. Diaporama de formation sur le passage au test immunologique";
	$incaTestImmunologique_url = 'https://www.e-cancer.fr/ressources/diaporama_cancer_colorectal/?version=html';
	$colsonDysfonctionErectile = "M.H. Colson et al. La dysfonction érectile du diabétique. Sexologies Janvier 2018";
	$colsonDysfonctionErectile_url = 'https://linkinghub.elsevier.com/retrieve/pii/S1158136018300112'; //bugged ?
	$gold_BPCO = "GOLD. 2017. Global Strategy for the Diagnosis, Management and Prevention of COPD";
	$gold_BPCO_url = 'https://goldcopd.org/gold-2017-global-strategy-diagnosis-management-prevention-copd/';
	$ameli_glaucome = "Ameli.fr. Les symptômes et le diagnostic du glaucome. 22/11/2018";
	$ameli_glaucome_url = 'https://www.ameli.fr/hauts-de-seine/assure/sante/themes/glaucome/symptomes-diagnostic';
	$eau_prostate = "Gandaglia G et al. Structured Population-based Prostate-specific Antigen Screening for Prostate Cancer: The European Association of Urology Position in 2019. Eur Urol. août 2019;76(2):142-50.";
	$eau_prostate_url = 'https://www.europeanurology.com/article/S0302-2838(19)30347-1/fulltext';
	$coeliaque_2019 = "Al-Toma A et al. European Society for the Study of Coeliac Disease (ESsCD) guideline for coeliac disease and other gluten-related disorders. United European Gastroenterology Journal. 1 juin 2019;7(5):583-613.";
	$coeliaque_2019_url = "https://doi.org/10.1177/2050640619844125";
	$ispad_coeliaque_2018 = "Mahmud FH et al. ISPAD Clinical Practice Consensus Guidelines 2018: Other complications and associated conditions in children and adolescents with type 1 diabetes. Pediatr Diabetes. oct 2018;19(Suppl 27):275-86.";
	$ispad_coeliaque_2018_url = "https://www.ncbi.nlm.nih.gov/pmc/articles/PMC6748835/";
	$hermida_2019 = 'Hermida RC et al. Bedtime hypertension treatment improves cardiovascular risk reduction: the Hygia Chronotherapy Trial. Eur Heart J';
	$hermida_2019_url = "https://academic.oup.com/eurheartj/advance-article/doi/10.1093/eurheartj/ehz754/5602478";
	
	// CV
	include 'controleurCV.inc.php';


	// TODO : gériatrie GDS, ADL, IADL
	
	
	/* PRIMORDIAUX */
	
	// Régime méditerranéen
	function regimeMediterraneen(){
		global $esc_prevention2016, $esc_prevention2016_url;
		$intitule = "<strong>Régime méditerranéen</strong>";
		$title = "Habitudes alimentaires";
		$content = "<p>Consignes bénéfiques pour toute la population :</p>
		<ol><li>Réduire les graisses saturées (viandes rouges, biscuits)
		<li>Privilégier les céréales complètes : riz ou blé complet, pâtes au blé complet
		<li>5 portions de fruits et légumes par jour (1 portion = 1 poignée)
		<li>2 portions de poisson par semaine
		</ol>
		<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($esc_prevention2016_url, $esc_prevention2016);
		return renderRecommandation($intitule, $title, $content);
	}
	
	

	/* PPS
	*
	*/
	
	// déclarer ALD diabète
	function declarerALDdiabete(){
		if ( isDiabetic() ){
			$intitule = "<span class='text-black-secondary'>Déclarer l'<strong>ALD n°8</strong> et délivrer le Guide Patient HAS Diabète</span>";
			$title = "Guide patient ALD 8 de la HAS";
			$content = "<p>Déclarer l'ALD permet de faire bénéficier le patient du remboursement à 100% et du programme ".renderLinkExternal("//www.ameli.fr/assure/sante/assurance-maladie/service-sophia-pour-accompagner-les-malades-chroniques", "SOPHIA", false)." de l'Assurance Maladie.</p>
			<p>Il est recommandé de remettre au patient le ".renderLinkExternal("//www.has-sante.fr/portail/upload/docs/application/pdf/bd-07-059-diabete_2_mars_08.pdf", "Guide ALD diabète", false)." qui contient les informations minimum sur la maladie (dernière version d'avril 2007).<br>
			L'ALD est accordée pour 5 ans, renouvelables.</p>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// déclarer ALD AOMI
	function declarerALDAOMI(){
		if (isset($_POST['AOMI'])){
			$intitule = "<span class='text-black-secondary'>Délivrer le guide patient HAS artérite</span>";
			$title = "Guide patient artérite de la HAS";
			$content = "<p>Déclarer l'ALD permet de faire bénéficier le patient du remboursement à 100%.</p>
			<p>Il est recommandé de remettre au patient le ".renderLinkExternal("//www.has-sante.fr/portail/upload/docs/application/pdf/2008-06/08-098_gp_maladie_corona_2008-06-16_14-30-47_587.pdf", "Guide patient artérite de la HAS", false)." qui contient les informations minimum sur la maladie (dernière version de novembre 2007).</p>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Objectif d'HbA1C : manque DT1
	// IDf 2017 : > 8% unacceptable ; general < 7% + ESC19
	// IDF 2017 : 7,5-8 si dément, IRC, 
	// IDF 2017 : atteindre la cible en 3-6 mois, éviter inertie : The patient should not remain longer than 3 to 6 months with an HbA1c above target before adding a second GLD.
	
	function objectifHBA1C(){
		if ( isDiabetic() ){
			global $sfd_retinopathie, $sfd_retinopathie_url, $idf_dt2_primary, $idf_dt2_primary_url, $esc_diabetes2019, $esc_diabetes2019_url;
			$title = "Objectif glycémique";
			
			if ($_POST['age'] >= 75){
				//Objectifs gériatriques	
				if (isset($_POST['age_plus75'])){
					if ($_POST['age_plus75'] === 'dependant'){
						$intitule = "<strong>HbA1C cible &le; 9 %</strong>";
						$content = "Ce que dit la HAS:<br>Pour les personnes âgées dites « malades », la priorité est d’éviter les complications aiguës dues au diabète (déshydratation, coma hyperosmolaire) et les hypoglycémies.<br>
								Des glycémies capillaires préprandiales comprises entre 1 et 2 g/L et/ou un taux d’HbA1c inférieur à 9% sont recommandés.";
					}else if($_POST['age_plus75'] === 'fragile'){
						$intitule = "<strong>HbA1C cible &le; 8 %</strong>";
						$content = "Les personnes âgées dites fragiles peuvent bénéficier d'un contrôle glycémique limité à 8%, l'espérance de vie conditionnant plus le pronostic ques les complications du diabète.<br>
								Ceci diminue les risques d'hypoglycémies et réduit les complications iatrogènes.";
					}else if($_POST['age_plus75'] === 'vigoureux'){
						$intitule = "<strong>HbA1C cible &le; 7 %</strong>";
						$content = "Les personnes âgées vigoureuses peuvent bénéficier comme la plupart des diabétiques d'un objectif personnalisé vers 7%.
								Ceci réduit le risque de survenue des complications de la maladie tout en limitant le risque d'hypoglycémies.";
					}
					return renderRecommandation($intitule, $title, $content);
				}
			}else{
				if (isset($_POST['AOMISymptomatique']) OR isset($_POST['ircsevere']) OR isset($_POST['AVCrecent'])){
					$intitule = "<strong>HbA1C cible &le; 8 %</strong>";
					$content = "Un contrôle glycémique moins strict est préférable durant les situations suivantes, du fait de leur gravité: artérite symptomatique, insuffisance rénale chronique sévère ou terminale, AVC récent.";
				}else if (isset($_POST['retinopathie']) OR isset($_POST['ircmoderee'])){
					$intitule = "<strong>HbA1C cible &le; 7 %</strong>";
					$content = "<p>En cas de rétinopathie diabétique ou d'insuffisance rénale chronique modérée (stade 3), un contrôle glycémique &le; 7% permet de ralentir l'évolution des complications.</p>
						<hr><strong>Autre source</strong><br>".renderLinkExternal($sfd_retinopathie_url, $sfd_retinopathie);
				}else if ($_POST['anciennete'] <= 15){
					$intitule = "<strong>HbA1C cible &le; 6,5 %</strong>";
					$content = "<p>Objectif de 7% en l'absence de comorbidités graves ou de complication cardiovasculaire évoluée.</p>
					<p><strong>Préférer 6,5% en cas d'espérance de vie &gt; 15 ans en l'absence de maladie cardiovasculaire évoluée</strong>.</p>";
				}else{
					$intitule = "<strong>HbA1C cible &le; 7 %</strong>";
					$content = "<p>Objectif de 7% en l'absence de comorbidités graves ou de complication cardiovasculaire évoluée.</p>
					<p><strong>Préférer 6,5% en cas d'espérance de vie &gt; 15 ans en l'absence de maladie cardiovasculaire évoluée</strong>.</p>
					<hr><p class='font-weight-bold'>Autres sources</p>
					<ul><li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."
					<li>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary)."
					</li>";
				}
				return renderRecommandation($intitule, $title, $content);
			}
		}
	}
	
	// Suivi par le diabétologue
	function suiviDiabetologique(){
		if ( isDiabetic() ){
			global $has_DT1et2, $has_DT1et2_url, $idf_dt2_primary, $idf_dt2_primary_url;
			$intitule = "Liste des indications au suivi spécialisé";
			$title = "Suivi du spécialiste";
			$content = "Indications au suivi par un diabétologue (liste non exhaustive) :
					<ul>
						<li><strong>Diabète avec complications micro et/ou macrovasculaires (rétinopathie, microalbuminurie, coronaropathie...)</strong>
						<li><strong>HbA1C &gt; 10&nbsp;%</strong> ou glycémie à jeun &gt;&nbsp;3&nbsp;g/L
						<li>Forme atypique de diabète <span class='text-muted'>(jeune, mince, échec rapide des ADO, signes d'autres pathologies Cushing, acromégalie, phéochromocytome)</span>
						<li>Objectif glycémique non connu ou non atteint
						<li>Projet de grossesse ou diabète gestationnel
						<li>Patient en surpoids ou obèse sans anomalies alimentaires repérées
						<li>Difficultés ou échec dans l'adaptation diététique à 6 ou 12 mois
						<li>Aide au suivi diététique en découverte de complication
						<li>Obésité morbide ou indication à une chirurgie bariatrique
						<li>Lorsque l'insuline est envisagée ou choix d'une insulinothérapie
						<li>Traitement par pompe à insuline ou autosurveillance par capteur en continu;
					</ul>
					<hr><strong>Autres sources</strong><br>
					<ul><li>".renderLinkExternal($has_DT1et2_url, $has_DT1et2)."
					<li>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Suivi par cardiologue
	//manque MCV, secondaire, etc...
	function suiviCardiologique(){
		if ( isDiabetic() ){
			$intitule = "Suivi annuel par un <strong>cardiologue</strong>";
			$title = "Suivi cardiologique";
			$content = "Les maladies cardiovasculaires sont la 1<sup>re</sup> cause de décès des personnes diabétiques. Elles sont 2 à 3 fois plus fréquentes que chez les non diabétiques. Le suivi par un cardiologue est donc rigoureux.";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Suivi néphrologique
	function suiviNephrologique(){
		global $has_mrc, $has_mrc_url, $sfd_mrc, $sfd_mrc_url, $idf_dt2_primary, $idf_dt2_primary_url;
		if (isset($_POST['ircsevere'])){
			$intitule = "Suivi par un <strong>néphrologue systématique</strong>";
			$title = "Co-suivi néphrologique";
			$content = "Le suivi rigoureux par un néphrologue est recommandé en cas d'insuffisance rénale sévère <span class='text-muted'>(stade 4)</span>, au moins 2 fois par an.<br>
			Avis du néphrologue en cas d'imagerie avec injection de produit de contraste.<br>
			<hr><p class='font-weight-bold'>Sources</p>
			<ul><li>". renderLinkExternal($has_mrc_url, $has_mrc) ."</li>
			<li>".renderLinkExternal($sfd_mrc_url, $sfd_mrc)."</li>
			<li>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary)."</li></ul>";
			return renderRecommandation($intitule, $title, $content);
		}elseif (isset($_POST['ircsevere'])){
			$intitule = "Suivi par un <strong>néphrologue</strong>";
			$title = "Co-suivi néphrologique";
			$content = "<p>Le suivi par un néphrologue est recommandé :
						<ul>
							<li>Au diagnostic de la MRC (clairance &lt; 60 mL/min/1,73m² ou microalbuminurie
							<li>Si hématurie
							<li>systématique dès que le DFG passe sous les <strong>45 mL/min/1,73m²</strong> (Stade 3B)
							<li>Dégradation rapide de la fonction rénale &gt; 10 mL/min/an
							<li>Protéinurie &gt; 300 mg/j
							<li>HTA persistante malgré traitement bien conduit
						</ul></p>
						<p>Le rythme de suivi en IRC modérée (stade 3) varie de 3 à 6 mois.</p>
						<hr><p class='font-weight-bold'>Sources</p>
						<ul><li>". renderLinkExternal($has_mrc_url, $has_mrc) ."</li>
						<li>".renderLinkExternal($sfd_mrc_url, $sfd_mrc)."</li>
						<li>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary)."</li></ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Cohorte COMPARE
	// manque HTA ou autre
	function cohorteCompare(){
		if ( isDiabetic() ){
			$intitule = "<span class='text-black-secondary'>Proposer de rejoindre la cohorte ComPaRe</span>";
			$title = "Étude ComPaRe";
			$content = "<p>Le projet de recherche clinique ComPaRe, soutenu par l'APHP, accueille tous les volontaires atteints de maladie chronique afin de faire progresser la recherche sur ces pathologies.</p>
				<hr>
				<p>Il s’agit par exemple des maladies chroniques suivantes :
				<ul><li>les maladies non-transmissibles comme le diabète, l'asthme, l'insuffisance rénale chronique, les maladies cardiovasculaires, certains cancers, la sclérose en plaques ou l'endométriose ...
				<li>les maladies transmissibles, comme l'infection par le VIH/Sida, l'hépatite C ...
				<li>les maladies rares ou orphelines, comme la mucoviscidose, la drépanocytose et les myopathies, la maladie de Verneuil ...
				<li>les maladies psychiques de longue durée comme la dépression, la schizophrénie ...</ul></p>
				<hr>
				".renderLinkExternal("//compare.aphp.fr", "Rejoindre la cohorte compare.aphp.fr", false)." et ".renderLinkExternal("//compare.aphp.fr/l-etude/liste-maladies.html", "Voir la liste des maladies explorées", false);
			return renderRecommandation($intitule, $title, $content);
		}
	}



	/* RHD
	*
	*/
	// Substitus nicotiniques A REVOIR
	function arretTabac(){
		if(isset($_POST['tabac'])){
			global $idf_dt2_primary, $idf_dt2_primary_url, $esc_diabetes2019, $esc_diabetes2019_url;
			$intitule = "<strong>Arrêt du tabac</strong>";
			$title = "Sevrage tabagique";
			$content = "
				<p>Le sevrage tabagique est primordial au cours du diabète ou en termes de santé publique (73.000 morts/an).</p>
				<p class='font-weight-bold'>Les substituts nicotiniques sont désormais remboursés comme tout médicament.</p>
				<p>Recommander un suivi par tabacologue, ".renderLinkExternal("//play.google.com/store/apps/details?id=fr.cnamts.tis", "l'appli Tabac-info-service", false)." ou par téléphone le <span class='text-primary'>3989</span>.</p>
				<hr><p class='font-weight-bold'>Autres sources</p>
				<ul><li>".renderLinkExternal("//www.ameli.fr/chirurgien-dentiste/actualites/remboursement-des-substituts-nicotiniques-plus-simple-plus-accessible-plus-pratique", "Ameli. Remboursement des substituts nicotiniques : plus simple, plus accessible, plus pratique. 29 juin 2018")."</li>
				<li>".renderLinkExternal("//www.tabac-info-service.fr", "Tabac-info-service")."
				<li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."
				<li>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Hypertension artérielle
	// todo automesure + manque non diabétique
	function traitementHTA(){
		global $sfd_retinopathie, $sfd_retinopathie_url, $sfd_mrc, $sfd_mrc_url, $has_mrc, $has_mrc_url, $esc_diabetes2019, $esc_diabetes2019_url, $hermida_2019, $hermida_2019_url;
		
		if ( isDiabetic() AND ($_POST['age']) < 65){
			$intitule = "<strong>Objectif tensionnel 130/80&nbsp;mmHg</strong><br>Surveillance par automesure tensionnelle trimestrielle";
			$title = "Diabète et hypertension";
			$content = "<p>En association de diabète et d'hypertension, on préfère maintenant un objectif tensionnel compris entre 120/70 (et pas en-dessous) et 130/80 mmHg (&lt;&nbsp;120/75 mmHg en automesure tensionnelle ???).<br>
			80% des diabétiques et 50% des non diabétiques ne sont pas à l'objectif tensionnel.</p>
			<hr>
			<p>NB. Le traitement antihypertenseur doit être pris le soir (Hygia Chronotherapy Trial)</p>
			<p>La réduction des apports en sel, l'activité physique et l'alimentation équilibrée font partie du traitement de l'HTA.</p>
			<p>L'automesure trimestrielle est systématique.</p>
			<hr><p class='font-weight-bold'>Sources</p><ul>
			<li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."
			<li>".renderLinkExternal($hermida_2019_url, $hermida_2019);
			return renderRecommandation($intitule, $title, $content);
		
		} else if ( isDiabetic() AND ($_POST['age']) >= 65){
			$intitule = "<strong>Objectif tensionnel ~&lt;&nbsp;135/75&nbsp;mmHg</strong>";
			$title = "Diabète et HTA du sujet âgé";
			$content = "<p>Objectif tensionnel : PAS de 130 à 139 mmHg</strong> sans hypotension orthostatique et surveillance par automesure tensionnelle trimestrielle. PAD de 70 à 89 mmHg</p>
			<hr>
			<p>NB. Le traitement antihypertenseur doit être pris le soir (Hygia Chronotherapy Trial)</p>
			<p>La réduction des apports en sel, l'activité physique et l'alimentation équilibrée font partie du traitement de l'HTA.</p>
			<p>L'automesure trimestrielle est systématique.</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019);
			return renderRecommandation($intitule, $title, $content);

		} else if ( isset($_POST['retinopathie']) OR isset($_POST['ircmoderee']) OR isset($_POST['ircsevere']) ){
			$intitule = "<strong>Objectif tensionnel &lt; 130/80 mmHg</strong><br>Surveillance par automesure trimestrielle (cible &lt; 125/75 mmHg)";
			$title = "Cibles spécifiques d'HTA";
			$content = "<p>En cas d'insuffisance rénale chronique, l'objectif de néphroprotection est de maintenir la pression artérielle entre 120 et 130/80&nbsp;mmHg.<br>
				Il existe une corrélation étroite entre le mauvais contrôle tensionnel et la dégradation de la fonction rénale bien documentée dans le diabète de type 1 et 2.</p>
				<p>Idem en cas de rétinopathie diabétique.</p>
				<p>".renderLinkExternal('http://monhypertension.com/monhta/trace/NewTrace2.do', 'Carnet d\'automesure en ligne', false)."</p>
				<hr>
				<p>NB. Le traitement antihypertenseur doit être pris le soir (Hygia Chronotherapy Trial)</p>
				<p>La réduction des apports en sel, l'activité physique et l'alimentation équilibrée font partie du traitement de l'HTA.</p>
				<p>L'automesure trimestrielle est systématique.</p>
				<hr><p class='font-weight-bold'>Sources</p>
				<ul><li>".renderLinkExternal($sfd_retinopathie_url, $sfd_retinopathie)."</li>
				<li>".renderLinkExternal($sfd_mrc_url, $sfd_mrc)."</li>
				<li>".renderLinkExternal($has_mrc_url, $has_mrc)."</li></ul>";	
			return renderRecommandation($intitule, $title, $content);
			
		}
	}
	
	// HTA gériatrie
	// revérif
	function traitementHTAGeriatrie(){
		if ( isset($_POST['HTA']) AND $_POST['age']>= 80){
			global $has_HTA, $has_HTA_url;
			$intitule = "Maximum 3 antihypertenseurs après 80 ans";
			$title = "HTA et gériatrie";
			$content = "<p>Pour éviter la iatrogénie, la cible de contrôle tensionnel est adaptée et il ne faut pas dépasser une trithérapie.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_HTA_url, $has_HTA);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage du diabète todo
	/*function depistageDiabete(){
		if ($_POST['diabete'] === 'diabetenon'){
			global $url, $idf_dt2_primary, $idf_dt2_primary_url;
			$intitule = "Dépister un diabète";
			$title = "Dépistage du diabète";
			$content = "<p>Personne à risque de diabète. Il faut dépister le diabète tous les 3 ans par une glycémie à jeun (8h de jeûne).</p>
				<p>Il est recommandé de dépister le diabète avec le score ".renderLinkInternal($url, 'score Findrisc')." à tout âge</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary);
			return renderRecommandation($intitule, $title, $content);
		}else{
			return false;
		}
	}*/

	// IEC
	// IDF 2017 microalb, HTA 13-14/8, ICE/ARB, si insuff ICa/TZD
	function traitementIEC(){
		if ( (isDiabetic() AND isset($_POST['HTA'])) 
			OR isset($_POST['AOMI']) 
			OR isset($_POST['retinopathie']) 
			OR isset($_POST['ircmoderee']) OR isset($_POST['ircsevere']) 
			OR isset($_POST['microalbuminurie'])){
			global $has_AOMI_actes, $has_AOMI_actes_url, $sfd_retinopathie, $sfd_retinopathie_url, $sfd_mrc, $sfd_mrc_url, $esc_diabetes2019, $esc_diabetes2019_url;
			$intitule = "Traitement par <strong>IEC systématique</strong>";
			$title = "IEC";
			$content = "<p>En cas de diabète avec HTA ou microangiopathie, d'artériopathie ou d'IRC, le traitement par IEC (ou à défaut ARA2) doit être systématique, à dose maximale si atteinte rénale.</p>
				<p>Les IEC seraient même bénéfiques sur la rétinopathie diabétique chez le normotendu.<br>
				Il doit être suspendu en cas de fièvre, diarrhée ou canicule.</p>
				<p>Coupler un anticalcique ou un diurétique thiazidique en efficacité insuffisante</p>
				<p>Contrôle biologique : iono + créatininémie 1-2 semaines après chaque modification de dose.</p>
				<hr><p class='font-weight-bold'>Sources</p><ul>
				<li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."
				<li>".renderLinkExternal($has_AOMI_actes_url, $has_AOMI_actes)."
				<li>".renderLinkExternal($sfd_retinopathie_url, $sfd_retinopathie)."
				<li>".renderLinkExternal($sfd_mrc_url, $sfd_mrc)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Restriction en sel
	// HAS 2012-04 - guide parcours de soin MRC
	// IDF 2017 pas de sel à table, restreindre si HTA
	function apportsSodes(){
		global $has_HTA, $has_HTA_url, $has_mrc, $has_mrc_url, $sfd_mrc, $sfd_mrc_url, $ministereSante_PNNS, $ministereSante_PNNS_url, $esc_diabetes2019, $esc_diabetes2019_url;
		if ( isset($_POST['HTA']) ){
			$intitule = "Réduire les apports en sel à <strong>&lt;&nbsp;3&nbsp;g/j</strong>";
			$title = "Régime hyposodé spécifique";
			$content = "<p>La réduction des apports en sel, couplés à une alimentation équilibrée et méditerranéenne permet de réduire la pression artérielle.</p>
				<hr><p class='font-weight-bold'>Source</p>
				".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019);
		}else if ( isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])){
			$intitule = "Réduire les apports en sel à <strong>&lt;&nbsp;6&nbsp;g/j</strong>";
			$title = "Régime hyposodé spécifique";
			$content = "<p>En cas d'hypertension artérielle ou d'insuffisance rénale chronique, la néphroprotection passe par le maintien d'apports en sel &lt; 6g/jour.</p>
				<hr><p class='font-weight-bold'>Sources</p><ul>
				<li>".renderLinkExternal($has_mrc_url, $has_mrc)."
				<li>".renderLinkExternal($sfd_mrc_url, $sfd_mrc)."</ul>";
		}else if ($_POST['sexe'] === 'Homme'){
			$intitule = "Réduire les apports en <strong>sel à &lt;&nbsp;8&nbsp;g/j</strong>";
			$title = "Limiter les apports en sel";
			$content = "<p>Pour la population générale, il est recommandé de limiter les apports en sel à 8g/jour chez les hommes adultes.<br>
					L'OMS préconise même de réduire les apports à moins de 5g/jour pour réduire de 25% les accidents cardiovasculaires.</p>
				<hr><p class='font-weight-bold'>Sources</p><ul>
				<li>".renderLinkExternal($has_HTA_url, $has_HTA)."
				<li>".renderLinkExternal($ministereSante_PNNS_url, $ministereSante_PNNS)."</ul>";
		}else{
			$intitule = "Réduire les apports en <strong>sel à &lt;&nbsp;6,5&nbsp;g/j</strong>";
			$title = "Limiter les apports en sel";
			$content = "<p>Pour la population générale, il est recommandé de limiter les apports en sel à 6,5 g/jour chez les femmes adultes et les enfants.<br>
					L'OMS préconise même de réduire les apports à moins de 5g/jour pour réduire les accidents cardiovasculaires</p>
				<hr><p class='font-weight-bold'>Sources</p><ul>
				<li>".renderLinkExternal($has_HTA_url, $has_HTA)."
				<li>".renderLinkExternal($ministereSante_PNNS_url, $ministereSante_PNNS)."</ul>";
		}
		return renderRecommandation($intitule, $title, $content);
	}

	// Apports protéiques
	function apportsProteiques(){
		if ( isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])){
			global $sfd_mrc, $sfd_mrc_url;
			$intitule = "Apports protéiques de 0,8 à 1&nbsp;g/kg/j";
			$title = "Apports protéiques et MRC";
			$content = "<p>Dans le cadre de la néphroprotection, les apports en protéines doivent être limités à 0,8 voire 1 g/kg de poids par jour.</p>
				<p>Contrôle régulier par l'urée urinaire avec la formule de Maroni : protéines (g/j) = urée urinaire (mmol/j)/5,5.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($sfd_mrc_url, $sfd_mrc);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Perte de poids
	// IDF : avoid snacks, soda, gateaux, restaurant, mediterranneen, huile olive/noix, 5 fruits-légumes + céréales complètes + diet
	function pertePoids(){
		// manque obésité et IRC ?
		if ( $_POST['diabete'] === 'type2' AND $_POST['age'] < 75){
			global $idf_dt2_primary, $idf_dt2_primary_url, $esc_diabetes2019, $esc_diabetes2019_url;
			$intitule = "Négocier une perte de poids (5-10%)";
			$title = "Perte de poids";
			$content = "<p>En cas de surpoids ou d'obésité, selon la morphologie et le tour de taille, une perte de poids par réduction des apports caloriques doit être considérée.<br>
			Elle doit toujours être progressive, limitée de 1 à 2 kg par mois (restriction à 800-1200 kg/j).</p>
			<P>Toutefois, le meilleur marqueur reste le tour de taille, surveiller également l'IMC tous les 3 mois</p>
			<p>De plus, chez les obèses avec IMC &gt; 35 kg/m², la chirurgie bariatrique doit être discutée avec le patient par son efficacité prouvée sur le risque cardio-vasculaire et le contrôle glycémique.</p>
			<hr>
			Objectif d'IMC : 20-25 kg/m²<br>
			Objectif de tour de taille : &lt; 94cm chez les hommes et 80cm chez les femmes
			<hr><p class='font-weight-bold'>Sources</p><ul>
			<li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."
			<li>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Chirurgie bariatrique
	// IDF 2017 + ESC 2019
	/*Guidelines consider bariatric surgery for people with T2D who have a BMI
≥35 kg/m² (32.5 kg/m² in Asian populations). They should be referred to a
multidisciplinary team where the bariatric surgeon is included but is not
exclusive. Those patients need a thorough evaluation and a long-term follow-
up after surgery to avoid weight regain and malnutrition.
Some guidelines such as NICE and IDF also consider bariatric surgery in
people with T2D who have a BMI between 30 and 35 kg/m² (equivalent to 27.5
and 32.5 kg/m² in Asian populations) when the metabolic response to regular
treatment has been poor.
A significant proportion of patients (up to 80%) may achieve diabetes
remission when operated early in the course of the disease. Remission is
defined by most guidelines as an HbA1c below 6% (42 mmol/mol) without
medication for 6 months or more. PCPs should inform and discuss this option
with their patients.*/

	// Activité physique
	// todo sujet âgé
	function activitePhysique(){
		global $idf_dt2_primary, $idf_dt2_primary_url, $esc_prevention2016, $esc_prevention2016_url, $esc_diabetes2019, $esc_diabetes2019_url;
		if ( isDiabetic() ){
			$intitule = "<strong>Activité physique &ge; 2h30 par semaine</strong>";
			$title = "Activité physique";
			$content = "<p>Atteindre progressivement :
			<ul><li>au-moins 150 minutes (2h30) d'activité physique par semaine (modérée à intense),<br>
				4h30 permettent d'améliorer le contrôle du poids.
				<li>2 à 3 séances de renforcement musculaire contre résistance.
				<li>Ne pas rester sédentaire plus de 2 jours consécutifs.
				</ul></p>
				<p>L'activité physique améliore l'efficacité de l'insuline, le contrôle glycémique (baisse de l'HbA1C ~0,6%), lipidique et la pression artérielle.</p>
				<p class='font-weight-bold'>Commencer par marcher 1000 pas de plus par jour.</p>
				<hr><p class='font-weight-bold'>Sources</p><ul>
				<li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."
				<li>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary)."</ul>";
		}else{
			$intitule = "<strong>Activité physique &ge; 2h30 par semaine</strong>";
			$title = "Activité physique";
			$content = "<p>Atteindre progressivement :
			<ul><li>au-moins 150 minutes (2h30) d'activité physique par semaine (modérée à intense), 5 jours par semaine<br>
				4h30 permettent d'améliorer le contrôle du poids.
				<li>ou 75 minutes d'activités intenses (15 minutes 5 jours par semaine)
				<li>ou une combinaison des 2
				</ul>
				<p class='font-weight-bold'>Commencer par marcher 1000 pas de plus par jour.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($esc_prevention2016_url, $esc_prevention2016);
		}
		return renderRecommandation($intitule, $title, $content);
	}
	
	// Alcool
	//à compléter
	// IDF 2017. 1-2/j, éviter car calorique (bière +++)
	function alcool(){
		global $idf_dt2_primary, $idf_dt2_primary_url;
		$title = "Alcool";
		if ( isDiabetic() ){
			$intitule = "<span class='text-black-secondary'>Limiter l'alcool à 2 verres/jour</span>";
			$content = "<p>Limiter l'alcool à 1 ou 2 verres standards, soit 20 g/j d'alcool par jour.</p>
			<p>Limiter la consommation car très calorique (7 kg/g), la bière l'étant encore plus.</p>
			<p>Également à l'origine de l'augmentation des triglycérides.</p>
			". renderLinkExternal('//preventionalcool.e-cancer.fr/', 'InCa : 7 cancers sont liés à l\'alcool', false)."
			<hr><p class='font-weight-bold'>Autre source</p>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary);
		} else if ( $_POST['sexe'] === 'Homme' ) {
			$intitule = "<span class='text-black-secondary'>Limiter l'alcool à 3 verres/jour</span>";
			$content = "<p>Limiter l'alcool à 3 verres standards, soit 30 g/j d'alcool par jour.</p>
			<hr>
			". renderLinkExternal('//preventionalcool.e-cancer.fr/', '7 cancers sont liés à l\'alcool (document InCa)', false);
		} else {
			$intitule = "<span class='text-black-secondary'>Limiter l'alcool à 2 verres/jour</span>";
			$content = "<p>Limiter l'alcool à 2 verres standards, soit 30 g/j d'alcool par jour.</p>
			". renderLinkExternal('//preventionalcool.e-cancer.fr/', '7 cancers sont liés à l\'alcool (document InCa)', false);
		}
		return renderRecommandation($intitule, $title, $content);
	}

	// Apnées du sommeil
	//A modifier calcul + sources + texte
	function apneesSommeil(){
		if ( $_POST['diabete'] === 'type2' ){
			global $sfd_SAOS, $sfd_SAOS_url, $idf_dt2_apnoea, $idf_dt2_apnoea_url;
			$intitule = "Dépister les <strong>apnées du sommeil</strong>";
			$title = "SAOS";
			$content = "<p>25 à 50% des diabétiques de type 2 selon la <abbr title='Fédération Internationale du Diabète' data-toggle='tooltip'>FID</abbr> 
			(58-86% ont IAH &gt; 5 rappelle la <abbr title='Société Francophone du Diabète' data-toggle='tooltip'>SFD</abbr>) présentent des apnées du sommeil.</p>
				<p>Rechercher systématiquement les signes d'apnées du sommeil car il s'agit d'un facteur de risque cardio-vasculaire surajouté.</p>
				<p>". renderLinkInternal('//www.diabeclic.com/questionnaire-stop-bang', 'Dépister le risque d\'apnées du sommeil avec le questionnaire STOP-BANG.') ."</p>
				<hr><p class='font-weight-bold'>Sources</p><ul><li>".renderLinkExternal($sfd_SAOS_url, $sfd_SAOS)."</li>
				<li>".renderLinkExternal($idf_dt2_apnoea_url, $idf_dt2_apnoea)."</li></ul>";
			return renderRecommandation($intitule, $title, $content);
		} else if ( $_POST['diabete'] === 'type1' ) {
			global $sfd_SAOS, $sfd_SAOS_url;
			$intitule = "Dépister les <strong>apnées du sommeil</strong>";
			$title = "SAOS";
			$content = "<p>La Société Francophone du Diabète (SFD) rappelle que le syndrome d'apnées obstructives du sommeil est aussi très présent chez les personnes avec un diabète de type 1, atteignant de 10,3 à 40% des personnes selon les études.</p>
				<p>Rechercher systématiquement les signes d'apnées du sommeil car il s'agit d'un facteur de risque cardio-vasculaire surajouté.</p>
				<p>". renderLinkInternal('//www.diabeclic.com/questionnaire-stop-bang', 'Dépister le risque d\'apnées du sommeil avec le questionnaire STOP-BANG.') ."</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($sfd_SAOS_url, $sfd_SAOS);
			return renderRecommandation($intitule, $title, $content);
		}
	}


	
	/* BIOLOGIE
	*
	*/
	
	// Objectif LDL
	//ESC 2019 pas de statine avant 30 ans et pdt la grossesse
	
	// IDF 2017 : DT2 + CVD < 0.7 | DT2 > 40 ans sans CVD LDL si > 1g/L | DT2 avec risque CV élevé (UKPDS https://www.dtu.ox.ac.uk/riskengine/download.php, ASCVD pooled http://my.americanheart.org/cvriskcalculator)
	// IDF. Si instauré, conserver à vie (étayer le diag)
	// IDF. Si TG > 500-1000 mg/dL, fibrate pour éviter pancréatite aigue
	function objectifLDL(){
		global $rcv, $esc_diabetes2019, $esc_diabetes2019_url, $LDL;
		if ($_POST['age'] >= 80) {
			$intitule = "Peser le bénéfice de la poursuite du traitement hypolipémiant selon l'état de santé";
			$title = "Dyslipidémie du sujet âgé";
			$content = "<p>Évaluation au cas par cas de la poursuite d'un traitement hypolipémiant après 80 ans.<br>
			Jamais d'introduction après 80 ans.</p>
			<p class='font-weight-bold'>Source</p>".renderLinkExternal($has_LDL_url, $has_LDL);
		} else if ( (isset($rcv) AND $rcv === 'treseleve' AND $_POST['age'] >= 30) // In the absence of vascular damage, and in particular microalbuminuria, it seems reasonable to delay statin therapy in asymptomatic patients with DM until the age of 30
			OR isset($_POST['microalbuminurie'])
			OR isset($_POST['retinopathie'])
			OR isset($_POST['AOMI'])
			OR isset($_POST['preventionSecondaire'])
			OR isset($_POST['AVCrecent'])
			OR isset($_POST['ircsevere']) OR isset($_POST['ircmoderee'])
			) {
			//prevention secondaire, retino HAS 2012 IRC
			$intitule = "<strong>LDL cible &lt; 0,55&nbsp;g/L</strong> et <strong>statine systématique</strong></span>";
			$title = "Risque cardiovasculaire très élevé";
			$content = "<p>Du fait du très haut risque cardiovasculaire, le recours aux statines est systématique et l'objectif de LDL est &lt;&nbsp;0,55&nbsp;g/L<br>
				ou une réduction d'au-moins 50% de la valeur initiale.</p>
				<p>Contrôle du bilan lipidique 3 mois après chaque changement de dose.<br>
				<span class='text-italic'>Lire la reco en cas de mauvaise tolérance des statines.</span></p>
				<p>Ajouter l'ezetimibe en cas de cible non atteinte sous statine à dose maximale tolérée.</p>";
			$LDL = 0.55;
			
		} else if ($rcv === 'eleve') {
			$intitule = "<strong>LDL cible &lt;&nbsp;0,7 g/L</strong></span>";
			$title = "Risque cardiovasculaire élevé";
			$content = "<p>Du fait du haut risque cardiovasculaire, l'objectif de LDL est &lt;&nbsp;0,7&nbsp;g/L.<br>
				ou une réduction d'au-moins 50% de la valeur initiale.</p>
				<p>Contrôle du bilan lipidique 3 mois après chaque changement de dose de la statine.</p>";
			if ( $_POST['diabete'] === 'type1' ) {
				$content .= "<p class='font-weight-bold'>Intérêt de discuter un traitement par statine en prévention athérosclérotique quelque soit l'âge ou le LDL de base.</p>";
			}
			$LDL = 0.7;
			
		}else if ($rcv === 'modere'){
			$intitule = "<strong>LDL cible &lt;&nbsp;1 g/L</strong></span>";
			$title = "Risque cardiovasculaire modéré";
			$content = "<p>Du fait du risque cardiovasculaire modéré, l'objectif de LDL est &lt;&nbsp;1&nbsp;g/L.</p>
			<p><strong>Rechercher une Hypercholestérolémie familiale hétérozygote en cas de LDL &ge; 1,9&nbsp;g/L</strong>.</p>";
			$LDL = 1;
			
			if ( $_POST['diabete'] === 'type1' and $_POST['age'] >= 30) {
				$content .= "<p>Il peut être envisagé un traitement par statine en prévention athérosclérotique chez les types 1 asymptomatiques après 30 ans.</p>";
			}
		}
		
		if (isset($content)) {
			$content .= "<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Rythme HbA1C
	function rythmeHBA1C(){
		if ( isDiabetic() ){
			$title = "Rythme de l'HbA1C";	
			if (($_POST['equilibre'] === 'desequilibre') OR ($_POST['traitement'] === 'insuline')){
				$intitule = "HbA1C tous les 3 mois";
				$content= "L'HbA1C devrait être contrôlée tous les 3 mois (rythme habituel).";
			}else{
				$intitule = "HbA1C tous les 6 mois";
				$content= "Une personne sans traitement à risque d'hypoglycémies<br><strong>ET</strong> ayant toujours des résultats d'HbA1C à sa cible glycémique peut se voir proposer un rythme de surveillance de l'hémoglobine glyquée tous les 6 mois.";
			}
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Rythme créatininémie
	function rythmeCreatininemie(){
		global $idf_dt2_primary, $idf_dt2_primary_url, $esc_diabetes2019, $esc_diabetes2019_url;
		if ( isDiabetic() ){
			$intitule = "Créatininémie annuelle";
			$title = "Dépistage de la MRC";
			$content = "<p>Le dépistage annuel de la maladie rénale chronique comprend l'évaluation du DFG (formule CDK-EPI) et de la microalbuminurie 1 fois par an ou plus souvent si pathologiques.</p>
			<hr><p class='font-weight-bold'>Autres sources</p>
			<ul><li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."<li>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Surveillance microalbuminurie
	// MANQUE : + souvent si pathologique
	//Après 5 ans chez le DT1
	function surveillanceMicroalbuminurie(){
		global $idf_dt2_primary, $idf_dt2_primary_url, $esc_diabetes2019, $esc_diabetes2019_url;
		if ( isDiabetic() ){
			$intitule = "Microalbuminurie sur échantillon annuelle";
			$title = "Dépistage de la néphropathie";
			$content = "<p><strong>La néphropathie diabétique est la 1<sup>re</sup> cause de dialyse en France</strong>. Elle est également un marqueur fort de maladie cardiovasculaire.</p>
				<p>La microalbuminurie est le seul examen qui permette de dépister la maladie rénale chronique associée aux lésions de microangiopathie.
				Elle est réalisée sur un échantillon d'urines, à tout moment de la journée au moins 1 fois par an.</p>
				<p>Elle est <strong>positive quand &gt; 3 mg/mmol chez le diabétique</strong> mais à répéter 1 fois par mois pendant 3 mois pour confirmer le diagnostic de microalbuminurie pathologique.</p>
				<hr><p class='font-weight-bold'>Autres sources</p><ul>
				<li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."
				<li>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}

	// Surveillance ALAT
	function surveillanceALAT(){
		global $LDL;
		if (isset($LDL) AND $LDL <= 1){
			global $has_LDL, $has_LDL_url;
			$intitule = "<span class='text-black-secondary'>Surveillance des ALAT annuelle</span>";
			$title = "ALAT";
			$content = "<p>Le dosage des ALAT est à réaliser 2 mois après chaque changement de dose de statine, puis 1 fois par an tant qu'elles restent &lt; 3N.</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_LDL_url, $has_LDL);
			return renderRecommandation($intitule, $title, $content);
		}
	}



	/* SUIVI DES COMPLICATIONS
	*
	*/
	
	// Grossesse et diabète
	function grossesseDiabetique(){
		global $idf_dt2_primary, $idf_dt2_primary_url;
		if (isDiabetic() 
			AND $_POST['age'] < 45
			AND $_POST['sexe'] === 'Femme'){
			$intitule = "<strong>Grossesse programmée, suivi diabéto et objectif d'HbA1C &lt;&nbsp;6,5%</strong>";
			$title = "Diabète et grossesse";
			$content = "<p>La grossesse doit être programmée avec un suivi endocrinologique rapproché et ce dès le désir de grossesse.</p>
			<hr><p class='font-weight-bold'>Autre source</p>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// IRC et néphroprotection
	function preservationCapitalVeineux(){
		if (isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])){
			global $has_mrc, $has_mrc_url;
			$intitule = "<strong>Préservation du capital veineux</strong>";
			$title = "Le capital veineux";
			$content = "<p>En vue de la création d'une fistule artério-veineuse, les vaisseaux d'un bras doivraient être épargnés dès que le DFG passe sous les 45 mL/min/1,73m².</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_mrc_url, $has_mrc);
			return renderRecommandation($intitule, $title, $content);
		}
	}

	// Dépistage neuropathie diabétique
	// todo
	function depistageNeuropathieDiabetique(){
		if ( isDiabetic() ){
			global $idf_dt2_primary, $idf_dt2_primary_url;
			$intitule = "Examen annuel des pieds au monofilament";
			$title = "Dépistage de la neuropathie";
			$content = "<p>Dépistage annuel par examen des pieds au <strong>monofilament de 10g</strong> et <strong>palpation des pouls pédieux et tibiaux postérieurs</strong>.<br>
				Le résultat est combiné à l'<strong>Index de Pression Systolique IPS</strong> pour définir le <strong>grade podologique</strong>.</p>
				<p>Chez la personne à risque, examen des pieds à chaque consultation.</p>
				<hr>
				<p><strong>Grade podologique</strong><br>
				<ul class='list-unstyled'>
				<li class='pb-2 border-bottom'><strong>grade 0 : absence de neuropathie sensitive</strong><br>
					Dépistage annuel monofilament + IPS
				<li class='pb-2 border-bottom'><strong>grade 1 : neuropathie sensitive isolée</strong><br>
					Examen à chaque consultation des pieds et chaussage + éducation à l'hygiène des pieds
				<li class='pb-2 border-bottom'><strong>grade 2 : neuropathie avec AOMI ou déformation des pieds</strong>
				<li><strong>grade 3 : ATCD d'ulcération du pied > 4 semaines et/ou amputation des membres inférieurs</strong>
				</ul>
				</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($idf_dt2_primary_url, $idf_dt2_primary);
			return renderRecommandation($intitule, $title, $content);
		}
	}

	// Neuropathie diabétique
	// todo
	function neuropathieDiabetique(){
		if ( isset($_POST['neuropathie']) ){
			$intitule = "Soins podologiques 4 à 6 fois par an";
			$title = "Soins de la neuropathie";
			$content = "<p>Classification du grade podologique à détailler</p>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// ECG
	// todo
	function suiviECG(){
		if ( isDiabetic() ) {
			global $esc_diabetes2019, $esc_diabetes2019_url;
			$intitule = "Électrocardiogramme de repos annuel";
			$title = "ECG annuel";
			$content = "<p>ECG de repos annuel pour tous les diabétiques selon la HAS. Chez les diabétiques hypertendus ou en suspcion de maladie cardiovasculaire pour l'ESC</p>
			<hr><p class='font-weight-bold'>Autre source</p>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Index de Pression Systolique
	// todo
	function suiviIPS(){
		if ( isDiabetic() ){
			$intitule = "Mesure annuelle de l'Index de Pression Systolique <span class='text-muted'>(IPS)</span>";
			$title = "Index de Pression Systolique";
			$content = "<p>À venir</p>";
			return renderRecommandation($intitule, $title, $content);			
		}
	}

	// Aspirine
	// todo, athérome carotidien ou vertébral symptomatique 75-160, AVC 75-325
	//angioplastie carotidienne 75-160
	//angor chronique stable 75-160
	function suiviAspirine(){
		$title = "Antiaggrégant plaquettaire";
		global $has_antiplaquettaire, $has_antiplaquettaire_url, $has_AOMI_actes, $has_AOMI_actes_url, $esc_diabetes2019, $esc_diabetes2019_url, $rcv;
		
		if ( isset($_POST['AOMI']) ) {
			$intitule = "<strong>Aspirine</strong> 75-325 mg/j";
			$content = "<p>Pour l'artérite symptomatique, l'aspirine doit être systématique en prévention secondaire, de 75 à 325 mg/j.</p> 
				<p>En cas d'allergie, utiliser le clopidogrel 75 mg/j.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_AOMI_actes_url, $has_AOMI_actes);
			return renderRecommandation($intitule, $title, $content);
			
		}else if ( (isset($_POST['ircmoderee']) AND $_POST['age'] < 75)
				OR (isset($_POST['ircsevere'])) ){
			$intitule = "<strong>Aspirine</strong> 75 mg/j";
			$content = "<p>En cas d'insuffisance rénale hors IRC modérée liée à l'âge, l'aspirine doit être systématique en prévention secondaire, avec 75&nbsp;mg/j.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_antiplaquettaire_url, $has_antiplaquettaire);
			return renderRecommandation($intitule, $title, $content);
			
		}else if ( isDiabetic() AND ( $rcv === 'eleve' OR $rcv === 'treseleve' ) ){
			$intitule = "<strong>Aspirine</strong> faible dose";
			$content = "<p>Chez les diabétiques à risque cardiovasculaire élevé ou très élevé, un traitement par <strong>aspirine faible dose 75-100&nbsp;mg/j</strong> peut être considéré en 
			l'absence de contre-indication formelle aux anti-plaquettaires (IIb).<br>Considérer l'ajout d'un IPP pour la prévention du saignement gastrique.</p>
				<hr><p class='font-weight-bold'>Sources</p><ul>
				<li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."
				<li>".renderLinkExternal($has_antiplaquettaire_url, $has_antiplaquettaire)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Épreuve d'effort
	//(Source Alfediam/ESC 2004 IMS) : diabétiques asymptomatiques à haut risque CV relevant de l'épreuve d'effort
	function suiviEpreuveEffort(){
		global $LDL, $sfc_epreuveEffort, $sfc_epreuveEffort_url;
		$majeur = 0;
		if (isset($_POST['HTA'])){$majeur ++;}
		if (isset($_POST['tabac'])){$majeur ++;}
		if (isset($_POST['heredite'])){$majeur ++;}
		if ($LDL <= 1){$majeur ++;}
		//Autres FRCV considérés : CT > 2,5 g/L
		//et/ou LDL > 1,6 avec HDL < 0,35 g/L et TG > 2 g/L
		//et/ou ttt par statine
		
		if( ($_POST['age'] >= 60 AND $_POST['anciennete'] >= 10 AND $majeur >= 2)
			OR ($_POST['diabete'] === 'type2' AND $_POST['age'] >= 45 AND $_POST['anciennete'] >= 15 AND $majeur >= 2) //DT1
			OR isset($_POST['AOMI']) //athérome carotidien, protéinurie
			OR (isset($_POST['microalbuminurie']) AND $majeur >= 2)
			OR (isset($_POST['reprise_effort']) AND $_POST['age'] >= 45) //reprise effort > 45 ans
			){
				$intitule = "Réaliser une <strong>épreuve d'effort</strong>";
				$title = "Épreuve d'effort";
				$content = "<p>Au cours du diabète de type 2, une épreuve d'effort est indiquée en cas de :
						<ul><li>reprise d'activité physique soutenue après 45 ans
							<li>âge &gt; 60 ans avec diabète &gt; 10 ans et &ge; 2 FRCV
							<li>AOMI ou athérome carotidien
							<li>protéinurie
							<li>microalbuminurie et &ge; 2 FRCV</ul></p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($sfc_epreuveEffort_url, $sfc_epreuveEffort);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dopplers artériels
	function suiviDopplers(){
		global $frcv, $has_AOMI_actes, $has_AOMI_actes_url, $has_AOMI, $has_AOMI_url;
		$title = "Échodopplers artériels";
		if ( isset($_POST['AOMI']) ){
				$intitule = "<strong>Échodopplers artériels</strong> TSA + MI selon l'avis de l'angiologue";
				$content = "<p>Le rythme de suivi des echodopplers est à planifier avec l'angiologue.</p>
					<p>Le bilan de l'aorte est à réaliser au diagnostic puis durant le suivi de l'artérite.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_AOMI_actes_url, $has_AOMI_actes);
				return renderRecommandation($intitule, $title, $content);
		}else if ($frcv >= 2 AND ($_POST['age'] >= 40 OR $_POST['anciennete'] >= 20)){
			$intitule = "<strong>Échodopplers artériels</strong> TSA + MI tous les 5 ans";
			$content = "<p>À venir.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_AOMI_url, $has_AOMI);
				return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Anévrisme de l'Aorte Abdominale
	function depistageAnevrysmeAorteAbdominale(){
		if( $_POST['sexe'] === 'Homme' AND $_POST['age'] >= 65 AND $_POST['age'] < 75 AND isset($_POST['tabac']) ){
			global $has_AAA, $has_AAA_url;
			$intitule = "<strong>Dépistage de l'anévrisme de l'aorte</strong>";
			$title = "Dépistage de l'AAA";
			$content = "<p>Le dépistage de l'anévrisme de l'aorte abdominale est à réaliser 1 fois chez un homme fumeur âgé de 65 à 75 ans.</p>
				<p>Il est également à rechercher chez tout homme de 50 à 75 ans avec antécédent familial d'AAA.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_AAA_url, $has_AAA);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage doppler de la sténose des artères rénales
	function depistageStenoseArteresRenales(){
		if ( isset($_POST['AOMI']) AND (isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])) ){
			global $has_AOMI_actes, $has_AOMI_actes_url;
			$intitule = "<strong>Échodopplers des artères rénales</strong>";
			$title = "Sténose des artères rénales";
			$content = "<p>En cas d'artérite et d'insuffisance rénale, le doppler sert à éliminer une sténose des artères rénales.</p>
				<p>Les dopplers font aussi partie du bilan d'une hypertension artérielle résistante.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_AOMI_actes_url, $has_AOMI_actes);
			return renderRecommandation($intitule, $title, $content);
		}
	}

	// Suivi diététicien
	function suiviDieteticien(){
		if (isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])){
			global $has_mrc, $has_mrc_url;
			$intitule = "Suivi par un diététicien";
			$title = "Suivi diététique";
			$content = "<p>Un accompagnement diététique est nécessaire en cas d'insuffisance rénale modérée à sévère, afin d'adapter le régime alimentaire (protéines, nutriments).</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_mrc_url, $has_mrc);
			return renderRecommandation($intitule, $title, $content);
		}
	}

	// Suivi ophtalmologique
	// IDF 2017. Suivi 1/1-2 ans
	function suiviOphtalmologique(){
		global $sfd_retinopathie, $sfd_retinopathie_url;
		$title = "Dépistage de la rétinopathie";
		
		if ( isDiabetic() AND ($_POST['traitement'] === 'insuline' OR isset($_POST['retinopathie']) OR ($_POST['equilibre'] === 'desequilibre')) ){
			$intitule = "Suivi ophtalmologique annuel";
			$content = "<p>Le suivi ophtalmologique, en complément du contrôle tensionnel, doit rester au moins annuel en cas de traitement par insuline, de pathologie ophtalmologique 
				avérée ou de diabète déséquilibré.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($sfd_retinopathie_url, $sfd_retinopathie);
			return renderRecommandation($intitule, $title, $content);
		} else if (isDiabetic() AND $_POST['traitement'] !== 'insuline'){
			$intitule = "Suivi par ophtalmologue tous les 2 ans <span class='text-muted'>(si PA contrôlée)</span>";
			$content = "<p>Le suivi ophtalmologique peut être réalisé tous les 2 ans si la personne est traitée par ADO et que l'équilibre glycémique et tensionnel est satisfaisant.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($sfd_retinopathie_url, $sfd_retinopathie);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Suivi odontologique
	function suiviOdontologique(){
		if (isDiabetic()){
			global $idf_oral_health, $idf_oral_health_url;
			$intitule = "Suivi dentaire annuel";
			$title = "Soins bucco-dentaires";
			$content = "<p>Le suivi annuel chez le chirurgien dentiste est important puisque le diabète expose à un surcroît de pathologies bucco-dentaires.<br>
				De plus, la bouche est une porte d'entrée infectieuse et peut entraîner un désequilibre du diabète.</p>
				<p>Le brossage des dents doit être réalisé au moins 2 fois par jour</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($idf_oral_health_url, $idf_oral_health);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage BPCO
	// todo
	function depistageBPCO(){
		global $has_BPCO, $has_BPCO_url, $gold_BPCO, $gold_BPCO_url;
		if ($_POST['age'] >= 40 OR isset($_POST['tabac'])){
			$intitule = "<strong>Dépister la BPCO</strong>";
			$title = "BPCO";
			$content = "<p>Indications au dépistage de la BPCO :</p>
			<ul><li>âge &ge; 40 ans
			<li>tabagisme actif ou sevré &gt; 10 paquets-année
			<li>symptômes respiratoires
			</ul>
			<p><strong>Expliquer la maladie</strong> <span class='text-black-secondary'>(seulement 6% des français connaissent la BPCO et sa cause tabagique. InVS BEH)</span>.</p>
				<hr><p class='font-weight-bold'>Sources</p><ul><li>".renderLinkExternal($has_BPCO_url, $has_BPCO)."<li>".renderLinkExternal($gold_BPCO_url, $gold_BPCO)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}

	// Dépistage dysfonction érectile
	// todo
	function depistageDysfonctionErectile(){
		global $dysfonction_erectile_url, $dysfonction_erectile, $colsonDysfonctionErectile, $colsonDysfonctionErectile_url;
		
		if (isDiabetic() AND $_POST['sexe'] === 'Homme'){
			
			$intitule = "<strong>Aborder la dysfonction érectile</strong>";
			$title = "Dysfonction érectile";
			$content = "<p>1 diabétique sur 2 présente une dysfonction érectile (DE) et celle-ci survient 10-15 ans plus tôt !</p>
			<p><strong>La DE est indicateur le plus fiable de l’installation des complications viscérales et vasculaires</strong>.</p>
			<p>NB. Vérifier l'observance car 40% arrêtent leur traitement antidiabétique pensant qu'il est à l'origine des troubles.</p>
			<hr><p class='font-weight-bold'>Sources</p><ul><li>".renderLinkExternal($dysfonction_erectile_url, $dysfonction_erectile)."<li>".renderLinkExternal($colsonDysfonctionErectile_url, $colsonDysfonctionErectile)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage maladie coeliaque
	function depistageMaladieCoeliaque(){
		if (isDiabetic() AND $_POST['diabete'] === 'type1'){
			global $coeliaque_2019, $coeliaque_2019_url, $ispad_coeliaque_2018, $ispad_coeliaque_2018_url;
			$intitule = "Dépistage de la Maladie C&oelig;liaque";
			$title = "Maladie C&oelig;liaque";
			$content = "<p>Presque 10% des diabétiques de type 1 développent une Maladie C&oelig;liaque (MC), le plus souvent asymptomatique ET à l'origine 
			d'une aggravation des complications.</p>
			<p>Le dépistage doit donc être réalisé au diagnostic de la maladie, répété à 5 ans puis effectué &quot;régulièrement&quot;.</p>
			<p><strong>Méthode du dépistage :</strong> anticorps anti-transglutaminase + dosage des IgA totales.<br>
			En présence de signes évocateurs de MC, endoscopie digestive d'emblée.</p>
			<hr><p class='font-weight-bold'>Sources</p><ul><li>".renderLinkExternal($coeliaque_2019_url, $coeliaque_2019)."<li>".renderLinkExternal($ispad_coeliaque_2018_url, $ispad_coeliaque_2018)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	
	/* Diabète: ADO OK
	*
	*/
	
	// ADO et insuffisance rénale chronique
	function adaptationADOetIRC(){
		if ( isDiabetic() AND $_POST['traitement'] !== 'regime' AND (isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])) ){
			global $ansm_metformine, $ansm_metformine_url, $emea_metformine, $emea_metformine_url;
			
			if (isset($_POST['ircmoderee'])){
				$intitule = "Poursuite de la metformine à dose diminuée";
				$title = "Metformine et IRC";
				$content = "<p>La metformine peut être poursuivie en IRC modérée.<ul>
							<li>45-59 mL/min : max 2 g/j
							<li>30-44 mL/min : max 1 g/j
						</ul></p>
					<p>La fonction rénale doit être contrôlée au moins tous les 3 mois.<br>
					Le traitement doit être suspendu en cas d'affection aiguë.</p>
					<hr><p class='font-weight-bold'>Sources</p><ul><li>".renderLinkExternal($ansm_metformine_url, $ansm_metformine)."<li>".renderLinkExternal($emea_metformine_url, $emea_metformine)."</ul>";
			}else if (isset($_POST['ircsevere'])){
				$intitule = "<strong>Arrêt des ADO</strong> <span class='text-black-secondary'>(sauf glinide, gliptine)</span>";
				$title = "ADO et IRC";
				$content = "<p>Interruption des tous les traitements sauf insuline, gliptines (i-DPP4) et répaglinide (si &lt; 75 ans)</p>";
			}
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// ADO et âge
	function adaptationADOetAge(){
		
		global $has_DT2, $has_DT2_url;
		if (isDiabetic() AND $_POST['age'] >= 75){
			$intitule = "Répaglinide et GLP1 n'ont pas d'AMM après 75 ans";
			$title = "ADO et âge";
			$content = "<p>Répaglinide et GLP1 ne doivent pas être poursuivis après 75 ans.<br>
				Les autres traitements peuvent être poursuivis à dose adaptée et selon la fonction rénale.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_DT2_url, $has_DT2);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	
	/* Diabète: Insuline
	*
	* MANQUE : DAASTRI, sites d'injection, Freestyle
	*/
	
	function insulineLecteurContinu(){
		
		global $esc_diabetes2019, $esc_diabetes2019_url;
		if ($_POST['diabete'] === 'type1'){
			$intitule = "Capteur de glycémie en continu";
			$title = "Capteur de glycémie en continu";
			$content = "<p>Les capteurs de glucose interstiel permettent d'augmenter le temps passé en zone cible et de réduire significativement le nombre d'hypoglycémie.</p>
			<p>En France, 3 couples lecteur + capteur sont remboursés : 
			<ul><li>Indépendant<br>
				<ul><li>Freestyle Link + capteur Freestyle Libre (Abbott&reg;)
				<li>G4&reg; Platinum + capteur Dexcom (Dexcom&reg;)</ul>
			<li>Couplé à une pompe<br>
				MINIMED 640G + capteur Enlite (Medtronic&reg;).
			<li>Capteurs non remboursés<br>
			FreeStyle Navigator (Abbott&reg;), Guardian Connect (Medtronic&reg;)
			</ul></p>
			<p class='font-weight-bold'>NB. La prescription initiale est réservée aux endocrinologues.</span></p>
			<hr><p class='font-weight-bold'>Sources</p><ul>
			<li>".renderLinkExternal($esc_diabetes2019_url, $esc_diabetes2019)."
			<li>".renderLinkExternal('https://www.federationdesdiabetiques.org/sites/default/files/field/documents/tab_caracteristiques_dispositifs_mgc_mis_en_page_v3_270818.pdf', 'FFD. Caractéristiques des dispositifs de Mesure du glucose en continu (MGC)remboursés')."</ul>";
			
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// IDF 2017 autosurv SH + insuline (exercice intense, conduite avant+pendant, ajustement ttt, maladie)
	function insulineChangementLecteur(){
		if (isDiabetic() AND $_POST['traitement'] === 'insuline'){
			$intitule = "Lecteur de glycémie tous les 4 ans";
			$title = "Lecteur de glycémie";
			$content = "<p>En France, aucun lecteur de glycémie n'est validé pour une durée supérieure à 4 ans.<br>
			Par contre, ils sont tous garantis pendant ces 4 ans.</p>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	function insulineChangementAutopiqueur(){
		if (isDiabetic() AND $_POST['traitement'] === 'insuline'){
			$intitule = "Autopiqueur tous les ans";
			$title = "Autocontrôle glycémique";
			$content = "<p>L'usure du ressort aboutit à une détérioration de la qualité des piqûres. L'autopiqueur doit donc être changé tous les ans pour préserver les capacités tactiles.<br>
				De même, les lancettes ne devraient pas être réutilisées</p>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	function insulineTailleAiguilles(){
		global $fitter, $fitter_url;
		
		if (isDiabetic() AND $_POST['traitement'] === 'insuline'){
			$intitule = "<strong>Aiguilles de 4 mm</strong> pour stylo injecteur";
			$title = "Taille des aiguilles";
			$content = "<p>Quelque soit l'âge, le sexe, l'IMC ou le site d'injection, les aiguilles employées doivent être de 4mm.</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($fitter_url, $fitter);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// IDF 2017. critique < 0.54 g/L ; alerte 0.54-0.7 g/L
	function insulineQuestionnaireHypoglycemie(){
		global $diabetesCare_hypo, $diabetesCare_hypo_url;
		
		if (isDiabetic() AND $_POST['traitement'] === 'insuline'){
			$intitule = "Questionnaire sur les hypoglycémies à chaque consultation";
			$title = "Les hypoglycémies";
			$content = "<p>Il est recommandé de faire le point sur les hypos à chaque consultation.</p>
			<p>".renderLinkInternal('//www.diabeclic.com/hypoglycemie', 'Compléter le questionnaire recommandé avec DiabeClic') ."
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($diabetesCare_hypo_url, $diabetesCare_hypo);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	function insulineCirconstancesHypoglycemie(){
		if (isDiabetic() AND $_POST['traitement'] === 'insuline'){
			$intitule = "Interrogatoire sur les circonstances des hypoglycémies modérées à sévères";
			$title = "Les hypoglycémies";
			$content = "<p>À venir</p>";
			return renderRecommandation($intitule, $title, $content);
		}
	}

	function insulineStrategiesHypoglycemie(){
		if (isDiabetic() AND $_POST['traitement'] === 'insuline'){
			$intitule = "Discussion sur les stratégies pour éviter les hypoglycémies";
			$title = "Les hypoglycémies";
			$content = "<p>À venir</p>";
			return renderRecommandation($intitule, $title, $content);
		}
	}

	function insulineResucrageHypoglycemie(){
		if ( isDiabetic() AND $_POST['traitement'] === 'insuline'){
			global $diabetesCare_hypo, $diabetesCare_hypo_url;
			$intitule = "<strong>Vérifier le resucrage des hypoglycémies</strong>";
			$title = "Le resucrage";
			$content = "<p>Dès que la glycémie est &le; 70 mg/dL (0,7&nbsp;g/L), la personne doit procéder au resucrage avec 15g de glucides.<br>
				Un nouveau contrôle est préconisé 15 minutes après pour vérifier que la glycémie est &gt 70 mg/dL.</p>
				<p>Recommencer le même schéma tant que la glycémie capillaire reste &le; 70 mg/dL.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($diabetesCare_hypo_url, $diabetesCare_hypo);
			return renderRecommandation($intitule, $title, $content);
		}
	}


	/* VACCINATION 2020 OK
	*
	*/

	// Grippe
	function vaccinationGrippe(){
		global $maladieCV, $ministereSante_vaccination, $ministereSante_vaccination_url;
		
		if ($_POST['age'] >= 65 
			OR isDiabetic()
			OR $maladieCV === true 
			OR isset($_POST['ircmoderee']) OR isset($_POST['ircsevere']) 
			// OR isset($_POST['tabac']) 
			OR isset($_POST['ic']) ){
			$intitule = "Vaccination antigrippale annuelle";
			$title = "Vaccination antigrippale";
			$content = "<p>La vaccination contre la grippe est recommandée tous les ans en cas de:
			<ul><li>diabète
			<li>maladie cardiovasculaire
			<li>insuffisance rénale
			<li>BPCO
			<li>obésité &ge; 40 kg/m².</ul></p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// DTCP
	function vaccinationDTCP(){
		global $ministereSante_vaccination, $ministereSante_vaccination_url;
		
		if ($_POST['age'] >= 18 AND $_POST['age'] < 65){
			$intitule = "Rappel dT(ca)Polio tous les 20 ans";
			$title = "Dipht-Tétanos-Coqu-Polio";
			$content = "<p>Le rappel du dTcaPolio est à réaliser à 25 ans (BoostrixTetra&reg;, Repevax&reg;, sauf si vaccin coquelucheux dans les 5 ans qui précèdent).<br>
			Après 25 ans, le dTPolio (Revaxis&reg;) est réalisé à 45 ans, puis 65 ans.<br>
			Après 25 ans, le dTcaPolio est réalisé dans l'entourage de nourrisson (stratégie de cocooning) ou pour le personnel soignant.</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
		}else if ($_POST['age'] >= 65){
			$intitule = "Rappel dTPolio tous les 10 ans";
			$title = "Dipht-Tétanos-Polio";
			$content = "<p>Le rappel dTPolio (Revaxis&reg;) est à réaliser tous les 10 ans à partir de 65 ans.<br>
			Dans l'entourage proche d'un nourrisson, la stratégie de coccooning impose d'y adjoindre la coqueluche.</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// HPV
	function vaccinationHPV(){
		global $ministereSante_vaccination, $ministereSante_vaccination_url;
		
		if ( ($_POST['age'] >= 11 AND $_POST['age'] <= 14) ) {
			$intitule = "Vaccination papillomavirus";
			$title = "Vaccination HPV";
			$content = "<p>La vaccination contre le papillomavirus est recommandée pour tous les adolescents de 11 à 14 ans en prévention des cancers du col de l'utérus, 
			des lésions précancéreuses anales, des cancers anaux et des condylomes.</p>
			<p class='font-weight-bold'>La recommendation s'applique aussi en cas d'immonodépression à cet âge.</p>
			<p>NB. La vaccination ne se substitue pas au dépistage du cancer du col de l'utérus chez les jeunes femmes à partir de 25 ans.</p>
			<hr>
			<p><strong>Schéma de la primo-vaccination initiée de 11 à 14 ans révolus</strong></p>
			<p>1 dose de Gardasil 9&reg; M0, avec rappel 6 à 13 mois après.<br>
			<span class='text-muted small'>Peut-être administré en même temps que le rappel dTcaP, hépatite B ou méningocoque C.</span>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
			
		} else if ( ($_POST['age'] >= 15 AND $_POST['age'] <= 19 )
			OR ( $_POST['sexe'] === 'Homme' AND $_POST['age'] <= 26 AND isset($_POST['HSH'])) ){
			$intitule = "Rattrapage contre les papillomavirus";
			$title = "Vaccination HPV";
			$content = "<p>La vaccination contre le papillomavirus doit être rattrapée pour tous les adolescents de 15 à 19 ans révolus ou les hommes &le; 26 ans ayant des rapports sexuels avec des hommes (HSH) en prévention des cancers du col de l'utérus, 
			des lésions précancéreuses anales, des cancers anaux et des condylomes.</p>
			<p>NB. La vaccination ne se substitue pas au dépistage du cancer du col de l'utérus à partir de 25 ans chez les jeunes femmes.</p>
			<hr>
			<p><strong>Schéma de rattrapage de 15 à 19 ans révolus (26 ans pour les HSH)</strong></p>
			<p>3 doses de Gardasil 9&reg; à M0, M2, M6.<br>
			<span class='text-muted small'>Peut-être administré en même temps que le rappel dTcaP, hépatite B ou méningocoque C.</span>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Pneumocoque
	function vaccinationPneumocoque(){
		if ( isDiabetic() OR isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])){
			global $ministereSante_vaccination, $ministereSante_vaccination_url;
			$intitule = "Vaccination pneumocoque";
			$title = "Vaccination anti-pneumococcique";
			$content = "<p>La vaccination contre le pneumocoque est recommandée dès que le contrôle glycémique nécessite des traitements.<br>
					Également recommandée chez l'insuffisant rénal, cardiaque, hépatique ou BPCO.</p>
					<p><strong>Schéma de la primo-vaccination</strong><br>
					1 dose Prevenar13&reg; puis 1 dose Pneumovax&reg; après au moins 8 semaines.</p>
					<p><strong>Rappel</strong><br>1 dose Pneumovax&reg; tous les 5 ans.</p> 
					<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Hépatite A
	function vaccinationHepatiteA(){
		
		global $ministereSante_vaccination, $ministereSante_vaccination_url;
		
		if ( $_POST['sexe'] === 'Homme' AND isset($_POST['HSH']) ){
			$intitule = "Vaccination hépatite A";
			$title = "Vaccination contre le VHA";
			$content = "<p>La vaccination contre l'hépatite A est recommandée pour</p>
			<ul><li>les jeunes accueillis dans les établissements et services pour l’enfance et la jeunesse handicapées
			<li>les patients atteints de mucoviscidose et/ou de pathologie hépatobiliaire susceptible d’évoluer vers une hépatopathie chronique (notamment dues au virus de l’hépatite B, de l’hépatite C ou à une consommation excessive d’alcool)
			<li>les enfants, à partir de l’âge d’un an, nés de familles dont l’un des membres (au moins) est originaire d’un pays de haute endémicité et qui sont susceptibles d’y séjourner
			<li>les hommes ayant des relations sexuelles avec des hommes (HSH).
			<li>professionnels des eaux usées, restauration collective, assistant maternel, structures pour personnes handicapées
			</ul>
			<hr>
			<p class='font-weight-bold'>Schéma vaccinal</p>
			<ul><li>À partir de 15 ans : Avaxim 160&reg; (M0M6), Havrix 1440&reg; (M0M6), Vaqta 50&reg; (M0M6)
			<li>Avant 15 ans : lire les recos
			</ul>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Hépatite B
	function vaccinationHepatiteB(){
		
		global $ministereSante_vaccination, $ministereSante_vaccination_url;
		
		if ( isset($_POST['ircmoderee']) OR isset($_POST['ircsevere']) 
				OR isset($_POST['HSH']) 
				OR isset($_POST['practitioner']) ){
			$intitule = "<strong>Vaccination hépatite B</strong>";
			$title = "Vaccination contre le VHB";
			
			if ( isset($_POST['ircmoderee']) OR isset($_POST['ircsevere']) ){
			$content = "<p>La vaccination contre l'hépatite B est recommandée dès que le DFG passe sous les <strong>45</strong> mL/min/1,73m².<br>
				Il est préférable de contrôler la sérologie avant de procéder à la primo-vaccination.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			}else if (isset($_POST['HSH'])){
				$content = "<p>La vaccination contre l'hépatite B est recommandée pour les personnes ayant des relations sexuelles avec des partenaires multiples, exposées aux IST ou ayant une IST en cours ou récente.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			}else if (isset($_POST['practitioner'])){
				$content = "<p>La vaccination contre l'hépatite B est obligatoire pour les professionnels de santé (arrêté du 6 mars 2007).</p>
				<ul><li>professions médicales et pharmaceutiques : médecin, chirurgien-dentiste, pharmacien, sage-femme
				<li>autres professions de santé : infirmier, infirmier spécialisé, masseur-kinésithérapeute, pédicure-podologue, manipulateur d’électrora-diologie médicale, aide-soignant, ambulancier, auxiliaire de puériculture, technicien en analyses biomédicales, assistant dentaire
				</ul>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			}
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// ROR
	function vaccinationROR(){
		global $ministereSante_vaccination, $ministereSante_vaccination_url;
		
		if ( $_POST['age'] <= 39 ){
			$intitule = "Statut vaccinal ROR";
			$title = "Vaccination ROR";
			$content = "<p>Toutes les personnes nées depuis 1980 doivent avoir reçu 2 doses du vaccin rougeole-oreillons-rubéole.<br>
			Compléter avec 1 ou 2 doses espacées d'au moins 2 mois selon le statut vaccinal.</p>
			<p>Le contrôle de la sérologie ROR peut-être réalisé avant la vaccination ???</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	
	// Varicelle
	function vaccinationVaricelle(){
		global $ministereSante_vaccination, $ministereSante_vaccination_url;
		
		if ($_POST['age'] >= 12 AND $_POST['age'] <= 18){
			$intitule = "Statut vaccinal varicelle";
			$title = "Vaccination contre la varicelle";
			$content = "<p>La vaccination contre la varicelle est recommandée pour tout adolescent de 12 à 18 ans n'ayant jamais contracté la maladie.</p>
			<p>Proposer également en cas de projet de grossesse, de professionnel de santé ou de la petite enfance n'ayant jamais contracté la maladie.</p>
			<p>Le contrôle de la sérologie VZV peut-être réalisé avant la vaccination.</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Zona
	function vaccinationZona(){
		global $ministereSante_vaccination, $ministereSante_vaccination_url;
		
		if ($_POST['age'] >= 65 AND $_POST['age'] <= 74){
			$intitule = "Vaccination zona";
			$title = "Vaccination contre le zona";
			$content = "<p>La vaccination contre le zona est recommandée pour toute personne âgée de <strong>65 à 74 ans</strong>, y compris chez les sujets ayant déjà présenté un ou plusieurs épisodes de zona.</p>
			<hr>
			<p>Schéma en <strong>1 seule dose</strong> (Zostavax&reg;).<br><br>
				<span class='font-italic'>Vaccin vivant atténué contre-indiqué chez les personnes immunodéprimées</span>.</p>
					<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ministereSante_vaccination_url, $ministereSante_vaccination);
			return renderRecommandation($intitule, $title, $content);
		}
	}

	
	/* CANCERS OK
	*
	*/
	
	// Aucun dépistage généralisé de cancer recommandé
	function aucunDepistageCancer(){		
		global $incaMemoDepistageCancers, $incaMemoDepistageCancers_url;
		
		if ( ($_POST['sexe'] === 'Femme' AND depistageCancerSein() === false AND depistageCancerColUterus() === false )
		  OR ($_POST['sexe'] === 'Homme' AND depistageCancerProstate() === false)
		  AND depistageCancerColorectal() === false){
			
			$intitule = "Pas de dépistage généralisé recommandé <span class='text-black-secondary'>(sauf antécédents)</span>";
			$title = "Dépistages des cancers";
			$content = "<p>Pour en savoir plus sur les dépistages recommandés, consulter la source ci-dessous (sauf pour la prostate).</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($incaMemoDepistageCancers_url, $incaMemoDepistageCancers);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage cancer du sein
	function depistageCancerSein(){
		if ( $_POST['age'] >= 50 AND $_POST['age'] <= 74 AND $_POST['sexe'] === 'Femme'){
			global $incaMemoDepistageCancers, $incaMemoDepistageCancers_url, $has_cancerSein, $has_cancerSein_url;
			$intitule = "Mammographies tous les 2 ans <span class='text-muted'>(sein)</span>";
			$title = "Dépistage généralisé du cancer du sein";
			$content = "<p>Depuis 2004, toute femme, sans surrisque de cancer du sein, âgée de <strong>50 à 74 ans</strong> devrait bénéficier de mammographies tous les 2 ans.<br>
			NB. Le diabète augmente le risque de cancer du sein</p>
			<p>". renderLinkExternal('//www.has-sante.fr/portail/upload/docs/application/pdf/2014-05/depistage_du_cancer_du_sein_chez_les_femmes_a_haut_risque_synthese_vf.pdf', 'Consulter le détail des femmes à risque élevé de cancers du sein.', false) ."</p>
			<p><strong>Taux de participation 2016 au dépistage généralisé : 50,1%.</strong></p>
			<p>Cancer à l'origine de 12.000 décès annuels, par ailleurs en baisse régulière de 1,5%/an depuis 2005.</p>
			<blockquote class='blockquote'>
				<p class='mb-0'>La plupart des indicateurs de performance, en accord avec les références européennes, attestent de la qualité du programme français, condition nécessaire à une réduction de la mortalité.</p>
				<footer class='blockquote-footer'><cite>Santé Publique France</cite></footer>
			</blockquote>
			<hr><p class='font-weight-bold'>Sources</p><ul><li>".renderLinkExternal($incaMemoDepistageCancers_url, $incaMemoDepistageCancers)."<li>".renderLinkExternal($has_cancerSein_url, $has_cancerSein)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage cancer colorectal
	function depistageCancerColorectal(){
		if ( $_POST['age'] >= 50 AND $_POST['age'] <= 74 ){
			global $has_cancerColorectal, $has_cancerColorectal_url, $incaTestImmunologique, $incaTestImmunologique_url;
			$intitule = "Test immunologique tous les 2 ans <span class='text-muted'>(colorectal)</span>";
			$title = "Dépistage du cancer colorectal";
			$content = "<p>Le dépistage du cancer colorectal concerne tout homme ou femme, âgé(e) de <strong>50 à 74 ans, à risque modéré</strong> de cancer colorectal <span class='text-muted'>(le diabète augmente le risque du cancer colorectal)</span>.</p>
			<p><span class='font-weight-bold'>NB</span>. Le test immunologique ne concerne pas les personnes à risque élevé/très élevé de CCR <span class='text-muted'>(symptômes évocateurs, antécédents personnels ou familiaux de polype/cancer ou maladie touchant le côlon ou le rectum)</span>.<br>Le suivi doit être spécialisé.</p>
			<p>Le dépistage est réalisé tous les 2 ans par un test immunologique OC Sensor&reg;.</p>
			<hr>
			<p><strong>Taux de participation 2017-2018 au dépistage généralisé : 32,1% pour 17.000 morts annuels (5x la mortalité routière).</strong></p>
			<hr><p>".renderLinkExternal('https://www.e-cancer.fr/Comprendre-prevenir-depister/Se-faire-depister/Depistage-du-cancer-colorectal/Le-depistage-en-pratique', 'Le test immunologique en pratique.', false) ."</p>			
			<hr><p class='font-weight-bold'>Sources</p><ul><li>".renderLinkExternal($has_cancerColorectal_url, $has_cancerColorectal)."<li>".renderLinkExternal($incaTestImmunologique_url, $incaTestImmunologique)."</ul>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage cancer col utérus
	function depistageCancerColUterus(){
		if($_POST['age'] >= 25 AND $_POST['age'] < 30 AND $_POST['sexe'] === 'Femme'){
			global $has_cancerColUterus, $has_cancerColUterus_url;
			$intitule = "Frottis cervico-vaginal tous les 3 ans <span class='text-black-secondary'>(col de l'utérus)</span>";
			$title = "Dépistage du cancer du col de l'utérus (CCU)";
			$content = "<p>Le frottis cervico-vaginal est recommandé à 25 ans, 26 ans, puis <strong>tous les 3 ans jusqu'à 30 ans révolus avec un examen cytologique.</strong>.<br>
			Détail des femmes à risque dans la source HAS.</p>
			<p>Après 30 ans, le test HPV haut risque est recommandé par la HAS (et remplace le test cytologique).</p>
			<p><strong>Taux de participation 2010-2013 au dépistage : 61%.</strong></p>
			<hr><p class='font-weight-bold'>Sources</p>".renderLinkExternal($has_cancerColUterus_url, $has_cancerColUterus);
			return renderRecommandation($intitule, $title, $content);
		}	else if($_POST['age'] >= 30 AND $_POST['age'] <= 65 AND $_POST['sexe'] === 'Femme'){
			global $has_cancerColUterus, $has_cancerColUterus_url;
			$intitule = "Frottis cervico-vaginal tous les 3 ans <span class='text-black-secondary'>(col de l'utérus)</span>";
			$title = "Dépistage du cancer du col de l'utérus";
			$content = "<p>Le frottis cervico-vaginal est recommandé à 25 ans, 26 ans, puis <strong>tous les 3 ans jusqu'à 65 ans révolus</strong>.<br>
			Il ne devrait être interrompu que si les 2 derniers examens sont négatifs.<br>
			Détail des femmes à risque dans la source HAS.</p>
			<p>Après 30 ans, le test HPV haut risque est recommandé par la HAS (et remplace le test cytologique).</p>
			<p><strong>Taux de participation 2010-2013 au dépistage : 61%.</strong></p>
			<hr><p class='font-weight-bold'>Sources</p>".renderLinkExternal($has_cancerColUterus_url, $has_cancerColUterus);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage cancer prostate
	function depistageCancerProstate(){
		if($_POST['age'] >= 45 AND $_POST['age'] < 85 AND $_POST['sexe'] === 'Homme'){
			global $eau_prostate, $eau_prostate_url;
			$intitule = "PSA selon rythme défini <span class='text-muted'>(prostate)</span>";
			$title = "Dépistage du cancer de la prostate";
			$content = "<p class='font-weight-bold'>Dosage du PSA pour tous les hommes à partir de 45 ans ayant une espérance de vie &ge; 10 ans.</p>
			<p>Le dépistage est répété selon le résultat :</p>
			<ul><li>&lt; 1 ng/mL : dépistage répété tous les 8 ans
			<li>2-4 ng/mL : dépistage tous les 2 à 4 ans
			<li>&ge; 4 ng/mL : adresser à l’urologue pour stratification du risque (examen, IRM, biopsies)
			</ul>
			<p>Arrêter le dépistage quand l’espérance de vie est < 10 ans.</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($eau_prostate_url, $eau_prostate);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage cancer peau
	function depistageCancerPeau(){
		global $incaMemoDepistageCancers, $incaMemoDepistageCancers_url;
		$intitule = "Dépistage des cancers de la peau des personnes à risque";
		$title = "Dépistage des cancers de la peau";
		$content = "<p>Rappel des personnes à risque :
				<ul><li>Sujet à peau claire
					<li>Tâches de rousseur
					<li>nombreux nævi (&ge; 40)
					<li>nævus congénital géant
					<li>nævus atypique (&gt; 5mm, irrégulier)
					<li>sensibilité au soleil (coups de soleil fréquents, bronze peu)
					<li>Photo-exposition solaire/UV (brûlures dans l'enfance ++)
					<li>Antécédents familiaux de cancer cutané
					<li>Antécédent personnel de mélanome
					<li>Immunodépression
					<li>Exposition professionnelle (travail en extérieur, rayonnements ionisants, soudure de métaux, sidérurgie, pesticides)
				</ul>
				<span class='font-weight-bold'>Pour ces personnes : auto-examen tous les 3 mois et consultation tous les ans chez le dermatologue</span>.</p>
				<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($incaMemoDepistageCancers_url, $incaMemoDepistageCancers);
		return renderRecommandation($intitule, $title, $content);
	}
	
	
	/* EDUCATION THERAPEUTIQUE
	*
	*/
	
	// diabete proposer suivi psychologique
	// Echelle PAID-5
	// IDF2017. Screening for depression Echelle PHQ-2. Score >= 3, risque dépression >= 75% et nécessite psychiatre
	function proposerSuiviPsychologiqueDiabete(){
		if ( isDiabetic() ){
			global $url_none;
			$intitule = "Proposer un suivi psychologique";
			$title = "Diabète et dépression";
			$content = "<p>Il est recommandé de proposer systématiquement un suivi psychologique.</p>
			<p>En France, 27% des personnes avec un diabète se déclarent dépressives.<br>
			Échelle PAID-5 (bientôt disponible).</p>
			<hr><p class='font-weight-bold'>Sources</p>". renderLinkExternal($url_none, 'Gérard R. et al. 2014. L\'amélioration du soutien et de l\'information est nécessaire
			pour les personnes atteintes d\'un diabète de type 2 non-insulino-traitées : données françaises de la seconde étude internationale Diabetes Attitudes Wishes and Needs (DAWN2)');
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// diabete proposer séances ETP
	// IDF 2017 : ETP trained educator, indice qualité NICE
	function proposerSéancesETPDiabete(){
		if ( isDiabetic() ){
			global $url_none;
			$intitule = "Proposer tous les ans la participation à des séances d'éducation thérapeutique, à la personne et sa famille";
			$title = "Diabète et ETP";
			$content = "<p>À venir</p>
			<hr><p class='font-weight-bold'>Sources</p>DAWN2 Kovacs";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// diabete proposer associations patients
	function proposerAssociationPatientsDiabete(){
		if ( $_POST['diabete'] != 'diabetenon' ){
			global $url_none;
			$intitule = "Proposer de rencontrer une association de patients";
			$title = "Fédération Française des Diabétiques";
			$content = "<p>La Fédération Française des Diabétiques est la 1<sup>re</sup> communauté de patients en France.<br>
			Elle est compétente pour aider chaque personne dans sa vie avec le diabète.</p>
			<p>". renderLinkExternal('//www.federationdesdiabetiques.org/je-contacte-mon-asso-locale','Contacter l\'association locale',false) ."</p>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	/* AUTRES
	*
	*/
	
	// Dépistage Glaucome
	function depistageGlaucome(){
		if ( $_POST['age'] >= 40 OR isset($_POST['HTA']) OR $_POST['diabete'] !== 'diabetenon'){
			global $ameli_glaucome, $ameli_glaucome_url;
			$intitule = "Dépistage opportuniste du glaucome";
			$title = "Glaucome chronique à angle ouvert";
			$content = "<p>Le glaucome doit être dépisté occasionnellement chez toutes les personnes de &gt; 40 ans.<br>
			Il doit être dépisté plus tôt en cas d'<strong>antécédents familiaux de glaucome</strong> (30% des cas sont familiaux).</p>
			<p>Les autres facteurs de risque sont : <strong>myopie, hypertension artérielle, diabète, SAOS, corticothérapie prolongée</strong>.</p>
			<p>Le glaucome est la <strong>2<sup>e</sup> cause de cécité</strong> en France derrière la DMLA et atteint 10% des &gt; 70 ans.</p>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($ameli_glaucome_url, $ameli_glaucome);
			return renderRecommandation($intitule, $title, $content);
		}
	}
	
	// Dépistage Chlamydia
	function depistageChlamydia(){
		global $has_depistageChlamydia, $has_depistageChlamydia_url;
		$title = "Dépistage du Chlamydia";
			$content = "<p>Dépister systématiquement le Chlamydia chez :</p>
			<ul><li>Femme sexuellement active de 15 à 25 ans
			<li><strong>Femme ou homme sexuellement actif à tout âge avec facteurs de risque*</strong>
			<li>Femme consultant pour IVG
			<li>Homme ayant des rapports sexuels avec des hommes (HSH)
			</ul>
			<p><strong>* Facteurs de risque</strong> : &ge; 2 partenaires dans l'année, changement de partenaire récent, autre IST diagnostiquée, antécédents d'IST, prostitution, viol.</p>
			<hr>
			<strong>Méthode de dépistage</strong>
			<ul>
				<li><strong>Homme</strong>. PCR sur 1er jet d'urines (co-détection PCR Chlam/gono dit multiplex)
				<li><strong>Femme</strong>. PCR sur auto-prélèvement vaginal (co-détection PCR Chlam/gono dit multiplex). Si spéculum : prélèvement du col
				<li>Autres sites selon les pratiques sexuelles (ano-rectal, pharyngé)
			</ul>
			<hr>
			<strong>Conduite à tenir</strong>
			<ul>
				<li>Dépistage négatif : dépistage annuel si rapports non protégés avec un nouveau partenaire
				<li>Dépistage positif : traitement et contrôle à 6 mois (tous les 3 mois pour les HSH à haut risque d’infection)
			</ul>
			<hr><p class='font-weight-bold'>Source</p>".renderLinkExternal($has_depistageChlamydia_url, $has_depistageChlamydia);
			
		if ( ($_POST['age'] >= 15 AND $_POST['age'] <= 25 AND $_POST['sexe'] === 'Femme')
			OR isset($_POST['HSH']) ){
			$intitule = "Dépistage systématique du Chlamydia";
			return renderRecommandation($intitule, $title, $content);
		} else if ($_POST['age'] <= 80 AND $_POST['age'] >= 15){
			$intitule = "Dépistage du Chlamydia <span class='text-muted'>(si facteurs de risque)</span>";
			return renderRecommandation($intitule, $title, $content);
		}
	}
?>