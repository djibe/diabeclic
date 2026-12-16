<?php

/* CALCULS CARDIOVASCULAIRES
 *
 */
 
// DECOMPTE DES FRCV
	$frcv = 0;
	if ( isDiabetic() ){
		$frcv ++;}
	if ( isSmoker() ){
		$frcv ++;}
	if ( isset($_POST['HTA']) ){
		$frcv ++;}
	if ( isset($_POST['heredite']) ){
		$frcv ++;}
	if ( ($_POST['age'] >= 50 AND $_POST['sexe'] == 'Homme' )
		OR ($_POST['age'] >= 60 AND $_POST['sexe'] == 'Femme') ){
		$frcv ++;
	}
	
// TABAGISME
	function isSmoker(){
		if (isset($_POST['tabac'])){
			return true;
		}
	}

	function textIsSmoker(){
		if (isset($_POST['tabac'])){
			return 'oui';
		}else {
			return 'non';
		}
	}

// DIABETE
	function isDiabetic(){
		if ($_POST['diabete'] !== 'diabetenon'){return true;}
	}

	function textIsDiabetic(){
		if (isDiabetic()){
			return 'oui';
		}else {
			return 'non';
		}
	}
	
	
// MALADIE CARDIOVASCULAIRE ATHEROSCLEROTIQUE - ESC 2019
// Documented ASCVD includes previous ACS (MI or unstable angina), stable angina, coronary revascularization (PCI, CABG, and other arterial
// revascularization procedures), stroke and TIA, and peripheral arterial disease
	if (
		// Syndrome coronarien aigu (IDM, SCA ST-)
		// Angor stable
		// revasc coro
		isset($_POST['AOMI'] )
		OR isset($_POST['preventionSecondaire']) // Verif
		OR isset($_POST['AVCrecent']) // TODO AVC + AIT
	){
		$maladieCV = 1;
	}
	
// ATTEINTE D'ORGANE CIBLE = Target organ damage
	if ( isset($_POST['microalbuminurie'])
		OR isset($_POST['retinopathie'])
		OR isset($_POST['neuropathie']) ){
		$organeCible = 1; 
	}

// ADVANCE CV RISK MODEL step1
$advance = 0;
						if ($_POST['age'] >= 35 AND $_POST['age'] <= 39){
							$advance = 1;
						}else if ($_POST['age'] >= 35 AND $_POST['age'] <= 39){
							$advance = 1;
						}else if ($_POST['age'] >= 40 AND $_POST['age'] <= 44){
							$advance = 2;
						}else if ($_POST['age'] >= 45 AND $_POST['age'] <= 50){
							$advance = 3;
						}else if ($_POST['age'] >= 51 AND $_POST['age'] <= 56){
							$advance = 4;
						}else if ($_POST['age'] >= 57 AND $_POST['age'] <= 62){
							$advance = 5;
						}else if ($_POST['age'] >= 63 AND $_POST['age'] <= 68){
							$advance = 6;
						}else if ($_POST['age'] >= 69 AND $_POST['age'] <= 74){
							$advance = 7;
						}else if ($_POST['age'] >= 75 AND $_POST['age'] <= 80){
							$advance = 8;
						}else if ($_POST['age'] >= 81 AND $_POST['age'] <= 86){
							$advance = 9;
						}
						//durée step 2
						//sexe step 3
						if($_POST['sexe'] == 'Femme'){
							$advance--;
						}
						//ACFA step 4
						//retinopathie step 5
						if(isset($_POST['retinopathie'])){
							$advance++;
						}
						//HTA step 6
						if(isset($_POST['HTA'])){
							$advance++;
						}
						// Pulse pressure, step 7
						// HbA1C, step 8
						// microalbu step 9
						// non HDL step 10

						

