<!-- Navigation menu -->
<nav class="navbar fixed-top navbar-expand-lg bg-primary" id="navbarTop" <?php if($_SERVER["REQUEST_URI"] == "/" OR $_SERVER["REQUEST_URI"] == "/index.php"){echo 'style="box-shadow:none"' ;}?>>
    <a class="navbar-brand page-scroll link-noicon" href="https://www.diabeclic.com">DiabeClic</a>
	<span class="navbar-text d-none d-md-flex">S'informer sur le diabète <span class="d-none d-lg-flex">&nbsp;type 2</span></span>
	<button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbar-menu" aria-label="menu"><i class="fa fa-bars"></i></button>
	<div class="collapse navbar-collapse" id="navbar-menu">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item hvr-push">
                <a class="nav-link page-scroll" href="<?php if($_SERVER["REQUEST_URI"] == "/" OR $_SERVER["REQUEST_URI"] == "/index.php"){echo '#page-top';}else{echo '/';}?>"><i class="fa fa-home fa-1x"></i>&nbsp; Accueil</a>
            </li>
			<li class="nav-item hvr-push">
                <a class="nav-link page-scroll" href="<?php if($_SERVER["REQUEST_URI"] == "/" OR $_SERVER["REQUEST_URI"] == "/index.php" OR (stripos($_SERVER['REQUEST_URI'], '/')) OR (stripos($_SERVER['REQUEST_URI'], 'quiz')) OR (stripos($_SERVER['REQUEST_URI'], 'reponse')) OR (stripos($_SERVER['REQUEST_URI'], 'questionnaire')) OR (stripos($_SERVER['REQUEST_URI'], 'questionnaire-fin')) OR (stripos($_SERVER['REQUEST_URI'], 'resultats')) OR (stripos($_SERVER['REQUEST_URI'], 'vuePre_Quiz.php'))){echo '#quiz';}else{echo '/#quiz';}?>"><i class="fa fa-question-circle fa-1x"></i>&nbsp; Quiz</a>
            </li>
            <li class="nav-item hvr-push">
                <a class="nav-link page-scroll" href="<?php if($_SERVER["REQUEST_URI"] == "/" OR $_SERVER["REQUEST_URI"] == "/index.php" OR (stripos($_SERVER['REQUEST_URI'], 'education'))){echo '#liste';}else{echo '/#liste';}?>"><i class="fa fa-book fa-1x"></i>&nbsp; Éducation</a>
            </li>
			<li class="nav-item hvr-push">
                <a class="nav-link page-scroll d-block d-sm-none d-md-block" href="<?php if($_SERVER["REQUEST_URI"] == "/" OR $_SERVER["REQUEST_URI"] == "/index.php" OR (stripos($_SERVER['REQUEST_URI'], 'findrisc')) OR (stripos($_SERVER['REQUEST_URI'], 'ipaq')) OR (stripos($_SERVER['REQUEST_URI'], 'hypoglycemie'))){echo '#outils';}else{echo '/#outils';}?>"><i class="fa fa-cogs fa-1x"></i>&nbsp; Nos Outils</a>
			</li>
			<li class="nav-item hvr-push d-none d-md-block d-lg-none">
				<a class="nav-link page-scroll " href="/#outils"><i class="fa fa-cogs fa-1x"></i>&nbsp; Outils</a>
			</li>
			<li class="nav-item hvr-push">
                <a class="nav-link page-scroll" href="<?php if($_SERVER["REQUEST_URI"] == "/" OR $_SERVER["REQUEST_URI"] == "/index.php"){echo '#contact';}else{echo '/#contact';}?>"><i class="fa fa-comment fa-1x"></i>&nbsp; Contact</a>
            </li>	
        </ul>
    </div>
</nav>