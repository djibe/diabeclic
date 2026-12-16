<?php

/***
	CALCULS CARDIOVASCULAIRES
***/


	// DECOMPTE DES FRCV
	
	$frcv = 0; /*démarre à 0 car pas diabétique*/
	
	if (isset($_POST['tabac'])){
		$frcv += 1;}
	if (isset($_POST['HTA'])){
		$frcv += 1;}
	if (isset($_POST['heredite'])){
		$frcv += 1;}
	if (($_POST['age'] >= 50 AND $_POST['sexe'] == 'Homme') OR ($_POST['age'] >= 60 AND $_POST['sexe'] == 'Femme')){
		$frcv += 1;}

		
	// MALADIE CARDIOVASCULAIRE
	if (isset($_POST['AOMI']) OR isset($_POST['preventionSecondaire']) OR isset($_POST['AVCrecent']) OR isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])){
		$maladieCV = 1;
	}
	
	// DEPISTAGE AOMI, voir fiche AOMI
	
			//Score prevalent
			$scorePREVALENT = 0;
			
			//Age
			if ($_POST['age'] >= 60 AND $_POST['age'] <= 64 ){
				$scorePREVALENT += 1;
			}elseif ($_POST['age'] >= 65 AND $_POST['age'] <= 69){
				$scorePREVALENT += 2;
			}elseif ($_POST['age'] >= 70 AND $_POST['age'] <= 74){
				$scorePREVALENT += 3;
			}elseif ($_POST['age'] >= 75 AND $_POST['age'] <= 79){
				$scorePREVALENT += 4;
			}elseif ($_POST['age'] >= 80 AND $_POST['age'] <= 84){
				$scorePREVALENT += 5;
			}elseif ($_POST['age'] >= 85){
				$scorePREVALENT += 6;
			}
	
			//Tabac
			if (isset($_POST['tabac']) AND !isset($_POST['tabacActif'])){
				$scorePREVALENT += 2;
			}else if (isset($_POST['tabac']) AND isset($_POST['tabacActif'])){
				$scorePREVALENT += 7;
			}
			
			//HTA
			if (isset($_POST['HTA'])){
				$scorePREVALENT += 1;
			}else if (isset($_POST['HTA']) AND $_POST['pressionArterielle'] >= 140){
				$scorePREVALENT += 3;
			}
			
	$depistageAOMI = 0;
	
	if (($_POST['age'] > 50 AND $frcv >= 1) OR $_POST['age'] >= 65){
		//Indications classiques
		$depistageAOMI = 1;
	}else if ($scorePREVALENT >= 7){
		//Indications du score PREVALENT
		$depistageAOMI = 2;
	}
	
	
	
/***
	Echelle SCORE, pays bas risque France
***/

