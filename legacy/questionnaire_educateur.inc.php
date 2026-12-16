<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
<script>
$(document).ready(function() {
   $('#showoui').hide();
   $('#shownon').hide();
   $('#contact-input').hide();
	
   $('input[type="radio"]').click(function() {
       if($(this).attr('id') == 'recommandationoui') {
            $('#showoui').slideDown("slow");    
			$('#shownon').slideUp();			
       }
       if($(this).attr('id') == 'recommandationnon'){
            $('#showoui').hide(); 
			$('#shownon').slideDown("slow");
       }
	   if($(this).attr('id') == 'contactoui') {
            $('#contact-input').slideDown("slow");    			
       }
	    if($(this).attr('id') == 'contactnon') {
            $('#contact-input').hide();		
       }
   }); 
});
</script>

<form method="post" action="/questionnaire-fin" id="satisfaction">
	<fieldset class="form-group">

		<div class="input-group">
			<label class="" for="recommandation">Recommanderiez-vous le site diabeClic à vos patients diabétiques de type 2 ? </label>
			<label class="radio"><input type="radio" name="recommandation" value="oui" id="recommandationoui" data-toggle="radio" required oninput="setCustomValidity('')" oninvalid="setCustomValidity('Merci de préciser votre réponse')">Oui</label>
			<label class="radio"><input type="radio" name="recommandation" value="non" id="recommandationnon" data-toggle="radio">Non</label>
		</div>
	   	
		<div id="showoui">
			<label class="" for="messageoui">Si oui, qu'est-ce qui vous a plu ? Avez-vous des suggestions d’améliorations ?</label>
			<p class="text-muted">(Convivialité, pertinence des thèmes et questions, contenu des réponses, intérêt dans l'ETP, bibliographie, autres)</p>
			<div class="input-group">
				<span class="input-group-addon"><i class="fa fa-pencil-square-o fa-2x"></i></span>
				<textarea name="messageoui" class="form-control input-hg flat" rows="4"  placeholder="VOTRE COMMENTAIRE *" oninvalid="setCustomValidity('Merci de compléter votre commentaire')"></textarea>
			</div>
		</div>
		
		<div id="shownon">
			<label class="" for="messagenon">Si non, pourquoi ? Que peut-on améliorer ?</label>
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-pencil-square-o fa-2x"></i></span>
			<textarea name="messagenon" class="form-control input-hg flat" rows="4"  placeholder="VOTRE COMMENTAIRE *" oninput="setCustomValidity('')" oninvalid="setCustomValidity('Merci de compléter votre commentaire')"></textarea>
			</div>
			
			<div class="input-group">
			<label class="" for="contact">Accepteriez-vous d’être recontacté à ce sujet ? </label>
			   <label class="radio"><input type="radio" name="contact" value="oui" id="contactoui" data-toggle="radio">Oui</label>
			   <label class="radio"><input type="radio" name="contact" value="non" id="contactnon" data-toggle="radio" checked>Non</label>
			</div>
			
			<div class="input-group" id="contact-input">
				<span class="input-group-addon"><i class="fa fa-at fa-2x"></i></span>
				<input type="email" name="email" class="form-control input-hg flat" placeholder="VOTRE EMAIL *" oninput="setCustomValidity('')" oninvalid="setCustomValidity('Merci de compléter votre e-mail')">
			</div>
		</div>

	</fieldset>
	
	<!--theme du quiz fait avant l'éval-->
	<input type="hidden" name="theme" value="<?php echo $_SESSION['theme'];?>">
	<input type="submit" class="btn btn-couleur btn-hg shadow-hvr mx-auto ripple" value="Envoyer votre réponse" id="envoyer">   
</form>