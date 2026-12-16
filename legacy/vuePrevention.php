<?php
session_start();
require_once 'controleur/controleur.php';
?>

<?php 
$titre = 'Prévention cardiovasculaire par DiabeClic';
$meta_robots= 'index, follow';
$meta_description = "Calculer la prévention cardiovasculaire idéale pour votre patient non diabétique";
$meta_keywords= '';
?>

<?php ob_start();?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.3.1/dist/jquery.min.js"></script>
<script src="/js/bootstrap-touchspin.min.js"></script>

<script>
$(function(){
	
	//activate popover with HTML content and prevent popover from jumping page top
    $('[data-toggle="popover"]').popover({
		html:true,
		placement: 'top',
		trigger: 'focus',
		container: 'body'
		}).click(function(e){e.preventDefault();});
	
	// ripple on all btn-link
	$(".btn-link").addClass("ripple-link").addClass("hidden-print");
	
	// SAFARI bug popover focus
	/*var isSafari = navigator.userAgent.indexOf('Safari') > -1;
    if (isSafari){
		$('.btn-link').attr('data-trigger','click');
	}*/

	// Calculateur résevé à la personne non diabétique
	$('#diabete').on('change', function(){
		if (this.checked){
			$('#modalDiabete').modal();
			$('#diabete').attr('checked', false);
	   }
	});
	
// cache, à revoir
   $('#div_HTA').add('#div_reprise_effort').add('#div_preventionSecondaire').add('#div_AOMISymptomatique').add('#partie2').add('#partie5').hide();
	
	// formulaire dynamique
	//HTA
	$('#HTA').on('click',function(){
		if(this.checked){
			$('#div_HTA').slideDown("slow");
		}else{
			$('#div_HTA').slideUp("slow");
			$('#pressionArterielle').val("120");
		}
	});
	
	$('#age').on('change mouseup keyup',function(){
		if ($('#age').val() >= 18){
			$('#partie5').slideDown("slow");
		}else{
			$('#partie5').slideUp("slow");
		}
	});
	
	
	
	//> 75 ans et activité physique
	$('input[name="age_plus75"]').on('keyup change',function(){
		if($(this).val() == 'vigoureux'){
			$('#div_reprise_effort').slideDown("slow");
		}else{
			$('#div_reprise_effort').slideUp("slow");
			$('#reprise_effort').attr('checked', false);
		}
	});
			
	$("input[name='sexe']").add("input[name='age']").on('keyup change click', function(){
		
		if ($("input[name='sexe']").val().length >0 && $("input[name='age']").val() >= 75){	
			$('#age_plus75').slideDown("slow");

		}else if ($("input[name='sexe']").val().length >0 && $("input[name='age']").val() >= 45 && $("input[name='age']").val() < 75){
			$('#age_plus75').slideUp("slow");
			$('#div_reprise_effort').slideDown("slow");
			$('#partie2').slideDown("slow");
			
		}else if ($("input[name$='sexe']").val().length >0 && $("input[name='age']").val() >= 18 && $("input[name='age']").val() < 45){
			$('#div_reprise_effort').slideUp("slow");
			$('#reprise_effort').attr('checked', false);
			$('#partie2').slideDown("slow");
			
		}else{
			$('#reprise_effort').attr('checked', false);
			$('#partie2').add('#age_plus75').add('#div_reprise_effort').add('#partie3').slideUp("slow");
		}
	});
	$("input[name$='age_plus75']").on('change', function(){
		if ($("input[name$='age_plus75']").val().length >0){
			$('#partie2').slideDown("slow");
		}
	});


//partie2
	$('#AOMI').on('click',function(){
		if(this.checked){
			$('#div_AOMISymptomatique').slideDown("slow");
		}else{
			$('#div_AOMISymptomatique').slideUp("slow");
			$('#AOMISymptomatique').attr('checked', false);
		}
	});
	
	$('#preventionSecondaire').on('click',function(){
		if(this.checked){
			$('#div_preventionSecondaire').slideDown("slow");
		}else{
			$('#div_preventionSecondaire').slideUp("slow");
			$('#IDM').add('#AVCrecent').attr('checked', false);
		}
	});
	
	// IRC en mode radio
    $('#ircmoderee').on('click', function(){
		if(this.checked){
			$('#ircsevere').attr('checked', false);
		}
	});
	$('#ircsevere').on('click', function(){
		if(this.checked){
			$('#ircmoderee').attr('checked', false);
		}
	});
	
	
	// extra diabète score DESIR
	$('#div_extraDiabete').add('#extraATCDfamilialDiabete').hide();
	
	$("[name='sexe']").on('click keyup change',function(){
		if ( $(this).val() == 'Homme' ){
			$('#diabeteSupplementaire').text('1 info supplémentaire');
			$('#tourTailleOption1').html("&lt; 80 cm");
			$('#tourTailleOption2').html("80 - 89 cm");
			$('#tourTailleOption3').html("90 - 99 cm");
			$('#tourTailleOption4').html("&ge; 100 cm");
			$('#ATCDfamilialDiabete').attr('checked', false);
			$('#extraATCDfamilialDiabete').slideUp();
			
		}else if ($(this).val() == 'Femme'){
			$('#diabeteSupplementaire').text('2 infos supplémentaires');
			$('#tourTailleOption1').html("&lt; 70 cm");
			$('#tourTailleOption2').html("70 - 79 cm");
			$('#tourTailleOption3').html("80 - 89 cm");
			$('#tourTailleOption4').html("&ge; 90 cm");
			$('#extraATCDfamilialDiabete').slideDown('slow');
		}
	});
	$("[name='age']").on('click keyup change',function(){
		if ( $(this).val() >= 30 && $(this).val() <= 64 ){
			$('#div_extraDiabete').slideDown('slow');
		}else{
			$('#div_extraDiabete').slideUp('slow');
		}
	});
});
</script>
<!--Section QUIZ R-->
    <section id="quiz" class="resultats-section">
        <div class="container-fluid">
			<div class="row bandeau">
				<div class="col-12">
					<h1 class="article-stitre text-uppercase">Prévention cardiovasculaire</h1>
				</div>
			</div><!--row-->
			
			<div class="row questionnaire-row">
			
				<?php 	
						if (isset($_POST['age'])){
							include 'controleurPrevention.php';
						}else{
							echo '
				<div class="col-12 col-md-10 col-md-offset-1 col-md-6 col-md-offset-3 margin-top">
					<div class="card">
						<div class="card-icon f-vert">
							<span class="fa fa-cogs fa-4x"></span>
						</div>
						<div class="card-info">
							<h2 class="text-center text-uppercase">Calculer la prévention cardiovasculaire optimale</h2>
							<p>Complétez le questionnaire pour connaître le plan personnalisé de soins. Cela prend 1 minute maximum.<br>
							Cet assistant est réservé à l\'évaluation de la <strong>personne non diabétique</strong>.</p>
							<p><strong>Mise en garde</strong> : l\'outil n\'a bénéficié d\'aucune validation académique.</p>
							<p><small>Pour avoir une "appli" sur smartphone, sous Chrome faites Menu -> Ajouter à l\'écran d\'accueil.</small></p>
						</div>
					</div>	
				</div>
				';
				}?>
			</div>	
			<div class="row hidden-print">
				<div class="col-12 col-md-10 col-md-offset-1 col-md-6 col-md-offset-3 margin-top">
					<div class="card hidden-print">
						<div class="card-icon">
							<span class="fa fa-wpforms fa-4x"></span>
						</div>
					<div class="card-info">
						<h3 class="text-center">Formulaire</h3>
					<form method="post" id="form-prevention">
						<fieldset class="form-group">
							<?php if (isset($_POST['age'])){echo '<p class="lead">Compléter un nouveau formulaire :</p>';}?>
							
							<div class="row form-group">
								<div class="col-12">
									<label class="">1) Facteurs de risque cardiovasculaire</label><!--liste HAS 2017 dyslipidemies -->
								</div>
								<div class="col-12 col-md-10 col-md-offset-1">
									<div class="checkbox" id="tooltip">
										<!--data-container="#tooltip" needed for checkbox-inline bug-->
										<label class="checkbox-inline" for="diabete">
									   <input type="checkbox" name="diabete" id="diabete" data-toggle="checkbox">&nbsp;Diabète</label>
									   
										   <!-- Modal -->
											<div class="modal fade" id="modalDiabete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
											  <div class="modal-dialog">
												<div class="modal-content">
												  <div class="modal-header">
													<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
													<h4 class="modal-title" id="myModalLabel">Suivi du patient diabétique</h4>
												  </div>
												  <div class="modal-body">
													<p>Si le patient est diabétique, veuillez utiliser <a href="/suivi-du-diabete"><strong>ce calculateur</strong></a> qui est réservé à la personne atteinte de diabète.</p> 
												  </div>
												  <div class="modal-footer">
													<button type="button" class="btn btn-primary" data-dismiss="modal">Fermer</button>
												  </div>
												</div>
											  </div>
											</div>
									   
									   <label class="checkbox-inline" for="tabac" data-toggle="tooltip" data-container="#tooltip" data-placement="top" title="Tabagisme actif ou sevré depuis moins de 3 ans">
									   <input type="checkbox"  name="tabac" value="1" id="tabac" data-toggle="checkbox">&nbsp;Tabac</label>
									  
									   <label class="checkbox-inline" for="HTA" data-toggle="tooltip" data-container="#tooltip" data-placement="top" title="Hypertension artérielle traitée ou non">
									   <input type="checkbox"  name="HTA" value="1" id="HTA" data-toggle="checkbox">&nbsp;Hypertension</label>
									   
									   <label class="checkbox-inline" for="heredite" data-toggle="tooltip" data-container="#tooltip" data-placement="top" title="ATCD familial au 1er degré d'infarctus du myocarde ou de mort subite chez un homme &le; 55 ans ou une femme &le; 65 ans"><input type="checkbox" name="heredite" value="heredite" id="heredite" data-toggle="checkbox">&nbsp;Hérédité</label>
									</div>
								</div>
							</div>
							
							<div class="row form-group" id="div_HTA">
								<div class="col-12 col-md-3 col-xl-2">
									<label for="pressionArterielle" class="" data-toggle="tooltip" data-container="#tooltip" data-placement="top" title="Moyenne des valeurs tensionnelles sur 2 consultations">Pression systolique:</label>
								</div>
								<div class="col-12 col-md-6 col-xl-5">
									<input type="text" class="form-control" id="pressionArterielle" name="pressionArterielle" value="120">
									<p class="help-block">Moyenne des valeurs tensionnelles sur 2 consultations</p>
								</div>
								<script>
									$("input[name='pressionArterielle']").TouchSpin({
										min: 120,
										max: 200,
										step: 10,
										postfix: 'mmHg',
										buttondown_class: 'btn btn-link',
										buttonup_class: 'btn btn-link'
									});
								</script>
							</div>
							
							<div class="row form-group">
								<div class="col-12 col-md-3 col-xl-2">
									<label for="cholesterolTotal" class="">Cholestérol total :</label>
								</div>
								<div class="col-12 col-md-6 col-xl-5">
									<div class="input-group">
										<input type="text" class="form-control" id="cholesterolTotal" name="cholesterolTotal" min="4" step="1" max="8" value="4">
									</div>
									<script>
									$("[name='cholesterolTotal']").TouchSpin({
										min: 4,
										max: 8,
										step: 1,
										postfix: 'mmol/L',
										buttondown_class: 'btn btn-link',
										buttonup_class: 'btn btn-link'
									});
									$("[name='cholesterolTotal']").TouchSpin().on('change',function(){
										if ($("[name='cholesterolTotal']").val() == 4){
											cholesterolTotalEnG = 1.5;
										}else if ($("[name='cholesterolTotal']").val() == 5){
											cholesterolTotalEnG = 1.9;
										}else if ($("[name='cholesterolTotal']").val() == 6){
											cholesterolTotalEnG = 2.3;
										}else if ($("[name='cholesterolTotal']").val() == 7){
											cholesterolTotalEnG = 2.7;
										}else if ($("[name='cholesterolTotal']").val() == 8){
											cholesterolTotalEnG = 3.1;
										}
										$('#conversionCholesterol').text(cholesterolTotalEnG);
									});
									</script>
									<p class="help-block">(<span id="conversionCholesterol">1.5</span> g/L)</p>
								</div>
							</div>
							
							<div class="row form-group">							
								<div class="col-12 col-md-3 col-xl-2">
									<label class="">Sexe :</label>
								</div>
								<div class="col-12 col-md-9 col-xl-10 btn-group" data-toggle="buttons">
									<label class="btn btn-primary "><input type="radio" name="sexe" value="Homme" id="sexem" required><i class="fa fa-male fa-3x" aria-hidden="true"></i></label>
									<label class="btn btn-primary "><input type="radio" name="sexe" value="Femme" id="sexef"><i class="fa fa-female fa-3x" aria-hidden="true"></i></label>
								</div>
							</div>
							
							<div class="row form-group">
								<div class="col-12 col-md-3 col-xl-2">
									<label class=" ">&#194;ge :</label>
								</div>
								<div class="col-12 col-md-9 col-xl-4">
									<div class="input-group">
										<input type="number" min="18" max="100" step="1" name="age" id="age" class="form-control" required autocomplete="off">
										<div class="input-group-addon">ans</div>
									</div>

								</div>
							</div>
					
							
							<div class="row form-group" id="div_reprise_effort">
								<div class="col-12 col-md-4">
									<label for="reprise_effort" class="checkbox" data-toggle="tooltip" data-placement="top" title="Personne sédentaire reprenant une vie dynamique">
									<input type="checkbox" name="reprise_effort" id="reprise_effort" data-toggle="checkbox">Remise à l'effort</label>
								</div>
							</div>
							
							
							<div class="row form-group" id="partie2">
								<div class="col-12">
									<label class="">2) Comorbidités</label>
								</div>
								<div class="col-12 col-md-4">
									<div id="complicationscv">
										<label class="checkbox" data-toggle="tooltip" data-placement="top" data-container="body" title="Antécédents d'infarctus du myocarde (syndrome coronarien aigu) ou d'AVC">
										<input type="checkbox" name="preventionSecondaire" id="preventionSecondaire" data-toggle="checkbox">Prévention secondaire</label>
									   
									   <div id="div_preventionSecondaire">
										   <label class="checkbox" data-toggle="tooltip" data-placement="top" data-container="body" title="Infarctus du myocarde AVEC insuffisance cardiaque OU atteinte du tronc commun OU tritronculaire OU IVA proximale">
										   <input type="checkbox" name="IDM" value="8" id="IDM" data-toggle="checkbox"><strong>-> Cardiopathie ischémique</strong></label>
										   
										   <label class="checkbox" data-toggle="tooltip" data-placement="top" data-container="body" title="Accident vasculaire cérébral datant de moins de 6 mois">
										   <input type="checkbox" name="AVCrecent" value="8" id="AVCrecent" data-toggle="checkbox"><strong>-> AVC récent</strong></label>
									   </div>
									   
									   <label class="checkbox">
									   <input type="checkbox" name="AOMI" value="7" id="AOMI" data-toggle="checkbox">Artériopathie oblitérante des membres inférieurs</label>
									   
									   <div id="div_AOMISymptomatique">
										   <label class="checkbox" data-toggle="tooltip" data-placement="top" data-container="body" title="AOMI symptomatique OU atteinte &ge; 2 territoires artériels symptomatiques">
										   <input type="checkbox" name="AOMISymptomatique" value="8" id="AOMISymptomatique" data-toggle="checkbox"><strong>-> Artérite symptomatique</strong></label>
										</div>
									   
									   <label class="checkbox" data-toggle="tooltip" data-placement="top" data-container="body" title="Insuffisance rénale chronique avec DFG (CKD-EPI) de 30 à 59 mL/min/1,73m²">
									   <input type="checkbox" name="ircmoderee" value="7" id="ircmoderee" data-toggle="checkbox">IRC modérée</label>
									   
									   <label class="checkbox" data-toggle="tooltip" data-placement="top" data-container="body" title="Insuffisance rénale chronique avec DFG (CKD-EPI) < 30 mL/min/1,73m²">
									   <input type="checkbox" name="ircsevere" value="8" id="ircsevere" data-toggle="checkbox">IRC sévère ou terminale</label>
									</div>
								</div>
							</div>

						
						<div class="row form-group">
							<div class="col-12">
								<div id="partie5" class="text-center">
									<button type="submit" class="btn btn-primary btn-lg shadow-hvr ripple" id="envoyer">
										<i class="fa fa-cog fa-lg" aria-hidden="true"></i>&nbsp;&nbsp; Calculer
									</button>
								</div>
							</div>
						</div>
						
						
						<div class="row form-group" id="div_extraDiabete">
						<hr>
							<div class="col-12">
								<a role="button" data-toggle="collapse" href="#extraDiabete"><span class="fa fa-1x fa-plus"></span>  Risque de diabète à 9 ans <small>(score DESIR, complétez <span id="diabeteSupplementaire">1 info supplémentaire</span>)</small></a>
								<div class="collapse" id="extraDiabete">
									<div class="well">
										 <div class="form-group">
										  <select class="form-control" id="tourTaille" name="tourTaille">
											<option selected disabled>Tour de taille</option>
											<option value="0" id="tourTailleOption1">&lt; 80 cm</option>
											<option value="1" id="tourTailleOption2">80 - 89 cm</option>
											<option value="2" id="tourTailleOption3">90 - 99 cm</option>
											<option value="3" id="tourTailleOption4">&ge; 100 cm</option>
										  </select>
										</div>
										
										<div class="form-group" id="extraATCDfamilialDiabete">
												<label for="ATCDfamilialDiabete" class="checkbox" data-toggle="tooltip" data-placement="top" title="A compléter">
												<input type="checkbox" name="ATCDfamilialDiabete" id="ATCDfamilialDiabete" data-toggle="checkbox"><strong>Antécédent familial de diabète</strong></label>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						
						<div class="row form-group">
						<hr>
							<div class="col-12">
								<a role="button" data-toggle="collapse" href="#extraApnees"><span class="fa fa-1x fa-plus"></span>  Risque d'apnées du sommeil <small>(score de Berlin, complétez 9 infos supplémentaires)</small></a>
								<div class="collapse" id="extraApnees">
									<div class="well">
										<div class="form-group">
											<label for="extraApneesRonflement" class="input-group">1) Ronflement</label>
											<div class="btn-group" data-toggle="buttons">
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflement" value="1" id="ApneesRonflementOui" data-toggle="radio">Oui</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflement" value="0" id="ApneesRonflementNon" data-toggle="radio">Non</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflement" value="0" id="ApneesRonflementUnknown" data-toggle="radio">Ne sait pas</label>
											</div>
										</div>
										
										<div class="form-group">
											<label class="input-group">2) Intensité du ronflement</label>
											<div class="btn-group" data-toggle="buttons">
												<label class="btn btn-primary "><input type="radio" name="ApneesIntensite" value="0" id="ApneesIntensiteRespi" data-toggle="radio">Fort comme la respiration</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesIntensite" value="0" id="ApneesIntensiteParole" data-toggle="radio">Fort comme la parole</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesIntensite" value="1" id="ApneesIntensiteParolePlus" data-toggle="radio">Plus fort que la parole</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesIntensite" value="1" id="ApneesIntensiteTresFort" data-toggle="radio">Très fort</label>
											</div>
										</div>
										
										<div class="form-group">
											<label class="input-group">3) Fréquence du ronflement</label>
											<div class="btn-group" data-toggle="buttons">
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflementFrequence" value="1" id="ApneesRonflementTous" data-toggle="radio">Presque tous les jours</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflementFrequence" value="1" id="ApneesRonflement34" data-toggle="radio">3-4 fois/semaine</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflement12" value="0" id="ApneesRonflementUnknown" data-toggle="radio">1-2 fois/semaine</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflementJamais" value="0" id="ApneesRonflementUnknown" data-toggle="radio">Jamais ou presque jamais</label>
											</div>
										</div>
										
										<div class="form-group">
											<label class="input-group">4) Votre ronflement gêne-t-il les autres ?</label>
											<div class="btn-group" data-toggle="buttons">
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflementGene" value="1" id="ApneesRonflementGeneOui" data-toggle="radio">Oui</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflementGene" value="0" id="ApneesRonflementGeneNon" data-toggle="radio">Non</label>
											</div>
										</div>
										
										<div class="form-group">
											<label class="input-group">5) Avec quelle fréquence les pauses respiratoires ont-elles été remarquées ?</label>
											<div class="btn-group" data-toggle="buttons">
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflementFrequence" value="1" id="ApneesRonflementTous" data-toggle="radio">Presque tous les jours</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflementFrequence" value="1" id="ApneesRonflement34" data-toggle="radio">3-4 fois/semaine</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflement12" value="0" id="ApneesRonflementUnknown" data-toggle="radio">1-2 fois/semaine</label>
												<label class="btn btn-primary "><input type="radio" name="ApneesRonflementJamais" value="0" id="ApneesRonflementUnknown" data-toggle="radio">Jamais ou presque jamais</label>
											</div>
										</div>
										
										<hr>
										
										
										
									</div>
								</div>
							</div>
						</div>
						
						</fieldset>
					</form>
					</div>
					</div>
				</div><!--col-->
			</div><!--row-->
		</div><!-- container-->
    </section>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>