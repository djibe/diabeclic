<?php
session_start();
require_once 'modele/modele.php';
?>
	
<?php
if ((isset($_POST['id_source2'])) AND $_POST['id_source2']>0){
	$id_source2 = htmlspecialchars($_POST['id_source2']);
}else{
	$id_source2 = 0;
}

if ((isset($_POST['id_source3'])) AND $_POST['id_source3']>0){
	$id_source3 = htmlspecialchars($_POST['id_source3']);
}else{
	$id_source3 = 0;
}

$req = $bdd->prepare('INSERT INTO questions
(theme,intitule,correction,vf,bonne_reponse,compteur,compteur_bonne_reponse, id_source1, id_source2, id_source3, profil, date_modification)
VALUES (:theme,:intitule,:correction,:vf,:bonne_reponse,:compteur,:compteur_bonne_reponse, :id_source1, :id_source2, :id_source3, :profil, CURDATE())');

$req->execute(array(
'theme'=>htmlspecialchars($_POST['question_theme']),
'intitule'=>htmlspecialchars($_POST['question_intitule']),
'correction'=>$_POST['question_reponse'],
'vf'=>1,
'bonne_reponse'=>htmlspecialchars($_POST['question_bonne_reponse']),
'compteur'=>0,
'compteur_bonne_reponse'=>0,
'id_source1'=>htmlspecialchars($_POST['id_source1']),
'id_source2'=>$id_source2,
'id_source3'=>$id_source3,
'profil'=>htmlspecialchars($_POST['profil'])
));

echo 'la question a été ajoutée';
header('Refresh: 3;URL=vuePoster_question.php');
?>