<?php
require_once __DIR__ . "/../modeles/SessionUtilisateur.php";

function exigerConnexion():void{
    if(SessionUtilisateur::estConnecte() === false){
        header("Location: /connexion.php");
        exit();
    }
};
function exigerRole(string $role):void{
    exigerConnexion();
  if(SessionUtilisateur::aLeRole($role) === false){
    http_response_code(403);
      exit('Accès refusé.');
  }
};

?>   