// Echelle SCORE
	if ( $_POST['age'] >= 40 AND $_POST['age'] <= 65
		AND isset($_POST['pressionArterielle']) AND $_POST['pressionArterielle'] >= 120 AND $_POST['pressionArterielle'] <= 180
		AND isset($_POST['cholesterolTotal']) AND $_POST['cholesterolTotal'] >= 4
		AND !isset($_POST['ircmoderee']) AND !isset($_POST['ircsevere'])	
		){
		
		//tableau
		
		//0
		$arraySCOREMoins1 = array("H1T0A4P2C4", "H1T0A4P2C5", "H1T0A4P2C6", "H1T0A4P2C7", "H1T0A4P2C8",
		"H1T1A4P2C4", "H1T1A4P2C5", "H1T1A4P2C6",
		"H1T0A4P4C4", "H1T0A4P4C5", "H1T0A4P4C6", "H1T0A4P4C7", "H1T0A4P4C8",
		"H1T1A4P4C4", "H1T0A4P6C4", "H1T0A4P6C5", "H1T0A4P6C6", "H1T0A4P8C4",
		"H0T0A4P2C4", "H0T0A4P2C5", "H0T0A4P2C6", "H0T0A4P2C7", "H0T0A4P2C8", "H0T1A4P2C4", "H0T1A4P2C5", "H0T1A4P2C6", "H0T1A4P2C7", "H0T1A4P2C8",
		"H0T0A4P4C4", "H0T0A4P4C5", "H0T0A4P4C6", "H0T0A4P4C7", "H0T0A4P4C8", "H0T1A4P4C4", "H0T1A4P4C5", "H0T1A4P4C6", "H0T1A4P4C7", "H0T1A4P4C8",
		"H0T0A4P6C4", "H0T0A4P6C5", "H0T0A4P6C6", "H0T0A4P6C7", "H0T0A4P6C8", "H0T1A4P6C4", "H0T1A4P6C5", "H0T1A4P6C6", "H0T1A4P6C7", "H0T1A4P6C8",
		"H0T0A4P8C4", "H0T0A4P8C5", "H0T0A4P8C6", "H0T0A4P8C7", "H0T0A4P8C8", "H0T1A4P8C4", "H0T1A4P8C5", "H0T1A4P8C6", "H0T1A4P8C7", "H0T1A4P8C8",
		"H0T0A5P2C4", "H0T0A5P2C5", "H0T0A5P2C6", "H0T0A5P2C7", "H0T0A5P2C8", "H0T1A5P2C4", "H0T1A5P2C5", "H0T1A5P2C6",
		"H0T0A5P4C4", "H0T0A5P4C5", "H0T0A5P4C6", "H0T0A5P4C7", "H0T0A5P4C8",
		"H0T0A5P6C4", "H0T0A5P6C5",
		"H0T0A55P2C4", "H0T0A55P2C5"
		);
		
		//1%	
		$arraySCORE1 = array("H1T1A4P2C7", "H1T1A4P2C8", "H1T1A4P4C5", "H1T1A4P4C6", "H1T1A4P4C7", "H1T1A4P4C8",
		"H1T0A4P6C7", "H1T0A4P6C8", "H1T1A4P6C4", "H1T1A4P6C5", "H1T1A4P6C6", "H1T1A4P6C7", "H1T1A4P6C8",
		"H1T0A4P8C5", "H1T0A4P8C6", "H1T0A4P8C7", "H1T0A4P8C8", "H1T1A4P8C4", "H1T1A4P8C5", "H1T1A4P8C6",
		"H1T0A5P2C4", "H1T0A5P2C5", "H1T0A5P2C6", "H1T0A5P2C7", "H1T0A5P2C8", "H1T1A5P2C4", "H1T1A5P2C5",
		"H1T0A5P4C4", "H1T0A5P4C5", "H1T0A5P4C6", "H1T0A5P4C7", "H1T0A5P6C4", "H1T0A5P6C5",
		"H1T0A55P2C4", "H1T0A55P2C5", "H1T0A55P2C6", "H1T0A55P2C4",
		"H0T1A5P2C7", "H0T1A5P2C8",
		"H0T1A5P4C4", "H0T1A5P4C5", "H0T1A5P4C6", "H0T1A5P4C7", "H0T1A5P4C8",
		"H0T0A5P6C6", "H0T0A5P6C7", "H0T0A5P6C8", "H0T1A5P6C4", "H0T1A5P6C5", "H0T1A5P6C6", "H0T1A5P6C7", "H0T1A5P6C8",
		"H0T0A5P8C4", "H0T0A5P8C5", "H0T0A5P8C6", "H0T0A5P8C7", "H0T0A5P8C8", "H0T1A5P8C4", "H0T1A5P8C5",
		"H0T0A55P2C6", "H0T0A55P2C7", "H0T0A55P2C8", "H0T1A55P2C4", "H0T1A55P2C5", "H0T1A55P2C6", "H0T1A55P2C7", "H0T1A55P2C8",
		"H0T0A55P4C4", "H0T0A55P4C5", "H0T0A55P4C6", "H0T0A55P4C7", "H0T0A55P4C8", "H0T1A55P4C4", "H0T1A55P4C5", "H0T1A55P4C6",
		"H0T0A55P6C4", "H0T0A55P6C5", "H0T0A55P6C6", "H0T0A55P6C7", "H0T0A55P6C8", "H0T0A55P8C4", "H0T0A55P8C5",
		"H0T0A6P2C4", "H0T0A6P2C5", "H0T0A6P2C6", "H0T0A6P2C7", "H0T0A6P2C8", "H0T1A6P2C4",
		"H0T0A6P4C4", "H0T0A6P4C5", "H0T0A6P4C6", "H0T0A65P2C4", "H0T0A65P2C5"
		);
		
		//2%		
		$arraySCORE2 = array("H1T1A4P8C7", "H1T1A4P8C8",
		"H1T1A5P2C6", "H1T1A5P2C7", "H1T1A5P2C8", "H1T0A5P4C8", "H1T1A5P4C4", "H1T1A5P4C5", "H1T1A5P4C6",
		"H1T0A5P6C6", "H1T0A5P6C7", "H1T0A5P6C8", "H1T1A5P6C4",
		"H1T0A5P8C4", "H1T0A5P8C5",
		"H1T0A55P2C7", "H1T0A55P2C8", "H1T1A55P2C4", "H1T1A55P2C5",
		"H1T0A55P4C5", "H1T0A55P4C6", "H1T0A55P4C7", "H1T0A55P6C4", "H1T0A55P6C5",
		"H1T0A6P2C4", "H1T0A6P2C5", "H1T0A6P2C6", "H1T0A6P4C4", "H1T0A65P2C4",
		"H0T1A5P8C6", "H0T1A5P8C7", "H0T1A5P8C8",
		"H0T1A55P4C7", "H0T1A55P4C8", "H0T1A55P6C4", "H0T1A55P6C5", "H0T1A55P6C6",
		"H0T0A55P8C6", "H0T0A55P8C7", "H0T0A55P8C8",
		"H0T1A6P2C5", "H0T1A6P2C6", "H0T1A6P2C7", "H0T0A6P4C7", "H0T0A6P4C8", "H0T1A6P4C4", "H0T1A6P4C5",
		"H0T0A6P6C4", "H0T0A6P6C5", "H0T0A6P6C6", "H0T0A6P6C7",
		"H0T0A65P2C6", "H0T0A65P2C7", "H0T0A65P2C8", "H0T0A65P4C4", "H0T0A65P4C5", "H0T0A65P4C6"
		);
		
		//3-4%		
		$arraySCORE34 = array("H1T1A5P4C7", "H1T1A5P4C8", "H1T1A5P6C5", "H1T1A5P6C6", "H1T1A5P6C7",
		"H1T0A5P8C6", "H1T0A5P8C7", "H1T0A5P8C8", "H1T1A5P8C4", "H1T1A5P8C5",
		"H1T1A55P2C6", "H1T1A55P2C7", "H1T1A55P2C8", "H1T0A55P4C8", "H1T1A55P4C4", "H1T1A55P4C5", "H1T1A55P4C6",
		"H1T0A55P6C6", "H1T0A55P6C7", "H1T0A55P6C8", "H1T1A55P6C4",
		"H1T0A55P8C4", "H1T0A55P8C5", "H1T0A55P8C6",
		"H1T0A6P2C7", "H1T0A6P2C8", "H1T1A6P2C4", "H1T1A6P2C5", "H1T1A6P2C6",
		"H1T0A6P4C5", "H1T0A6P4C6", "H1T0A6P4C7", "H1T0A6P4C8", "H1T0A6P6C4", "H1T0A6P6C5",
		"H1T0A65P2C5", "H1T0A65P2C6", "H1T0A65P2C7", "H1T0A65P4C4", "H1T0A65P4C5",
		"H0T1A55P6C7", "H0T1A55P6C8",
		"H0T1A55P8C4", "H0T1A55P8C5", "H0T1A55P8C6", "H0T1A55P8C7", "H0T1A55P8C8",
		"H0T1A6P2C8", "H0T1A6P4C6", "H0T1A6P4C7", "H0T1A6P4C8",
		"H0T0A6P6C8", "H0T1A6P6C4", "H0T1A6P6C5", "H0T1A6P6C6",
		"H0T0A6P8C4", "H0T0A6P8C5", "H0T0A6P8C6", "H0T0A6P8C7", "H0T0A6P8C8",
		"H0T1A65P2C4", "H0T1A65P2C5", "H0T1A65P2C6", "H0T1A65P2C7", "H0T1A65P2C8",
		"H0T0A65P4C7", "H0T0A65P4C8", "H0T1A65P4C4", "H0T1A65P4C5",
		"H0T0A65P6C4", "H0T0A65P6C5", "H0T0A65P6C6", "H0T0A65P6C7", "H0T0A65P8C4"
		);
		
		//5-9%		
		$arraySCORE59 = array("H1T1A5P6C8", "H1T1A5P8C6", "H1T1A5P8C7", "H1T1A5P8C8",
		"H1T1A55P4C7", "H1T1A55P4C8", "H1T1A55P6C5", "H1T1A55P6C6", "H1T1A55P6C7", "H1T1A55P6C8",
		"H1T0A55P8C7", "H1T0A55P8C8", "H1T1A55P8C4", "H1T1A55P8C5", "H1T1A55P8C6",
		"H1T1A6P2C7", "H1T1A6P2C8",
		"H1T1A6P4C4", "H1T1A6P4C5", "H1T1A6P4C6", "H1T1A6P4C7", "H1T1A6P4C8",
		"H1T0A6P6C6", "H1T0A6P6C7", "H1T0A6P6C8", "H1T1A6P6C4", "H1T1A6P6C5", "H1T1A6P6C6",
		"H1T0A6P8C4", "H1T0A6P8C5", "H1T0A6P8C6", "H1T0A6P8C7", "H1T0A6P8C8",
		"H1T0A65P2C8", "H1T1A65P2C4", "H1T1A65P2C5", "H1T1A65P2C6", "H1T1A65P2C7", "H1T1A65P2C8",
		"H1T0A65P4C6", "H1T0A65P4C7", "H1T0A65P4C8", "H1T1A65P4C4", "H1T1A65P4C5", "H1T1A65P4C6",
		"H1T0A65P6C4", "H1T0A65P6C5", "H1T0A65P6C6", "H1T0A65P6C7", "H1T0A65P8C4", "H1T0A65P8C5",
		"H0T1A6P6C7", "H0T1A6P6C8", "H0T1A6P8C4", "H0T1A6P8C5", "H0T1A6P8C6", "H0T1A6P8C7", "H0T1A6P8C8",
		"H0T1A65P4C6", "H0T1A65P4C7", "H0T1A65P4C8", "H0T0A65P6C8", "H0T1A65P6C4", "H0T1A65P6C5", "H0T1A65P6C6", "H0T1A65P6C7",
		"H0T0A65P8C5", "H0T0A65P8C6", "H0T0A65P8C7", "H0T0A65P8C8", "H0T1A65P8C4", "H0T1A65P8C5"
		);
		
		//10-14%	
		$arraySCORE1014 = array("H1T1A55P8C7", "H1T1A55P8C8",
		"H1T1A6P6C7", "H1T1A6P6C8", "H1T1A6P8C4", "H1T1A6P8C5", "H1T1A6P8C6",
		"H1T1A65P4C7", "H1T1A65P4C8", "H1T0A65P6C8", "H1T1A65P6C4", "H1T1A65P6C5", "H1T1A65P6C6",
		"H1T0A65P8C6", "H1T0A65P8C7", "H1T0A65P8C8",
		"H0T1A65P6C8", "H0T1A65P8C6", "H0T1A65P8C7", "H0T1A65P8C8"
		);
		
		//>= 15%		
		$arraySCORE15 = array("H1T1A6P8C7", "H1T1A6P8C8", "H1T1A65P6C7", "H1T1A65P6C8",
		"H1T1A65P8C4", "H1T1A65P8C5", "H1T1A65P8C6", "H1T1A65P8C7", "H1T1A65P8C8"
		);
	
	//Génération du code SCORE, pour rechercher dans les tableaux
		if ($_POST['sexe'] == 'Homme'){
			$sexeSCORE = 'H1';
		}else{
			$sexeSCORE = 'H0';
		}
		
		if (isset($_POST['tabac'])){
			$tabacSCORE = 'T1';
		}else{
			$tabacSCORE = 'T0';
		}
		
		if ($_POST['age'] >= 40 AND $_POST['age'] < 50){
			$ageSCORE = 'A4';
		}else if ($_POST['age'] >= 50 AND $_POST['age'] < 55){
			$ageSCORE = 'A5';
		}else if ($_POST['age'] >= 55 AND $_POST['age'] < 60){
			$ageSCORE = 'A55';
		}else if ($_POST['age'] >= 60 AND $_POST['age'] < 65){
			$ageSCORE = 'A6';
		}else if ($_POST['age'] == 65){
			$ageSCORE = 'A65';
		}
		
		if ($_POST['pressionArterielle'] >= 120 AND $_POST['pressionArterielle'] < 140){
			$pressionSCORE = 'P2';
		}else if ($_POST['pressionArterielle'] >= 140 AND $_POST['pressionArterielle'] < 160){
			$pressionSCORE = 'P4';
		}else if ($_POST['pressionArterielle'] >= 160 AND $_POST['pressionArterielle'] < 180){
			$pressionSCORE = 'P6';
		}else if ($_POST['pressionArterielle'] >= 180 ){
			$pressionSCORE = 'P8';
		}
		
		if ($_POST['cholesterolTotal'] >= 4 AND $_POST['cholesterolTotal'] < 5){
			$cholesterolSCORE = 'C4';
		}else if ($_POST['cholesterolTotal'] >= 5 AND $_POST['cholesterolTotal'] < 6){
			$cholesterolSCORE = 'C5';
		}else if ($_POST['cholesterolTotal'] >= 6 AND $_POST['cholesterolTotal'] < 7){
			$cholesterolSCORE = 'C6';
		}else if ($_POST['cholesterolTotal'] >= 7 AND $_POST['cholesterolTotal'] < 8){
			$cholesterolSCORE = 'C7';
		}else if ($_POST['cholesterolTotal'] >= 8){
			$cholesterolSCORE = 'C8';
		}
	
		//code SCORE final permettant de rechercher dans le tableau de l'échelle SCORE
		$scoreSCORE = $sexeSCORE.$tabacSCORE.$ageSCORE.$pressionSCORE.$cholesterolSCORE;
		
	// Recherche dans les tableaux de la valeur correspondante
		if (in_array($scoreSCORE, $arraySCOREMoins1)) {
			$SCORE = 0.5;
			$risqueSCORE = '<span class="label label-success">&lt; 1%</span> à 10 ans';
		}else if (in_array($scoreSCORE, $arraySCORE1)) {
			$SCORE = 1;
			$risqueSCORE = '<span class="label f-vert">1%</span> à 10 ans';
		}else if (in_array($scoreSCORE, $arraySCORE2)) {
			$SCORE = 2;
			$risqueSCORE = '<span class="lead label f-jaune">2%</span> à 10 ans';
		}else if (in_array($scoreSCORE, $arraySCORE34)) {
			$SCORE = 3;
			$risqueSCORE = '<span class="label f-orange">3 à 4%</span> à 10 ans';
		}else if (in_array($scoreSCORE, $arraySCORE59)) {
			$SCORE = 5;
			$risqueSCORE = '<span class="label f-rouge">5 à 9%</span> à 10 ans';
		}else if (in_array($scoreSCORE, $arraySCORE1014)) {
			$SCORE = 10;
			$risqueSCORE = '<span class="label f-1014">10 à 14%</span> à 10 ans';
		}else if (in_array($scoreSCORE, $arraySCORE15)) {
			$SCORE = 15;
			$risqueSCORE = 'plus de <span class="label f-15">15%</span> à 10 ans';
		}
		
	}else if (isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])){
	//Conditions où le risque SCORE ne peut être calculé (manque diabète et HCT familiale)
	// IRC
		$SCORE = 'undefined';
		$risqueSCORE = 'Le risque SCORE ne peut être calculé en cas d\'insuffisance rénale chronique';
		
	}else if ($_POST['pressionArterielle'] > 180){
	// PA >= 180/110
		$SCORE = 'undefined';
		$risqueSCORE = 'Le risque SCORE ne peut être calculé en cas d\'hypertension &ge; 180/110 mmHg';
		
	}else {
	// Age
		$SCORE = 'undefined';
		$risqueSCORE = 'Le risque SCORE ne peut être calculé avant 40 ans et après 65 ans';
	}
	
