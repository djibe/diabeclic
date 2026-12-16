<?php
session_start();
require 'theme.inc.php';
require_once 'modele/modele.php';
require_once 'controleur/controleur.php';

//VARIABLES DE LA PAGE
$html_microdata = 'itemscope itemtype="https://schema.org/FAQPage"';
$titre = 'Connaissances validées sur '.$_SESSION['titre'];
$meta_robots= 'index, follow';
$meta_description = ''.$_SESSION['titre'].' au cours du diabète. Les informations fiables et les recommandations médicales pour les patients avec un diabète type 2';
$meta_keywords= 'éducation thérapeutique, ETP, diabète, diabétique, type 2';
?>

<?php ob_start();?>

<!--Section LISTE R-->

<section class="container-fluid bg-light">
	<div class="row bandeau bg-<?php echo $_SESSION['theme'];?>">
		<div class="col-xl-6 mx-auto text-center">
		<!--<i class="icone-mail icone-vueliste text-white fa <?php echo $_SESSION['icone-theme'];?>"></i>-->
			<h1><?php echo $_SESSION['titre-liste'];?></h1>
			<h2 class="ml-2"><?php echo $_SESSION['soustitre-liste'];?></h2>
		</div>
	</div><!--bandeau-->	
	<div class="row">
		<div class="col-md-10 col-xl-6 mx-auto">
			<div id="accordion-vueliste"><!--accordion-->
		<?php
			$reponse = $bdd->query('SELECT id_question, theme, intitule,bonne_reponse,correction, date_modification, profil,
					sources1.source_nom as source_nom1, sources1.source_http as source_http1, 
					sources2.source_nom as source_nom2, sources2.source_http as source_http2,
					sources3.source_nom as source_nom3, sources3.source_http as source_http3
					FROM questions
					LEFT JOIN sources as sources1 ON questions.id_source1=sources1.id_source
					LEFT JOIN sources as sources2 ON questions.id_source2=sources2.id_source
					LEFT JOIN sources as sources3 ON questions.id_source3=sources3.id_source 
					WHERE theme="'.$_GET['theme'].'" ORDER BY id_question');
					$donnees = $reponse->fetchAll();

					//boucle d'affichage de la liste des Q/R
					$c = 1;
					foreach($donnees as $row){
						if ($row['bonne_reponse'] == 1){
							$bonne_reponse = 'Vrai  <i class="fa fa-check fa-2x ml-2"></i>';
							$couleurReponse = "text-success";
						}else{
							$bonne_reponse = 'Faux  <i class="fa fa-times fa-2x ml-2"></i>';
							$couleurReponse = "text-danger";
						}
						if ((isset($row['profil'])) AND (!empty($row['profil']))){
							$profil = '<p class="">Question réservée aux patients avec '.$row['profil'].' .</p>';
						}else{
							$profil = false;
						}
						//line 61 : wow fadeIn delay-'.$c.'
						echo '<article itemscope itemprop="mainEntity" itemtype="https://schema.org/Question" class="card card-body py-1 mb-2">
								<h3 itemprop="name" class="collapsed" data-toggle="collapse" data-target="#id-'.$row['id_question'].'" aria-expanded="false">'.$c.' - '.$row['intitule'].' ?</h3>
								<div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer" id="id-'.$row['id_question'].'" class="collapse" data-parent="#accordion-vueliste">
									<p class="text-center lead font-weight-bold '.$couleurReponse.' ">'.$bonne_reponse.'</p>
									'.$profil.'
									<p itemprop="text" class="text-block">'.str_replace('\n', '<br>', nl2br($row['correction'], false)).'</p>
									<hr>
									<ul class="list-unstyled text-center liste-sources">
										<li class="text-'.$_SESSION['theme'].'">Dernière modification le '. date("d/m/Y", strtotime($row['date_modification'])).'</li>
										<li><a href="'. $row['source_http1'] .'" target="_blank" rel="nofollow noopener">'. $row['source_nom1'] .'</a></li>';
										if(!empty($row['source_nom2'])){echo '<li><a href="'. $row['source_http2'].'" target="_blank" rel="nofollow noopener">'. $row['source_nom2'].'</a></li>';}
										if(!empty($row['source_nom3'])){echo '<li><a href="'. $row['source_http3'].'" target="_blank" rel="nofollow noopener">'. $row['source_nom3'].'</a></li>';}
								echo '
									</ul>
								</div>
							</article>';
						$c++;
					}
					$reponse->closeCursor();?>
			</div>
			<div class="d-flex justify-content-center my-5">
				<a href="/" class="btn btn-secondary ripple">Retourner à l'accueil</a>
				<a href="/#liste" class="ml-2 btn btn-primary ripple">Voir d'autres thèmes</a>
			</div>
		</div>
	</div><!--row-->
</section>
<?php $contenu = ob_get_clean(); ?>
<?php require 'gabarit.php'; ?>