// Tableau du score de risque cardiovasculaire ISH/WHO
	if ( $_POST['diabete'] !== 'diabetenon'
		AND $_POST['age'] >= 40	AND $_POST['age'] < 80
		AND isset($_POST['pressionArterielle']) AND $_POST['pressionArterielle'] >= 120
		AND isset($_POST['cholesterolTotal']) AND $_POST['cholesterolTotal'] >= 4){

		// tableau ISH
		$arrayISHMoins10 = array("H1T0A4P2C4", "H1T0A4P2C5", "H1T0A4P2C6", "H1T0A4P2C7", "H1T0A4P2C8", "H1T1A4P2C4", "H1T1A4P2C5", "H1T1A4P2C6", "H1T1A4P2C7", "H1T1A4P2C8", "H1T0A4P4C4", "H1T0A4P4C5", "H1T0A4P4C6", "H1T0A4P4C7", "H1T0A4P4C8", "H1T1A4P4C4", "H1T1A4P4C5", "H1T1A4P4C6", "H1T1A4P4C7", "H1T0A4P6C4", "H1T0A4P6C5", "H1T0A4P6C6", "H1T0A4P6C7", "H1T1A4P6C4", "H1T1A4P6C5", "H1T1A4P6C6", "H1T0A4P8C4", "H1T0A4P8C5", "H1T0A5P2C4", "H1T0A5P2C5", "H1T0A5P2C6", "H1T0A5P2C7", "H1T0A5P2C8", "H1T1A5P2C4", "H1T1A5P2C5", "H1T1A5P2C6", "H1T1A5P2C7", "H1T1A5P2C8", "H1T0A5P4C4", "H1T0A5P4C5", "H1T0A5P4C6", "H1T0A5P4C7", "H1T1A5P4C4", "H1T1A5P4C5", "H1T1A5P4C6", "H1T1A5P4C7", "H1T0A5P6C4", "H1T0A5P6C5", "H1T0A5P6C6", "H1T1A5P6C4", "H1T0A6P2C4", "H1T0A6P2C5", "H1T0A6P2C6", "H1T0A6P2C7", "H1T1A6P2C4", "H1T1A6P2C5", "H1T0A6P4C4", "H1T0A6P4C5",
		"H0T0A4P2C4", "H0T0A4P2C5", "H0T0A4P2C6", "H0T0A4P2C7", "H0T0A4P2C8", "H0T1A4P2C4", "H0T1A4P2C5", "H0T1A4P2C6", "H0T1A4P2C7", "H0T1A4P2C8",
		"H0T0A4P4C4", "H0T0A4P4C5", "H0T0A4P4C6", "H0T0A4P4C7", "H0T0A4P4C8", "H0T1A4P4C4", "H0T1A4P4C5", "H0T1A4P4C6", "H0T1A4P4C7",
		"H0T0A4P6C4", "H0T0A4P6C5", "H0T0A4P6C6", "H0T0A4P6C7", "H0T1A4P6C4", "H0T1A4P6C5", "H0T1A4P6C6",
		"H0T0A4P8C4",
		"H0T0A5P2C4", "H0T0A5P2C5", "H0T0A5P2C6", "H0T0A5P2C7", "H0T0A5P2C8", "H0T1A5P2C4", "H0T1A5P2C5", "H0T1A5P2C6", "H0T1A5P2C7", "H0T1A5P2C8",
		"H0T0A5P4C4", "H0T0A5P4C5", "H0T0A5P4C6", "H0T0A5P4C7", "H0T1A5P4C4", "H0T1A5P4C5", "H0T1A5P4C6", "H0T1A5P4C7",
		"H0T0A5P6C4", "H0T0A5P6C5", "H0T0A5P6C6", "H0T1A5P6C4", "H0T1A5P6C5",
		"H0T0A6P2C4", "H0T0A6P2C5", "H0T0A6P2C6", "H0T0A6P2C7", "H0T1A6P2C4", "H0T1A6P2C5", "H0T1A6P2C6", "H0T1A6P2C7",
		"H0T0A6P4C4", "H0T0A6P4C5", "H0T1A6P4C4", "H0T1A6P4C5",
		"H0T0A7P2C4", "H0T0A7P2C5"
		);
		
		$arrayISH1020 = array("H1T1A4P4C8", "H1T1A4P6C7", "H1T0A4P8C6", "H1T1A4P8C4", "H1T1A4P8C5",
		"H1T0A5P4C8", "H1T0A5P6C7", "H1T1A5P6C5", "H1T1A5P6C6", "H1T0A5P8C4", "H1T0A5P8C5",
		"H1T0A6P2C8", "H1T1A6P2C6", "H1T1A6P2C7", "H1T0A6P4C6", "H1T0A6P4C7", "H1T1A6P4C4", "H1T1A6P4C5", "H1T1A6P4C6",
		"H1T0A6P6C4", "H1T0A6P6C5",
		"H1T0A7P2C4", "H1T0A7P2C5", "H1T0A7P2C6", "H1T0A7P2C7", "H1T1A7P2C4", "H1T0A7P4C4",
		"H0T1A4P4C8", "H0T0A4P6C8", "H0T1A4P6C7", "H0T0A4P8C5", "H0T0A4P8C6", "H0T1A4P8C4",
		"H0T0A5P4C8", "H0T1A5P4C8", "H0T0A5P6C7", "H0T1A5P6C6", "H0T0A5P8C4", "H0T0A5P8C5",
		"H0T0A6P2C8", "H0T1A6P2C8", "H0T0A6P4C6", "H0T0A6P4C7", "H0T1A6P4C6", "H0T1A6P4C7",
		"H0T0A6P6C4", "H0T0A6P6C5", "H0T1A6P6C4", "H0T1A6P6C5",
		"H0T0A7P2C6", "H0T0A7P2C7", "H0T0A7P2C8", "H0T1A7P2C4", "H0T1A7P2C5", "H0T1A7P2C6",
		"H0T0A7P4C4", "H0T0A7P4C5", "H0T0A7P4C6", "H0T1A7P4C4", "H0T0A7P6C4"
		);
		
		$arrayISH2030 = array("H1T0A4P6C8", "H1T0A4P8C7",
		"H1T1A5P4C8", "H1T0A5P6C8", "H1T1A5P6C7", "H1T0A5P8C6", "H1T1A5P8C4",
		"H1T1A6P2C8", "H1T0A6P4C8", "H1T1A6P4C7", "H1T0A6P6C6", "H1T0A6P6C7", "H1T1A6P6C4", "H1T1A6P6C5",
		"H1T0A7P2C8", "H1T1A7P2C5", "H1T1A7P2C6", "H1T0A7P4C5", "H1T0A7P4C6", "H1T1A7P4C4", "H1T0A7P6C4",
		"H0T1A4P6C8", "H0T1A4P8C5",
		"H0T0A5P6C8", "H0T1A5P6C7", "H0T0A5P8C6", "H0T1A5P8C4",
		"H0T0A6P4C8", "H0T1A6P4C8",
		"H0T0A6P6C6", "H0T0A6P6C7", "H0T1A6P6C6", "H0T1A6P6C6", "H0T0A6P8C4",
		"H0T1A7P2C7", "H0T1A7P2C8", "H0T0A7P4C7", "H0T0A7P4C8", "H0T1A7P4C5", "H0T1A7P4C6",
		"H0T0A7P6C5", "H0T0A7P6C6"
		);
		
		$arrayISH3040 = array("H1T1A4P6C8", "H1T1A4P8C6",
		"H1T0A5P8C7", "H1T1A5P8C5",
		"H1T1A6P4C8", "H1T0A6P6C8", "H1T1A6P6C6", "H1T0A6P8C5",
		"H1T1A7P2C7", "H1T0A7P4C7", "H1T1A7P4C5", "H1T1A7P4C5",
		"H1T0A7P6C5", "H1T0A7P6C6",
		"H0T0A4P8C7", "H0T1A5P6C8", "H0T0A5P8C7", "H0T1A5P8C5",
		"H0T0A6P6C8", "H0T1A6P6C8", "H0T0A6P8C5", "H0T1A6P8C4", "H0T1A6P8C5",
		"H0T1A7P4C7", "H0T0A7P6C7", "H0T1A7P6C4", "H0T1A7P6C5", "H0T0A7P8C4"
		);
		
		$arrayISHPlus40 = array("H1T0A4P8C8", "H1T1A4P8C7", "H1T1A4P8C8",
		"H1T1A5P6C8", "H1T0A5P8C8", "H1T1A5P8C6", "H1T1A5P8C7", "H1T1A5P8C8",
		"H1T1A6P6C7", "H1T1A6P6C8", "H1T0A6P8C6", "H1T0A6P8C7", "H1T0A6P8C8", "H1T1A6P8C4", "H1T1A6P8C5", "H1T1A6P8C6", "H1T1A6P8C7", "H1T1A6P8C8",
		"H1T1A7P2C8", "H1T0A7P4C8", "H1T1A7P4C7", "H1T1A7P4C8",
		"H1T0A7P6C7", "H1T0A7P6C8", "H1T1A7P6C4", "H1T1A7P6C5", "H1T1A7P6C6", "H1T1A7P6C7", "H1T1A7P6C8",
		"H1T0A7P8C4", "H1T0A7P8C5", "H1T0A7P8C6", "H1T0A7P8C7", "H1T0A7P8C8", "H1T1A7P8C4", "H1T1A7P8C5", "H1T1A7P8C6", "H1T1A7P8C7", "H1T1A7P8C8",
		"H0T0A4P8C8", "H0T1A4P8C6", "H0T1A4P8C7", "H0T1A4P8C8",
		"H0T0A5P8C8", "H0T1A5P8C6", "H0T1A5P8C7", "H0T1A5P8C8",
		"H0T0A6P8C6", "H0T0A6P8C7", "H0T0A6P8C8", "H0T1A6P8C6", "H0T1A6P8C7", "H0T1A6P8C8",
		"H0T1A7P4C8", "H0T0A7P6C8", "H0T1A7P6C6", "H0T1A7P6C7", "H0T1A7P6C8",
		"H0T0A7P8C5", "H0T0A7P8C6", "H0T0A7P8C7", "H0T0A7P8C8", "H0T1A7P8C4", "H0T1A7P8C5", "H0T1A7P8C6", "H0T1A7P8C7", "H0T1A7P8C8"
		);
		
		// Calcul du score cardiovasculaire ISH
		if ($_POST['sexe'] === 'Homme'){
			$sexeISH = 'H1';
		}else{
			$sexeISH = 'H0';
		}
		
		if (isset($_POST['tabac'])){
			$tabacISH = 'T1';
		}else{
			$tabacISH = 'T0';
		}
		
		if ($_POST['age'] >= 40 AND $_POST['age'] < 50){
			$ageISH = 'A4';
		}else if ($_POST['age'] >= 50 AND $_POST['age'] < 60){
			$ageISH = 'A5';
		}else if ($_POST['age'] >= 60 AND $_POST['age'] < 70){
			$ageISH = 'A6';
		}else if ($_POST['age'] >= 70 AND $_POST['age'] < 80){
			$ageISH = 'A7';
		}
		
		if ($_POST['pressionArterielle'] >= 120 AND $_POST['pressionArterielle'] < 140){
			$pressionISH = 'P2';
		}else if ($_POST['pressionArterielle'] >= 140 AND $_POST['pressionArterielle'] < 160){
			$pressionISH = 'P4';
		}else if ($_POST['pressionArterielle'] >= 160 AND $_POST['pressionArterielle'] < 180){
			$pressionISH = 'P6';
		}else if ($_POST['pressionArterielle'] >= 180 ){
			$pressionISH = 'P8';
		}
		
		if ($_POST['cholesterolTotal'] >= 4 AND $_POST['cholesterolTotal'] < 5){
			$cholesterolISH = 'C4';
		}else if ($_POST['cholesterolTotal'] >= 5 AND $_POST['cholesterolTotal'] < 6){
			$cholesterolISH = 'C5';
		}else if ($_POST['cholesterolTotal'] >= 6 AND $_POST['cholesterolTotal'] < 7){
			$cholesterolISH = 'C6';
		}else if ($_POST['cholesterolTotal'] >= 7 AND $_POST['cholesterolTotal'] < 8){
			$cholesterolISH = 'C7';
		}else if ($_POST['cholesterolTotal'] >= 8){
			$cholesterolISH = 'C8';
		}
		
		// Génération de la formule du score ISH
		$scoreISH = $sexeISH.$tabacISH.$ageISH.$pressionISH.$cholesterolISH;
		
		if (in_array($scoreISH, $arrayISHMoins10)) {
			$risqueISH = 'Risque <span class="badge badge-light">&lt; 10%</span> à 10 ans';
		}else if (in_array($scoreISH, $arrayISH1020)) {
			$risqueISH = 'Entre <span class="badge badge-light">10 et 20%</span> à 10 ans';
		}else if (in_array($scoreISH, $arrayISH2030)) {
			$risqueISH = 'Entre <span class="badge badge-light">20 et 30%</span>  à 10 ans';
		}else if (in_array($scoreISH, $arrayISH3040)) {
			$risqueISH = 'Entre <span class="badge badge-danger">30 et 40%</span> à 10 ans';
		}else if (in_array($scoreISH, $arrayISHPlus40)) {
			$risqueISH = 'Risque <span class="badge badge-danger">&ge; 40%</span> à 10 ans';
		}else if ($_POST['age'] < 40 OR $_POST['age'] >= 80){
			$risqueISH = "Le risque cardiovasculaire ne peut être calculé (Age non compatible)";
		}else{
			$risqueISH = "Le risque cardiovasculaire ne peut être calculé (Pression artérielle ou Cholestérol manquants)";
		}
	}
	
	
	// Tableau de l'échelle SCORE pour pays à bas risque CV : Systematic Coronary Risk Estimation
	// The SCORE data indicate that the total CVD event risk is about three times higher than the risk of fatal CVD for men, so a SCORE
	// risk of 5% translates into a CVD risk of ?15% of total (fatal þ non-fatal) CVD endpoints; the multiplier is higher in women and lower in olderpeople.
	
	// TODO https://www.escardio.org/Education/ESC-Prevention-of-CVD-Programme/Risk-assessment/SMART-Risk-Score
	
	function GetSCOREScore(){
		if ( $_POST['diabete'] === 'diabetenon'
			AND $_POST['age'] >= 40	AND $_POST['age'] < 80
			AND isset($_POST['pressionArterielle']) AND $_POST['pressionArterielle'] >= 120
			AND isset($_POST['cholesterolTotal']) AND $_POST['cholesterolTotal'] >= 4){
			
			// tableau SCORE
			$arraySCORE0 = array("H1T0A4P2C4", "H1T0A4P2C5", "H1T0A4P2C6", "H1T0A4P2C7", "H1T1A4P2C4", "H1T1A4P2C5", "H1T1A4P2C6",
			"H1T0A4P4C4", "H1T0A4P4C5", "H1T0A4P4C6", "H1T0A4P4C7",
			"H1T0A4P6C4", "H1T0A4P6C5", "H1T0A5P2C4",
			"H0T0A4P2C4", "H0T0A4P2C5", "H0T0A4P2C6", "H0T0A4P2C7", "H0T1A4P2C4", "H0T1A4P2C5", "H0T1A4P2C6", "H0T1A4P2C7",
			"H0T0A4P4C4", "H0T0A4P4C5", "H0T0A4P4C6", "H0T0A4P4C7", "H0T1A4P4C4", "H0T1A4P4C5", "H0T1A4P4C6", "H0T1A4P4C7",
			"H0T0A4P6C4", "H0T0A4P6C5", "H0T0A4P6C6", "H0T0A4P6C7", "H0T1A4P6C4", "H0T1A4P6C5", "H0T1A4P6C6",
			"H0T0A4P8C4", "H0T0A4P8C5", "H0T0A4P8C6", "H0T0A4P8C7",
			"H0T0A5P2C4", "H0T0A5P2C5", "H0T0A5P2C6", "H0T0A5P2C7", "H0T1A5P2C4", "H0T1A5P2C5", "H0T1A5P2C6",
			"H0T0A5P4C4", "H0T0A5P4C5", "H0T0A5P4C6", "H0T0A5P4C7",
			"H0T0A5P6C4", "H0T0A5P6C5",
			"H0T0A55P2C4", "H0T0A55P2C5", "H0T0A55P2C6"
			);
			
			$arraySCORE1 = array("H1T1A4P2C7",
			"H1T1A4P4C4", "H1T1A4P4C5", "H1T1A4P4C6", "H1T1A4P4C7",
			"H1T0A4P6C6", "H1T0A4P6C7", "H1T1A4P6C4", "H1T1A4P6C5", "H1T1A4P6C6",
			"H1T0A4P8C4", "H1T0A4P8C5", "H1T0A4P8C6", "H1T0A4P8C7",
			"H1T0A5P2C5", "H1T0A5P2C6", "H1T0A5P2C7", "H1T1A5P2C4", "H1T1A5P2C5", "H1T1A5P2C6",
			"H1T0A55P2C4", "H1T0A55P2C5", "H1T0A55P2C6", "H1T0A55P4C4",
			"H0T1A4P6C7",
			"H0T1A4P8C4", "H0T1A4P8C5", "H0T1A4P8C6", "H0T1A4P8C7",
			"H0T1A5P2C7",
			"H0T1A5P4C4", "H0T1A5P4C5", "H0T1A5P4C6", "H0T1A5P4C7",
			"H0T0A5P6C6", "H0T0A5P6C7", "H0T1A5P6C4", "H0T1A5P6C5", "H0T1A5P6C6",
			"H0T0A5P8C4", "H0T0A5P8C5", "H0T0A5P8C6", "H0T0A5P8C7",
			"H0T0A55P2C7", "H0T1A55P2C4", "H0T1A55P2C5", "H0T1A55P2C6", "H0T1A55P2C7",
			"H0T0A55P4C4", "H0T0A55P4C5", "H0T0A55P4C6", "H0T0A55P4C7", "H0T1A55P4C4", "H0T1A55P4C5", "H0T1A55P4C6",
			"H0T0A55P6C4", "H0T0A55P6C5", "H0T0A55P6C6", "H0T0A55P6C7",
			"H0T0A55P8C4", "H0T0A55P8C5",
			"H0T0A6P2C4", "H0T0A6P2C5", "H0T0A6P2C6", "H0T0A6P2C7",
			"H0T0A6P4C4", "H0T0A6P4C5", "H0T0A6P4C6"
			);
			
			$arraySCORE2 = array("H1T1A4P6C7", "H1T1A4P8C4", "H1T1A4P8C5",
			"H1T1A5P2C7", "H1T1A5P4C5", "H1T1A5P4C6",
			"H1T0A5P6C6", "H1T0A5P6C7", "H1T1A5P6C4", "H1T0A5P8C4", "H1T0A5P8C5",
			"H1T0A55P2C7", "H1T1A55P2C4", "H1T1A55P2C5", "H1T1A55P2C6",
			"H1T0A55P4C5", "H1T0A55P4C6", "H1T0A55P4C7",
			"H1T0A55P6C4", "H1T0A55P6C5",
			"H1T0A6P2C4", "H1T0A6P2C5", "H1T0A6P2C6",
			"H0T1A5P6C7", "H0T1A5P8C4", "H0T1A5P8C5", "H0T1A5P8C6",
			"H0T1A55P4C7", "H0T1A55P6C4", "H0T1A55P6C5", "H0T1A55P6C6",
			"H0T0A55P8C6", "H0T0A55P8C7",
			"H0T1A6P2C4", "H0T1A6P2C5", "H0T1A6P2C6", "H0T1A6P2C7",
			"H0T0A6P4C7", "H0T1A6P4C4", "H0T1A6P4C5",
			"H0T0A6P6C4", "H0T0A6P6C5", "H0T0A6P6C6", "H0T0A6P6C7",
			"H0T0A6P8C4",
			"H0T0A65P2C4", "H0T0A65P2C5", "H0T0A65P2C6", "H0T0A65P2C7", "H0T0A65P4C4"
			);
			
			$arraySCORE3 = array("H1T1A4P8C6", "H1T1A4P8C7",
			"H1T1A5P4C7", "H1T1A5P6C5", "H1T1A5P6C6",
			"H1T0A5P8C6", "H1T0A5P8C7",
			"H1T1A55P2C7", "H1T1A55P4C4", "H1T1A55P4C5", "H1T1A55P4C6",
			"H1T0A55P6C6", "H1T0A55P6C7", "H1T0A55P8C4",
			"H1T0A6P2C7", "H1T1A6P2C4",
			"H1T0A6P4C4", "H1T0A6P4C5", "H1T0A6P4C6",
			"H1T0A65P2C4",
			"H0T1A5P8C7", "H0T1A55P6C7",
			"H0T1A55P8C4", "H0T1A55P8C5", "H0T1A55P8C6",
			"H0T1A6P4C6", "H0T1A6P4C7",
			"H0T1A6P6C4", "H0T1A6P6C5",
			"H0T0A6P8C5", "H0T0A6P8C6", "H0T0A6P8C7",
			"H0T1A65P2C4", "H0T1A65P2C5", "H0T1A65P2C6",
			"H0T0A65P4C5", "H0T0A65P4C6", "H0T0A65P4C7",
			"H0T0A65P6C4", "H0T0A65P6C5"
			);
			
			$arraySCORE4 = array("H1T1A5P6C7", "H1T1A5P8C4",
			"H1T1A55P4C7", "H1T1A55P6C4", "H1T1A55P6C5",
			"H1T1A55P8C5", "H1T1A55P8C6",
			"H1T1A6P2C5", "H1T1A6P2C6",
			"H1T0A6P4C7", "H1T1A6P4C4", "H1T0A6P6C4", "H1T0A6P6C5", "H1T0A65P2C5",
			"H0T1A55P8C7",
			"H0T1A6P6C7", "H0T1A6P6C7", "H0T1A6P8C4",
			"H0T1A65P2C7", "H0T1A65P4C4", "H0T1A65P4C5",
			"H0T0A65P6C6", "H0T0A65P6C7", "H0T0A65P8C4", "H0T0A65P8C5",
			"H0T0A7P2C4", "H0T0A7P2C5"
			);
			
			$arraySCORE5 = array("H1T1A5P8C5", "H1T1A5P8C6",
			"H1T1A55P6C6", "H1T0A55P8C7",
			"H1T1A6P2C7", "H1T1A6P4C5",
			"H1T0A6P6C6", "H1T0A6P6C7", "H1T0A6P8C4",
			"H1T0A65P2C6", "H1T0A65P2C7", "H1T1A65P2C4",
			"H1T0A65P4C4", "H1T0A65P4C5",
			"H0T1A6P8C5", "H0T1A6P8C6",
			"H0T1A65P4C6", "H0T1A65P4C7",
			"H0T1A65P6C4", "H0T1A65P4C6", "H0T0A65P8C6", "H0T0A65P8C7",
			"H0T0A7P2C6", "H0T0A7P2C7", "H0T0A7P4C4", "H0T0A7P4C5"
			);
			
			$arraySCORE6 = array("H1T1A5P8C7", "H1T1A55P6C7", "H1T1A55P8C4", "H1T1A6P4C6", "H1T1A6P6C4",
			"H1T1A65P2C5", "H1T0A65P4C6", "H1T0A65P6C4",
			"H0T1A6P8C7", "H0T1A65P6C5", "H0T1A65P6C6",
			"H0T1A7P2C4", "H0T1A7P2C5", "H0T0A7P4C6", "H0T0A7P4C7", "H0T0A7P6C4", "H0T0A7P6C5"
			);
			
			$arraySCORE7 = array("H1T1A55P8C5", "H1T1A6P4C7", "H1T1A6P6C5", "H1T0A6P8C6",
			"H1T1A65P2C6", "H1T0A65P4C7", "H1T1A65P4C4", "H1T0A65P6C5", "H1T0A7P2C4",
			"H0T1A65P6C7", "H0T1A65P8C4", "H0T1A65P8C5",
			"H0T1A7P2C6", "H0T1A7P2C7", "H0T1A7P4C4", "H0T0A7P6C6", "H0T0A7P6C7", "H0T0A7P8C4"
			);
			
			$arraySCORE8 = array("H1T1A55P8C6", "H1T1A6P6C6", "H1T0A6P8C7", "H1T1A6P8C4",
			"H1T1A65P2C7", "H1T1A65P4C5", "H1T0A65P6C6", "H1T0A7P2C5", "H1T0A7P4C4",
			"H0T1A65P8C6", "H0T1A7P4C5", "H0T1A7P4C6",
			"H0T0A7P8C5", "H0T0A7P8C6"
			);
			
			$arraySCORE9 = array("H1T1A55P8C7", "H1T1A55P6C7", "H1T1A65P9C6", "H1T0A65P6C7", "H1T1A65P6C4", "H1T0A65P8C5",
			"H1T0A7P2C6", "H1T0A7P4C5",
			"H0T0A65P8C7", "H0T1A7P4C7", "H0T1A7P6C4", "H0T1A7P6C5", "H0T0A7P8C7"
			);
			
			$arraySCORE10 = array("H1T1A6P8C5", "H1T0A65P8C6", "H1T0A7P2C7", "H1T1A7P2C4", "H1T0A7P4C6", "H1T0A7P4C4", "H0T1A7P6C6");
			
			$arraySCORE11 = array("H1T1A6P8C6", "H1T1A65P4C7", "H1T1A65P6C5", "H1T1A7P2C5", "H1T0A7P6C5", "H0T1A7P6C7", "H0T1A7P8C4", "H0T1A7P8C5");
			
			$arraySCORE12 = array("H1T1A65P6C7", "H1T0A65P8C7", "H1T0A65P8C7", "H1T1A65P8C4", "H1T1A7P2C6", "H1T0A7P4C7", "H1T1A7P4C4", "H1T0A7P8C4", "H0T1A7P8C6");
			
			$arraySCORE13 = array("H1T1A6P8C7", "H1T1A7P4C5", "H1T0A7P6C6", "H0T1A7P8C7");
			
			$arraySCORE14 = array("H1T1A65P6C7", "H1T1A65P8C5", "H1T1A7P2C7", "H1T0A7P6C7", "H1T0A7P8C5");
			
			$arraySCORE15 = array("H1T1A7P4C6", "H1T1A7P6C4", "H1T0A7P8C6");
			
			$arraySCORE16 = array("H1T1A65P8C6", "H1T1A7P6C5");
			
			$arraySCORE17 = array("H1T1A7P4C7", "H1T0A7P8C7");
			
			$arraySCORE18 = array("H1T1A65P8C7", "H1T1A7P6C6", "H1T1A7P8C4");
			
			$arraySCORE20 = array("H1T1A7P6C7", "H1T1A7P8C5");
			
			$arraySCORE22 = array("H1T1A7P8C6");
			
			$arraySCORE24 = array("H1T1A7P8C7");
			
			
			
			// Recherche du risque dans le tableau SCORE
			if ($_POST['sexe'] === 'Homme'){
				$sexeSCORE = 'H1';
				$SCOREMultiplier = 3; // 10-year CV risk event = 3 * SCORE for men
			}else{
				$sexeSCORE = 'H0';
				$SCOREMultiplier = 4;
			}
			
			if (isset($_POST['tabac'])){
				$tabacSCORE = 'T1';
			}else{
				$tabacSCORE = 'T0';
			}
			
			if ($_POST['age'] >= 40 AND $_POST['age'] <= 45){
				$ageSCORE = 'A4';
			}else if ($_POST['age'] > 45 AND $_POST['age'] <= 52){
				$ageSCORE = 'A5';
			}else if ($_POST['age'] > 52 AND $_POST['age'] <= 57){
				$ageSCORE = 'A55';
			}else if ($_POST['age'] > 57  AND $_POST['age'] <= 62){
				$ageSCORE = 'A6';
			}else if ($_POST['age'] > 62 AND $_POST['age'] <= 67){
				$ageSCORE = 'A65';
			}else if ($_POST['age'] > 67 AND $_POST['age'] < 80){
				$ageSCORE = 'A7';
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
			}else if ($_POST['cholesterolTotal'] >= 7){
				$cholesterolSCORE = 'C7';
			}
			
			// Génération de la formule du score SCORE
			$scoreSCORE = $sexeSCORE.$tabacSCORE.$ageSCORE.$pressionSCORE.$cholesterolSCORE;
			
			if (in_array($scoreSCORE, $arraySCORE0)) {
				$risqueSCORE = 0;
				$risqueBadge = 'success';
			}else if (in_array($scoreSCORE, $arraySCORE1)) {
				$risqueSCORE = 1;
				$risqueBadge = 'success';
			}else if (in_array($scoreSCORE, $arraySCORE2)) {
				$risqueSCORE = 2;
				$risqueBadge = 'success';
			}else if (in_array($scoreSCORE, $arraySCORE3)) {
				$risqueSCORE = 3;
				$risqueBadge = 'warning';
			}else if (in_array($scoreSCORE, $arraySCORE4)) {
				$risqueSCORE = 4;
				$risqueBadge = 'warning';
			}else if (in_array($scoreSCORE, $arraySCORE5)) {
				$risqueSCORE = 5;
				$risqueBadge = 'danger';
			}else if (in_array($scoreSCORE, $arraySCORE6)) {
				$risqueSCORE = 6;
				$risqueBadge = 'danger';
			}else if (in_array($scoreSCORE, $arraySCORE7)) {
				$risqueSCORE = 7;
				$risqueBadge = 'danger';
			}else if (in_array($scoreSCORE, $arraySCORE8)) {
				$risqueSCORE = 8;
				$risqueBadge = 'danger';
			}else if (in_array($scoreSCORE, $arraySCORE9)) {
				$risqueSCORE = 9;
				$risqueBadge = 'danger';
			}else if (in_array($scoreSCORE, $arraySCORE10)) {
				$risqueSCORE = 10;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE11)) {
				$risqueSCORE = 11;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE12)) {
				$risqueSCORE = 12;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE13)) {
				$risqueSCORE = 13;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE14)) {
				$risqueSCORE = 14;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE15)) {
				$risqueSCORE = 15;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE16)) {
				$risqueSCORE = 16;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE17)) {
				$risqueSCORE = 17;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE18)) {
				$risqueSCORE = 18;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE20)) {
				$risqueSCORE = 20;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE22)) {
				$risqueSCORE = 22;
				$risqueBadge = 'severe';
			}else if (in_array($scoreSCORE, $arraySCORE24)) {
				$risqueSCORE = 24;
				$risqueBadge = 'severe';
			}else{
				$risqueSCORE = false;
			}
			
			$risqueSCOREText = 'SCORE : '.$risqueSCORE;
			$risqueTotal = $risqueSCORE * $SCOREMultiplier;
			$risqueTotalText = 'Risque d\'événement CV de <span class="badge badge-light">'.$risqueTotal.'</span> à 10 ans';
		}
	}
	GetSCOREScore();



	// RISQUE CARDIOVASCULAIRE - Cardiovascular risk categories - ESC 2019 Dyslipidaemias p.15
	
	// Très élevé
	if ( isset($maladieCV)
		OR ( isDiabetic() AND (isset($organeCible) OR $frcv >= 3) )
		OR ( $_POST['diabete'] === "type1" AND $_POST['anciennete'] === 'plus20')
		OR isset($_POST['ircsevere'])
		OR ( isset($risqueSCORE) AND $risqueSCORE >= 10)
		// Hypercholestérolémie familiale  
	){
		$risqueCV = 'Risque cardiovasculaire <span class="badge badge-danger">très élevé</span>';
		$risqueCVExplication = '<p>Personnes à risque cardiovasculaire très élevé :</p>
		<ul>
		<li>Diabète avec microangiopathie <span class=\'text-muted\'>(atteinte d\'organe cible)</span>
		<li>Diabète avec &ge; 3 FRCV
		<li>Diabète type 1 précoce avec +20 années d\'évolution
		<li>Insuffisance rénale chronique sévère <span class=\'text-muted\'>(clairance 30-59 mL/min/1,73m²)</span>
		<li>SCORE &ge; 10%
		<li>Hypercholestérolémie familiale avec &ge; 1 FRCV
		<li>Maladie cardiovasculaire athérosclérotique documentée&nbsp;: syndrome coronarien aigu, angor stable, revascularisation coronarienne, AIT, AVC et artériopathie périphérique.
		</ul>
		<strong>NB. Pas de calcul du SCORE chez les personnes déjà en prévention secondaire.</strong>';
		$rcv = "treseleve";

	}else if (
	// Élevé OK
		( isset($_POST['cholesterolTotal']) AND $_POST['cholesterolTotal'] > 8 )
		OR $_POST['pressionArterielle'] >= 180
		// TODO LDL > 4.9 mmol/L
		OR ( isDiabetic() AND !isset($organeCible) AND isset($_POST['anciennete']) AND ($_POST['anciennete'] !== 'moins10' OR $frcv >= 2))
		OR isset($_POST['$ircmoderee'])
		// TODO Hypercholestérolémie familiale sans autre FRCV
		OR (isset($risqueSCORE) AND $risqueSCORE >= 5 AND $risqueSCORE < 10)
		){
		$risqueCV = 'Risque cardiovasculaire <span class="badge badge-danger">élevé</span>';
		$risqueCVExplication = '<p>Risque cardiovasculaire élevé pour les patients suivants :</p>
		<ul><li><strong>FRCV élevé isolé</strong><br>
		Cholestérol total &gt; 8&nbsp;mmol/L <span class=\'text-muted\'>(3,1&nbsp;g/L)</span>, LDL-C &gt;&nbsp;4,9&nbsp;mmol/L <span class=\'text-muted\'>(1,9&nbsp;g/L)</span>, HTA &gt; 180/110&nbsp;<span class=\'text-muted\'>mmHg</span>
		<li>Hypercholestérolémie familiale sans FRCV majeur
		<li><strong>Diabète</strong> sans microangiopathie, évoluant depuis &ge; 10 ans OU associé à un autre FRCV
		<li>Insuffisance rénale chronique modérée (clairance 30-59 mL/min/1,73m²)
		<li>SCORE compris de 5 à 10%
		</ul>';
		$rcv = "eleve";
	
	// Modéré diabète OK
	}else if ( ($_POST['diabete'] === 'type1' AND $_POST['age'] < 35) OR ($_POST['diabete'] === 'type2' AND $_POST['age'] < 50)
		AND isset($_POST['anciennete']) AND $_POST['anciennete'] === 'moins10' AND $frcv === 1 AND !isset($organeCible)){
		$risqueCV = 'Risque cardiovasculaire <span class="badge badge-warning">modéré</span>';
		$risqueCVExplication = 'Sont à risque modéré les diabétiques avec un diabète évoluant depuis moins de 10 ans, sans FRCV surajouté ou atteinte d\'organe et selon l\'âge du patient (diabétique de type 1 de moins de 35 ans ou de type 2 de moins de 50 ans)';
		$rcv = "modere";
		
	// Modéré SCORE 1-5% OK
	}else if ( isset($risqueSCORE) AND $risqueSCORE >= 1 AND $risqueSCORE < 5){
		$risqueCV = 'Risque cardiovasculaire <span class="badge badge-warning">modéré</span>';
		$risqueCVExplication = 'Un SCORE de 1 à 5% : patient à risque cardiovasculaire modéré';
		$rcv = "modere";
	
	// Bas OK
	}else if ( isset($risqueSCORE) AND $risqueSCORE < 1){
		$risqueCV = 'Risque cardiovasculaire <span class="badge badge-success">bas</span>';
		$risqueCVExplication = 'SCORE &lt; 1%, le risque d\'événement cardiovasculaire à 10 ans est très bas.<br>
		Poursuivre une hygiène de vie saine.';
		$rcv = "bas";
		
	}else{
		$risqueCV = "Erreur du calcul du risque cardio-vasculaire";
	}
?>