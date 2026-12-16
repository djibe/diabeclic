<?php if (!isset($_SESSION['compteur_visiteurs'])){
	$compteurindex= fopen('compteur.txt', 'r+');  //ouvre le fichier
	$pagesvues= fgets($compteurindex);			//on lit la 1e ligne
	$pagesvues++;								//et on incrémente de 1
	$_SESSION['compteur_visiteurs'] = $pagesvues;
	fseek($compteurindex, 0); 		//replace curseur au début du fichier
	fputs($compteurindex, $pagesvues); //on écrit le nouveau nombre de pages vues
	fclose($compteurindex);  //on quitte le compteur
	
	error_reporting(E_ALL);
	ini_set('display_errors',1);
}?>
<!DOCTYPE html>
<html lang="fr" <?php if (isset($html_microdata)){echo $html_microdata;}?> >
<head prefix="og: http://ogp.me/ns#">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $titre;?></title>
  <meta name="description" content="<?php echo $meta_description;?>"><!-- DESC 160 -->
  <meta name="robots" content="<?php echo $meta_robots;?>">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="DiabeClic">
  <meta name="author" content="Jean-Baptiste FRON">
  <meta name="msvalidate.01" content="87E3CA63F8BC6C22823D666B1378E2D9">

  <meta property="fb:app_id" content="1167200500072267"><!-- FB app page about section-->
  <meta property="og:site_name" content="DiabeClic, mieux vivre avec un diabète de type 2">
  <meta property="og:title" content="<?php echo $titre;?>">
  <meta property="og:description" content="<?php echo $meta_description;?>">
  <meta property="og:url"
    content="<?php if (isset($meta_canonical)){echo $meta_canonical;}else{echo 'https://www.diabeclic.com'.$_SERVER['REQUEST_URI'];}?>">
  <meta property="og:type"
    content="<?php if($_SERVER["REQUEST_URI"] == "/" OR $_SERVER["REQUEST_URI"] == "/index.php"){echo 'website';}else{echo 'article';}?>">
  <meta property="article:author" content="https://www.facebook.com/jeanbaptiste.fron">
  <meta property="article:publisher" content="https://www.facebook.com/jeanbaptiste.fron">
  <meta property="og:locale" content="fr_FR">
  <meta property="og:image"
    content="<?php if (isset($meta_ogimage)){echo 'https://www.diabeclic.com/img/'.$meta_ogimage;}else{echo 'https://www.diabeclic.com/img/og-image.jpg';}?>">
  <meta property="og:image:width" content="<?php if (isset($meta_ogwidth)){echo $meta_ogwidth;}else{echo '1563';}?>">
  <meta property="og:image:height" content="<?php if (isset($meta_ogheight)){echo $meta_ogheight;}else{echo '818';}?>">

  <link rel="apple-touch-icon" sizes="180x180" href="/img/apple-touch-icon.png">
  <link rel="icon" type="image/png" href="/img/favicon-32x32.png" sizes="32x32">
  <link rel="manifest" href="/img/manifest.json">
  <link rel="mask-icon" href="/img/safari-pinned-tab.svg" color="#fb326f">
  <link rel="shortcut icon" href="/img/favicon.ico">
  <meta name="msapplication-config" content="/img/browserconfig.xml">
  <meta name="theme-color" content="#ffffff">
  <link rel="canonical" href="<?php if (isset($meta_canonical)){echo $meta_canonical;}else{echo 'https://www.diabeclic.com'.$_SERVER['REQUEST_URI'];}?>">
  <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
  <link rel="preconnect" href="https://cdn.jsdelivr.net/" crossorigin>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" crossorigin>

  <?php if (stripos($_SERVER['REQUEST_URI'], 'suivi-du-diabete') OR stripos($_SERVER['REQUEST_URI'], 'vueSuivi.php')){
			echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Icons" crossorigin>';
			echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:weight@300;400;500&display=swap" crossorigin>';
			// echo '<link rel="stylesheet" href="css/material2.min.css">';
			echo '<link rel="stylesheet" href="/css/material2.min.css">';
		}else if (isset($css)){
			echo '<link rel="stylesheet" href="/css/'.$css.'.min.css">';
		}else{
			echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" crossorigin>';
			//echo '<link rel="stylesheet" href="css/updated-paperkit2.css">';
			echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/paper-kit-2@2.1.0/assets/css/paper-kit.min.css" crossorigin>';
			echo '<link rel="stylesheet" href="/css/diabeclic.min.css">'; // no / when local
		}
		
		if (isset($style)){
			echo '<style>'. $style .'</style>';
		}
		?>
</head>
<!-- The #page-top ID is part of the scrolling feature - the data-spy and data-target are part of the built-in Bootstrap scrollspy function -->
<body id="<?php
		if((stripos($_SERVER['REQUEST_URI'], 'quiz')) OR (stripos($_SERVER['REQUEST_URI'], 'questionnaire')) OR (stripos($_SERVER['REQUEST_URI'], 'questionnaire-fin')) OR (stripos($_SERVER['REQUEST_URI'], 'reponse')) OR (stripos($_SERVER['REQUEST_URI'], 'resultats'))){
			echo 'quiz';
		}elseif(stripos($_SERVER['REQUEST_URI'], 'education')){
			echo 'liste';
		}elseif(stripos($_SERVER['REQUEST_URI'], 'findrisc') OR (stripos($_SERVER['REQUEST_URI'], 'ipaq')) OR (stripos($_SERVER['REQUEST_URI'], 'hypoglycemie'))){
			echo 'outils';
		}else{
			echo 'page-top';
		}
		?>" data-spy="scroll" data-target="<?php echo '.navbar';?>">

  <!--NAV-->
  <?php include 'nav.inc.php';?>

  <!--body content-->
  <?php echo $contenu;?>

  <!--footer-->
  <?php include 'footer.inc.php';?>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.bundle.min.js" crossorigin defer></script>
  <?php if (stripos($_SERVER['REQUEST_URI'], 'suivi-du-diabete') OR stripos($_SERVER['REQUEST_URI'], 'vueSuivi.php')){echo '<script src="https://cdn.jsdelivr.net/npm/daemonite-material@4.1.1/js/material.min.js" crossorigin defer></script>';}?>
  <!--<script src="/js/paperkit.js"></script>-->
  <script src="/js/diabeclic.min.js" defer>
  </script>
  <?php if (stripos($_SERVER['REQUEST_URI'], 'questionnaire-stop-bang') OR stripos($_SERVER['REQUEST_URI'], 'vueSTOPBANG.php') OR stripos($_SERVER['REQUEST_URI'], 'findrisc') OR stripos($_SERVER['REQUEST_URI'], 'vueFindrisc.php')){echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap-switch@3.3.4/dist/js/bootstrap-switch.min.js" crossorigin defer></script><script src="https://cdn.jsdelivr.net/npm/bootstrap-touchspin@4.2.5/dist/jquery.bootstrap-touchspin.min.js" crossorigin defer></script>';}?>
</body>
</html>