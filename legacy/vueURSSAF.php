<?php
session_start();
?>

<?php 
$titre = 'Générer le libellé bancaire pour faire un virement à l\'URSSAF';
$meta_robots= 'noindex, follow';
$meta_description = "Générer le libellé pour effectuer un virement à l'URSSAF";
$meta_keywords= '';
?>

<?php ob_start();?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/1.6.0/clipboard.min.js"></script>
<script>new Clipboard('.btn');</script>

<!--Section QUIZ R-->
<section class="container-fluid bg-gris" id="quiz">
	<div class="row bandeau">
		<div class="col">
			<h1 class="display-1 text-center">Virement à l'URSSAF</h1>
		</div>
	</div><!--row-->
	
	<div class="row my-4">
		<div class="mx-auto col-12 col-md-10 col-lg-6">
			<div class="card">
				<div class="card-body">
					<p class="lead m-2">Ce formulaire édite le commentaire que vous devez associer à votre virement de l'URSSAF Nord-Pas-de-Calais. Vous n'avez plus qu'à le coller dans le champs prévu sur votre site bancaire.</p>
					
					<form class="py-4 px-2" method="POST">
						<div class="form-group row">
							<label for="annee" class="col-sm-2 col-form-label">Année</label>
							<div class="col-sm-10 col-lg-5">
								<input type="number" min="2015" max="2020" step="1" pattern="^\d{4}$" step="1" name="annee" class="form-control" id="annee" value="2017" autofocus>
							</div>
						</div>
						
						<div class="form-group row">
							<label for="trimestre" class="col-sm-2 col-form-label">Trimestre</label>
							<div class="col-sm-10 col-lg-5">
								<select required class="form-control" name="trimestre"  id="trimestre" oninput="setCustomValidity('')" oninvalid="setCustomValidity('Veuillez sélectionner le trimestre correspondant')">
								   <option value="" disabled selected>Sélectionner le trimestre</option>
								   <option value="10">1er trimestre</option>
								   <option value="20">2e trimestre</option>
								   <option value="30">3e trimestre</option>
								   <option value="40">4e trimestre</option>
								   <option value="62">Régularisation annuelle</option>
								</select>
							</div>
						</div>
						
						<div class="form-group row">
							<label for="siret" class="col-sm-2 col-form-label">Siret</label>
							<div class="col-sm-10 col-lg-5">
								<input type="text" class="form-control" name="siret" id="siret" placeholder="Votre numéro de Siret" pattern="^\d{14}$" title="Votre Siret contient 14 chiffres" required oninput="setCustomValidity('')" oninvalid="setCustomValidity('Merci de compléter votre numéro de SIRET de 14 chiffres')">
							</div>
						</div>
						
						<div class="pt-5 text-center">
							<button type="submit" class="btn btn-primary btn-lg shadow-hvr ripple" id="envoyer">
								<i class="fa fa-cog fa-lg" aria-hidden="true"></i>&nbsp;&nbsp; Générer le libellé pour le virement
							</button>
						</div>
					</form>
					
					<div class="row">
					<?php
					if (isset($_POST['siret'])){
						$virement = '99S1'.htmlspecialchars($_POST['annee']).''.htmlspecialchars($_POST['trimestre']).''.htmlspecialchars($_POST['siret']);
						echo '

						<div class="col-10 mx-auto my-4">
							<div class="form-group row">
							<label for="libelle" class="col-sm-2 col-form-label">Libellé</label>
								<div class="col-sm-10">
									<div class="input-group input-group-lg">
										<input type="text" class="form-control" id="cle" value="'.$virement.'">
										<span class="input-group-btn">
									<button class="btn btn-primary" type="button" data-clipboard-target="#cle" title="Copier dans le presse-papier" data-toggle="tooltip" data-placement="right"><i class="fa fa-clipboard"></i></button>
									</span>
									</div>
								</div>
						</div>
						
						<div class="col-12 col-md-10 mx-auto">
							<p class="lead">Coordonnées bancaires URSSAF</p>
							<p>RIB : CDN Lille : 30076 02903 10429600200 91</p>
							<p>IBAN : FR76 3007 6029 0310 4296 0020 091</p>
							<p>BIC : NORDFRPP</p>
							<p>Titulaire du compte : Urssaf de Nord – Pas-de-Calais</p>
						</div>
						';
					}
					?>
					</div>
				</div>
			</div>
		</div>
	</div><!--row-->
</section>

<?php $contenu=ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>