/***
	RISQUE CARDIOVASCULAIRE
***/
	//Risque très élevé
	if (isset($_POST['ircsevere'])){
		$risqueCV = '<span class="label f-1014">très élevé</span>';
		$risqueCVExplication = 'Insuffisance rénale chronique = très haut risque cardiovasculaire';
		$rcv = "treseleve";	
	}else if (isset($maladieCV)){
		$risqueCV = '<span class="label f-1014">très élevé</span>';
		$risqueCVExplication = 'Maladie cardiovasculaire documentée, la personne bénéficie désormais de soins de prévention secondaire';
		$rcv = "treseleve";
	}else if ($SCORE >= 10){
		$risqueCV = '<span class="label f-1014">très élevé</span>';
		$risqueCVExplication = 'Le risque cardiovasculaire à 10 ans (échelle SCORE) est &ge; à 10%.';
		$rcv = "treseleve";
		
	}else if ($SCORE >= 5 AND $SCORE < 10){
	//risque élevé
		$risqueCV = '<span class="label f-rouge">élevé</span>';
		$risqueCVExplication = 'Le risque cardiovasculaire à 10 ans (échelle SCORE) est de 5% &le; SCORE &lt; 10%';
		$rcv = "eleve";
	}else if (isset($_POST['$ircmoderee'])){
		$risqueCV = '<span class="label f-rouge">élevé</span>';
		$risqueCVExplication = 'Insuffisance rénale modérée, le risque cardiovasculaire est donc élevé';
		$rcv = "eleve";
	}else if ($_POST['pressionArterielle'] >= 180){
		$risqueCV = '<span class="label f-rouge">élevé</span>';
		$risqueCVExplication = 'Une pression artérielle &ge;  180/110 mmHg est à l\'origine d\'un risque cardiovasculaire élevé';
		$rcv = "eleve";
		
	}else if ($SCORE >= 1 AND $SCORE < 5){
	//risque modere
		$risqueCV = '<span class="label f-orange">modéré</span>';
		$risqueCVExplication = 'Le risque cardiovasculaire est modéré du fait d\'un risque SCORE calculé 1% &le; SCORE &lt; 5%.';
		$rcv = "modere";
		
	}else if ($SCORE < 1 ){
	//risque faible
		$risqueCV = '<span class="label f-vert">faible</span>';
		$risqueCVExplication = 'Le risque cardiovasculaire est faible du fait d\'un risque SCORE calculé &lt; 1%.';
		$rcv = "faible";
	}
	
