<form method="post" action="/questionnaire-fin" id="satisfaction">
	<fieldset class="form-group">

		<label class="" for="age">1) Quel âge avez-vous ?</label>
		<div class="radio">
		   <label class="radio-inline"><input type="radio" name="age" value="agemoins18" id="moins18" data-toggle="radio" required>Moins de 18 ans</label>
		   <label class="radio-inline"><input type="radio" name="age" value="age1844" id="medium18-44" data-toggle="radio">18-44 ans</label>
		   <label class="radio-inline"><input type="radio" name="age" value="age4565" id="medium45-65" data-toggle="radio">45-65 ans</label>
		   <label class="radio-inline"><input type="radio" name="age" value="age6675" id="plus65" data-toggle="radio">66-75 ans</label>
		   <label class="radio-inline"><input type="radio" name="age" value="ageplus75" id="plus75" data-toggle="radio">Plus de 75 ans</label>
		</div>
		
		<label class="" for="sexe">2) Etes-vous ?</label> 
		<div class="radio">
		   <label class="radio-inline"><input type="radio" name="sexe" value="sexef" id="femme" data-toggle="radio" required>Une femme</label>
		   <label class="radio-inline"><input type="radio" name="sexe" value="sexem" id="homme" data-toggle="radio">Un homme</label>
		</div>
		
		<label class="" for="diabete">3) Etes-vous diabétique ?</label>
		<div class="radio">
			<label class="radio-inline"><input type="radio" name="diabete" value="diabetenon" id="non" data-toggle="radio" required>Non</label>
			<label class="radio-inline"><input type="radio" name="diabete" value="diabetetype1" id="type1" data-toggle="radio">de Type 1</label> 
			<label class="radio-inline"><input type="radio" name="diabete" value="diabetetype2" id="type2" data-toggle="radio">de Type 2</label> 
	   </div>
	   
	   <label class="" for="aspect">4) Que pensez-vous de l'aspect général du site ? (couleurs, style)</label>
	   <div class="radio">
		   <label class="radio-inline"><input type="radio" name="aspect" value="aspectmauvais" id="mauvais" data-toggle="radio" required>Mauvais</label>
		   <label class="radio-inline"><input type="radio" name="aspect" value="aspectmoyen" id="moyen" data-toggle="radio">Moyen</label>
		   <label class="radio-inline"><input type="radio" name="aspect" value="aspectbon" id="bon" data-toggle="radio">Bon</label>
		   <label class="radio-inline"><input type="radio" name="aspect" value="aspecttresbon" id="tresbon" data-toggle="radio">Très bon</label>
	   </div>
	   
	   <label class="" for="acces">5) L'accès aux sujets qui vous intéressent est ?</label><br />
	   <div class="radio">
		   <label class="radio-inline"><input type="radio" name="acces" value="accesimpossible" id="impossible" data-toggle="radio" required>Impossible</label>
		   <label class="radio-inline"><input type="radio" name="acces" value="accesdifficile" id="difficile" data-toggle="radio">Difficile</label>
		   <label class="radio-inline"><input type="radio" name="acces" value="accesfacile" id="facile" data-toggle="radio">Facile</label>
		</div>

		<label class="" for="materiel">6) De quel matériel connecté disposez-vous ? (parmi smartphone, tablette, ordinateur)</label>
		<div class="radio">
			<label class="radio-inline"><input type="radio" name="materiel" value="materiel0" id="0" data-toggle="radio" required>Aucun</label>
		   <label class="radio-inline"><input type="radio" name="materiel" value="materiel1" id="1" data-toggle="radio">1 seul</label>
		   <label class="radio-inline"><input type="radio" name="materiel" value="materiel2" id="2" data-toggle="radio">2</label>
		   <label class="radio-inline"><input type="radio" name="materiel" value="materiel3" id="3" data-toggle="radio">Les 3</label>
		</div>

		<label class="" for="formulation">7) La formulation des questions est-elle ?</label>
		<div class="radio">
			<label class="radio-inline"><input type="radio" name="formulation" value="formulationincomprehensible" id="formulationincomprehensible" data-toggle="radio" required>Incompréhensible</label>
		   <label class="radio-inline"><input type="radio" name="formulation" value="formulationdifficile" id="formulationdifficile" data-toggle="radio">Difficile</label>
		   <label class="radio-inline"><input type="radio" name="formulation" value="formulationcorrecte" id="formulationcorrecte" data-toggle="radio">Correcte</label>
		  <label class="radio-inline"><input type="radio" name="formulation" value="formulationclaire" id="formulationclaire" data-toggle="radio">Claire</label>
	   </div>
	   
	   <label class="" for="reponses">8) Les réponses sont-elles ?</label>
	   <div class="radio">
		   <label class="radio-inline"><input type="radio" name="reponses" value="reponsesincomprehensible" id="qualite_incomprehensible" data-toggle="radio" required>Incompréhensibles</label>
		   <label class="radio-inline"><input type="radio" name="reponses" value="reponsesdifficile" id="qualite_difficile" data-toggle="radio">Passages difficiles</label>
		   <label class="radio-inline"><input type="radio" name="reponses" value="reponsesfacile" id="qualite_facile" data-toggle="radio">Faciles à comprendre</label>
	   </div>
	   
	    <label class="" for="longueur">9) La longueur d'un quiz est-elle ?</label>
		<div class="radio">
		   <label class="radio-inline"><input type="radio" name="longueur" value="longueurcourte" id="courte" data-toggle="radio" required>Trop courte</label>
		   <label class="radio-inline"><input type="radio" name="longueur" value="longueursatisfaisante" id="satisfaisante" data-toggle="radio">Bien calibrée</label>
		   <label class="radio-inline"><input type="radio" name="longueur" value="longueurlongue" id="longue" data-toggle="radio">Trop longue</label>
	   </div>
	   
	    <label class="" for="interet">10) Avez-vous enrichi vos connaissances sur la maladie diabétique ?</label>
		<div class="radio">
		   <label class="radio-inline"><input type="radio" name="interet" value="interetpasdutout" id="interet_pasdutout" data-toggle="radio" required>Pas du tout</label>
		   <label class="radio-inline"><input type="radio" name="interet" value="interetpasvraiment" id="interet_pasvraiment" data-toggle="radio">Pas vraiment</label>
		   <label class="radio-inline"><input type="radio" name="interet" value="interetplutot" id="interet_plutot" data-toggle="radio">Plutôt</label>
		   <label class="radio-inline"><input type="radio" name="interet" value="interettoutafait" id="interet_toutafait" data-toggle="radio">Tout à fait</label>
		</div>
		
		 <label class="" for="preoccupations">11) Les questions faisaient-elles partie de vos préoccupations ?</label>
		 <div class="radio">
			<label class="radio-inline"><input type="radio" name="preoccupations" value="preoccupationspasdutout" id="preoccupations_pasdutout" data-toggle="radio" required>Pas du tout</label>
		   <label class="radio-inline"><input type="radio" name="preoccupations" value="preoccupationspasvraiment" id="preoccupations_pasvraiment" data-toggle="radio">Pas vraiment</label>
		   <label class="radio-inline"><input type="radio" name="preoccupations" value="preoccupationsplutot" id="preoccupations_plutot" data-toggle="radio">Plutôt</label>
		   <label class="radio-inline"><input type="radio" name="preoccupations" value="preoccupationstoutafait" id="preoccupations_toutafait" data-toggle="radio">Tout à fait</label>
		</div>
		
		 <label class="" for="futur">12) Souhaitez-vous voir ce projet perdurer ou évoluer ?</label>
		 <div class="radio">
			<label class="radio-inline"><input type="radio" name="futur" value="futursansinteret" id="perdurer_sansinteret" data-toggle="radio" required>Sans intérêt</label>
		   <label class="radio-inline"><input type="radio" name="futur" value="futurameliorer" id="perdurer_ameliorer" data-toggle="radio">A améliorer</label>
		   <label class="radio-inline"><input type="radio" name="futur" value="futurtoutafait" id="perdurer_toutafait" data-toggle="radio">Tout à fait</label>
	     </div>
	</fieldset>
	   
	   <!--theme du quiz fait avant l'éval-->
	   <input type="hidden" name="theme" value="<?php echo $_SESSION['theme'];?>">
	   <input type="submit" class="btn btn-couleur btn-hg shadow-hvr mx-auto" value="Terminer le questionnaire" id="envoyer">
</form>