/***
	Objectifs de LDL, HAS février 2017 dyslipidémies
***/
	switch ($rcv) {
    case 'faible':
        $objectifLDL = "&lt; 1,9 g/L";
        break;
    case 'modere':
        $objectifLDL = "&lt; 1,3 g/L";
        break;
	case 'eleve':
        $objectifLDL = "&lt; 1 g/L";
        break;
	case 'treseleve':
        $objectifLDL = "&lt; 0,7 g/L";
        break;
	}
	

/***
	Extras
***/
	
	// Score diabète DESIR
	// de 30 à 64 ans
	if ( isset($_POST['tourTaille']) AND $_POST['age'] >= 30 AND  $_POST['age'] <= 64 ){
		$scoreDESIR = 0;
		
		switch($_POST['tourTaille']){
			case 0:
				break;
			case 1:
				$scoreDESIR += 1;
				break;
			case 2:
				$scoreDESIR += 2;
				break;
			case 3:
				$scoreDESIR += 3;
				break;
		}
		
		if(isset($_POST['HTA'])){
			$scoreDESIR += 1;
		}
		
		if ($_POST['sexe'] == 'Homme'){
			if(isset($_POST['tabac'])){
				$scoreDESIR += 1;
			}
			
			// Risque DESIR à 9 ans
			if ($scoreDESIR >= 5){
				$risqueDESIR = '<span class=" label f-rouge">&ge; 30%</span>';
				
			}else if ($scoreDESIR > 3){
				$risqueDESIR = '<span class=" label f-orange">21%</span>';
			}
			
		}else if ($_POST['sexe'] == 'Femme'){
			if(isset($_POST['ATCDfamilialDiabete'])){
				$scoreDESIR += 1;
			}
			
			// Risque DESIR à 9 ans
			if ($scoreDESIR >= 5){
				$risqueDESIR = '&ge; 30%';
				
			}else if ($scoreDESIR > 3){
				$risqueDESIR = '15%';
			}
		}
	}

/* Sources biblio
 *
 *
 */
?>



<!--Général-->
<div class="col-12 col-md-6 col-xl-4 col-xl-offset-1">
	<div class="card">
		<div class="card-icon f-violet">
			<span class="fa fa-4x fa-line-chart"></span>
		</div>
		<div class="card-info">
			<h3 class="text-center">Objectifs thérapeutiques</h3>
			<ul>
				<li><?php if ($SCORE == 'undefined'){
					echo $risqueSCORE;
				}else{
					echo 'Risque cardiovasculaire <strong>SCORE</strong> de '.$risqueSCORE.',<br>
				soit un <strong>risque cardiovasculaire</strong> '.$risqueCV.'.';
				}
				?></li>
				
				<li>Objectif de <strong>LDL <?php echo $objectifLDL;?></strong></li>
				
				<?php if (isset($risqueDESIR)){echo '<li>Risque de diabète à 9 ans : <strong>'.$risqueDESIR.'</strong></li>';}?>
				
			</ul>
		</div>
	</div>
</div>


<div class="col-12 col-md-6 col-xl-4 col-xl-offset-1">
	<div class="card">
		<div class="card-icon f-rouge">
			<span class="fa fa-4x fa-heartbeat"></span>
		</div>
		<div class="card-info">
			<h3 class="text-center">Prévention cardiovasculaire</h3>
			<ul>
			<?php
				// TABAC
				if(isset($_POST['tabac'])){	
					echo '<li><strong>Arrêt du tabac</strong>. <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Sevrage tabagique" data-content="Le sevrage tabagique est recommandé à tout âge et pour tout le monde, les facteurs de risque cardiovasculaire se multipliant.<br>Les substituts nicotiniques sont remboursés à hauteur de 150€/an lorsqu\'ils sont prescrits sur une ordonnance dédiée.<br>Recommander l\'appli Tabac info service ou le 3989.<br><hr><strong>Autres sources :</strong><br><ul><li><a href=\'//www.ameli.fr/professionnels-de-sante/chirurgiens-dentistes/exercer-au-quotidien/la-prescription-de-substituts-nicotiniques.php\' target=\'_blank\' rel=\'nofollow\'>Ameli. Octobre 2016. Les substituts nicotiniques</a></li><li><a href=\'//www.ameli.fr/fileadmin/user_upload/documents/substituts_nicotinique_2017_02_03.pdf\' target=\'_blank\' rel=\'nofollow\'>Ameli. Février 2017. Substituts nicotiniques pris en charge</a></li><li><a href=\'//www.tabac-info-service.fr/\' target=\'_blank\' rel=\'nofollow\'>Tabac-info-service</a></li></ul>">En savoir +</a></li>';
				}

				// HYPERTENSION ARTERIELLE
				if(isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])){
					//automesure 125/75 ou 125/80 (SFD 2011) ?
					echo '<li><strong>Objectif tensionnel &lt; 130/80 mmHg</strong> + surveillance par automesure trimestrielle (cible &lt; 125/75 mmHg). <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Cibles spécifiques d\'HTA" data-content="En cas d\'insuffisance rénale chronique, l\'objectif de néphroprotection est de maintenir la pression artérielle entre 120 et 130/80&nbsp;mmHg.<br>Il existe une corrélation étroite entre le mauvais contrôle tensionnel et la dégradation de la fonction rénale bien documentée dans le diabète de type 1 et 2.<br>
					Idem en cas de rétinopathie diabétique.<br><hr><strong>Sources :</strong><br>
					<ul>
						<li><a href=\'https://www.has-sante.fr/portail/upload/docs/application/pdf/2012-04/guide_parcours_de_soins_mrc_web.pdf\' target=\'_blank\' rel=\'nofollow\'>HAS. Février 2012. Maladie rénale chronique de l\'adulte</a></li>
						<li><a href=\'//www.sfdiabete.org/sites/sfd.prod/files/files/ressources/dm_2011_ref_rein_dt2.pdf\' target=\'_blank\' rel=\'nofollow\'>Bonnet F et al. Expert consensus on management of diabetic patients with impairment of renal function. Diabetes Metab 2011(Suppl 2);37:S1-S25. doi: 10.1016/S1262-3636(11)70961-2</a></li>
						<li><a href=\'//www.sfdiabete.org/sites/sfd.prod/files/files/ressources/referentiel_complications_oculaires_sfd_sfo_mmm.pdf\' target=\'_blank\' rel=\'nofollow\'>Massin P, Feldman-Billard S. Référentiel pour le dépistage et la surveillance des complications oculaires du patient diabétique. Validé par la Société Francophone du Diabète (SFD) et par la Société Française d’Ophtalmologie (SFO). Médecine Mal Métaboliques. décembre 2016;10(8):774-84.</a></li>
					</ul>">En savoir +</a></li>';
							
				}else if(($_POST['age']) < 75){
					echo '<li><strong>Objectif tensionnel &lt;&nbsp;140/90&nbsp;mmHg</strong> et surveillance par automesure tensionnelle trimestrielle. 
					<a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="HTA" data-content="Sauf facteurs de risques particuliers, on préfère maintenant un objectif de 140/90 pour tous (&lt;&nbsp;135/85 mmHg en automesure tensionnelle).<br>Un message unique est plus simple à faire passer, d\'autant plus que 80% des diabétiques ne sont pas à l\'objectif.<br><hr><strong>Sources :</strong><br><a href=\'//www.has-sante.fr/portail/jcms/c_2059286/fr/prise-en-charge-de-l-hypertension-arterielle-de-l-adulte\' target=\'_blank\' rel=\'nofollow\'>HAS. Septembre 2016. Prise en charge de l\'hypertension artérielle de l\'adulte</a>">En savoir +</a></li>';	
				}else{
					echo '<li><strong>Traiter une hypertension si tension &ge; 160/90 mmHg.<br>Objectif tensionnel : PAS &lt; 150 mmHg</strong> sans hypotension orthostatique et surveillance par auto-mesure tensionnelle trimestrielle</li>';
				}
				
				if (($_POST['age']) >= 80){
					echo '<li>Maximum 3 antihypertenseurs après 80 ans</li>';
				}
				
				
				// AOMI
				if (!isset($_POST['AOMI'])) {
					if ($depistageAOMI = 1){
						echo '<li>Dépistage de l\'AOMI (Indications)</li>';
					}else if ($depistageAOMI = 2){
						echo '<li>Dépistage de l\'AOMI (PREVALENT)</li>';
					}
				}
				
			?>
			</ul>
		</div>
	</div>
</div>
<div class="visible-lg clearfix"></div>


<!--VACCINATIONS OK-->
<div class="col-12 col-md-6 col-xl-4">
	<div class="card">
		<div class="card-icon f-vert-clair">
			<span class="fa fa-4x fa-plus-square"></span>
		</div>
		<div class="card-info">
			<h3 class="text-center">Vaccinations</h3>
			<ul>
			<?php
				//Grippe
				echo '<li>Vaccination antigrippale annuelle. <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Vaccination antigrippale" data-content="La vaccination contre la grippe est recommandée tous les ans en cas de diabète.<br><hr><strong>Source :</strong><br><a href=\'https://www.mesvaccins.net/textes/calendrier_vaccinations_2017.pdf\' target=\'_blank\' rel=\'nofollow\'>Ministère de la Santé. Avril 2017. Calendrier des vaccinations et recommandations vaccinales 2017</a>">En savoir +</a></li>';
							
				//DTCP
				if ($_POST['age'] >= 18 AND $_POST['age'] < 65){
					echo '<li>Rappel dTcaPolio tous les 20 ans. <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Dipht-Tétanos-Coqu-Polio" data-content="Le rappel du tétracoque est à réaliser tous les 20 ans à partir de 25 ans (BoostrixTetra&reg;, Repevax&reg;)<br><hr><strong>Source :</strong><br><a href=\'https://www.mesvaccins.net/textes/calendrier_vaccinations_2017.pdf\' target=\'_blank\' rel=\'nofollow\'>Ministère de la Santé. Avril 2017. Calendrier des vaccinations et recommandations vaccinales 2017</a>">En savoir +</a></li>';
				}elseif ($_POST['age'] >= 65){
					echo '<li>Rappel dTcaPolio tous les 10 ans. <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Dipht-Tétanos-Coqu-Polio" data-content="Le rappel du tétracoque est à réaliser tous les 10 ans à partir de 65 ans si la personne est en contact avec des nourrissons (BoostrixTetra&reg;, Repevax&reg;). Sinon, dTPolio seul (Revaxis&reg;).<br><hr><strong>Source :</strong><br><a href=\'https://www.mesvaccins.net/textes/calendrier_vaccinations_2017.pdf\' target=\'_blank\' rel=\'nofollow\'>Ministère de la Santé. Avril 2017. Calendrier des vaccinations et recommandations vaccinales 2017</a>">En savoir +</a></li>';
				}
							
				//Pneumocoque
				echo '<li>Vaccination contre le pneumocoque. <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Vaccination anti-pneumococcique" data-content="La vaccination contre le pneumocoque est recommandée dès lors que le contrôle glycémique nécessite des traitements.<br>
				<strong>Schéma de la primo-vaccination</strong> : 1 dose Prevenar13&reg; puis 1 dose Pneumovax&reg; 8 semaines après.<br>
				<strong>Rappel</strong> : 1 dose Pneumovax&reg; tous les 5 ans.<br> 
				Egalement recommandé chez l\'insuffisant rénal, cardiaque, hépatique ou BPCO.<br><hr><strong>Source :</strong><br><a href=\'https://www.mesvaccins.net/textes/calendrier_vaccinations_2017.pdf\' target=\'_blank\' rel=\'nofollow\'>Ministère de la Santé. Avril 2017. Calendrier des vaccinations et recommandations vaccinales 2017</a>">En savoir +</a></li>';
							
				//Zona si > 65 ans
				if ($_POST['age'] >= 65 AND $_POST['age'] <= 75){
					echo '<li>Vaccination contre le zona. <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Vaccination contre le zona" data-content="La vaccination contre le zona est recommandée pour toute personne âgée de <strong>65 à 74 ans</strong>.<br>Schéma en <strong>1 seule dose</strong> (Zostavax&reg;).<br>Vaccin vivant atténué contre-indiqué chez les personnes immunodéprimées.<br><hr><strong>Source :</strong><br><a href=\'//www.hcsp.fr/Explore.cgi/Telecharger?NomFichier=hcspa20131025_vaccadultzonazostavax.pdf\' target=\'_blank\' rel=\'nofollow\'>HCSP. Octobre 2013. Vaccination des adultes contre le zona avec le vaccin Zostavax</a>">En savoir +</a></li>';
				}
							
				//Hépatite B si IRC
				if (isset($_POST['ircmoderee']) OR isset($_POST['ircsevere'])){
					echo '<li>Vaccination contre l\'hépatite B. <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Vaccination contre le VHB" data-content="La vaccination contre l\'hépatite B est recommandée dès que le DFG passe sous les <strong>45 mL/min/1,73m²</strong>.<br>Il est préférable de contrôler la sérologie avant de procéder à la primo-vaccination.<br>Schéma en <strong>3 injections</strong> (HBVAXPRO 10&reg; ou ENGERIX B20&reg;).<br><hr><strong>Source :</strong><br><a href=\'https://www.mesvaccins.net/textes/calendrier_vaccinations_2017.pdf\' target=\'_blank\' rel=\'nofollow\'>Ministère de la Santé. Avril 2017. Calendrier des vaccinations et recommandations vaccinales 2017</a>">En savoir +</a></li>';
				}
			?>
			</ul>
		</div>
	</div>
</div>



<!--CANCERS OK-->
<div class="col-12 col-md-6 col-xl-4">
	<div class="card">
		<div class="card-icon f-gris-fonce">
			<span class="fa fa-4x fa-h-square"></span>
		</div>
		<div class="card-info">
			<h3 class="text-center">Dépistage des cancers</h3>
			<ul>
			<?php
				if ($_POST['age'] < 25 OR $_POST['age'] >= 75 OR ($_POST['age'] < 50 AND $_POST['sexe'] == 'Homme')){
					echo '<li>Pas de dépistage généralisé recommandé (sauf risque familial). <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Dépistages des cancers" data-content="En savoir plus sur les dépistages recommandés, voir la source.<br><hr><strong>Source :</strong><br><a href=\'//www.e-cancer.fr/content/download/149154/1874429/file/Memo-depistages-cancers-recommandes_2016.pdf\' target=\'_blank\' rel=\'nofollow\'>InCa. Mai 2016. Mémo dépistage des cancers : recommandations et conduites à tenir - 2016</a>">En savoir +</a></li>';
				}
				if($_POST['age'] >= 50 AND $_POST['age'] <= 74 AND $_POST['sexe'] == 'Femme'){
					echo '<li>Mammographies tous les 2 ans (Sein). <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Dépistage généralisé du cancer du sein" data-content="Toute femme, non à risque élevé de cancer du sein, âgée de <strong>50 à 74 ans</strong> devrait bénéficier de mammographies tous les 2 ans. D\'autant plus que le diabète augmente le risque de cancer du sein.<br>Voir ci-dessous pour les femmes à risque élevé.<br>Taux de participation 2015 : 51,5%.<br><hr><strong>Sources :</strong><br><ul><li><a href=\'//www.has-sante.fr/portail/upload/docs/application/pdf/2015-04/refces_k_du_sein_vf.pdf\' target=\'_blank\' rel=\'nofollow\'>HAS. Février 2015. Dépistage et prévention du cancer du sein</a></li><li><a href=\'//www.has-sante.fr/portail/jcms/c_1741403/fr/synthese-depistage-du-cancer-du-sein-chez-les-femmes-a-haut-risque\' target=\'_blank\' rel=\'nofollow\'>HAS. Mars 2014. Dépistage du cancer du sein en France : identification des femmes à haut risque et modalités de dépistage</a></li></ul>">En savoir +</a></li>';
				}
				if($_POST['age'] >= 50 AND $_POST['age'] <= 74){
					echo '<li>Test immunologique tous les 2 ans (Colorectal). <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Dépistage du cancer colorectal" data-content="- Le dépistage du cancer colorectal concerne tout homme ou femme, âgé(e) de <strong>50 à 74</strong> ans, à risque modéré de cancer colorectal. D\'autant plus que le diabète augmente le risque du cancer colorectal.<br>- Il est réalisé tous les 2 ans par un test immunologique OC Sensor&reg;.<br>- Lire la source p. 37 pour déterminer les personnes à risque élevé de cancer colorectal.<br>- Taux de participation 2013-2014 : 29,8.%<br><hr><strong>Sources :</strong><br><ul><li><a href=\'//www.has-sante.fr/portail/jcms/c_1637246/fr/actualisation-du-referentiel-de-pratiques-de-l-examen-periodique-de-sante-eps-depistage-et-prevention-du-cancer-colorectal\' target=\'_blank\' rel=\'nofollow\'>HAS. Juin 2013. Dépistage et prévention du cancer colorectal</a></li><li><a href=\'//www.e-cancer.fr/ressources/diaporama_cancer_colorectal/index.html\' target=\'_blank\' rel=\'nofollow\'>InCa. Août 2015. Diaporama de formation sur le passage au test immunologique</a></li></ul>">En savoir +</a></li>';
				}
				if($_POST['age'] >= 25 AND $_POST['age'] < 66 AND $_POST['sexe'] == 'Femme'){
					echo '<li>Frottis cervico-vaginal tous les 3 ans (Col de l\'utérus). <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Dépistage du cancer du col de l\'utérus" data-content="Le frottis cervico-vaginal est recommandé à 25 ans, 26 ans, puis <strong>tous les 3 ans jusqu\'à 65 ans révolus</strong>.<br>Il ne devrait être interrompu que si les 2 derniers examens sont négatifs.<br>Voir les femmes à risque dans le document ci-dessous.<br>Taux de participation 2010-2013&nbsp;: 61%.<br><hr><strong>Source :</strong><br><a href=\'//www.has-sante.fr/portail/upload/docs/application/pdf/2013-08/referentieleps_format2clic_kc_col_uterus_2013-30-08__vf_mel.pdf\' target=\'_blank\' rel=\'nofollow\'>HAS. Juin 2013. Dépistage et prévention du cancer du col de l\'utérus</a>">En savoir +</a></li>';
				}
				if($_POST['age'] >= 50 AND $_POST['age'] < 75 AND $_POST['sexe'] == 'Homme'){
					echo '<li>Le dépistage systématique du cancer de la prostate par PSA n\'est recommandé par aucune autorité sanitaire. <a class="btn btn-link" href="#" data-toggle="popover" data-trigger="focus" data-placement="top" title="Dépistage du cancer de la prostate" data-content="Lire absolument ce que dit l\'InCa dans la Source.<br>Brochure à destination des patients pour les éclairer : <a href=\'//www.e-cancer.fr/content/download/145120/1813975/file/Depistage-cancer-prostate-s-informer-avant-de-decider_2016.pdf\' target=\'_blank\' rel=\'nofollow\'>disponible ici</a> <br><hr><strong>Source :</strong><br><a href=\'//www.e-cancer.fr/content/download/149154/1874429/file/Memo-depistages-cancers-recommandes_2016.pdf\' target=\'_blank\' rel=\'nofollow\'>InCa. Mai 2016. Mémo dépistage des cancers : recommandations et conduites à tenir - 2016</a>">En savoir +</a></li>';
				}
			?>
			</ul>
		</div>
	</div>
</div>




<!--MISES A JOUR-->
<div class="col-12 col-md-6 col-xl-4 hidden-print">
	<div class="card">
		<div class="card-icon palette palette-midnight-blue">
			<span class="fa fa-4x fa-newspaper-o"></span>
		</div>
		<div class="card-info">
			<h3 class="text-center">Mises à jour</h3>
			<div class="form-group">
			  <textarea readonly class="form-control" rows="5" id="comment">
- 22/07/2017. Échelle SCORE, risque cardiovasculaire HAS, cancers, vaccins, AAA</textarea>
			</div>
		</div>
	</div>
</div>





<!-- IMPRIMER -->				
<div class="hidden-xs col-md-12 hidden-print">
	<div class="card">
		<div class="card-info text-center">
			<button type="submit" onclick="javascript:window.print()" class="btn btn-primary btn-lg shadow-hvr ripple">
				<i class="fa fa-print fa-lg" aria-hidden="true"></i>&nbsp;&nbsp; Imprimer
			</button>
		</div>
	</div>
</div>