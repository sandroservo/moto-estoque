<?php
    session_start();
    ob_start();
    
    require_once './_class/AutoLoad.php';
    $DB = new Database();
    $Ferraments = new Ferraments();
    
    echo $Ferraments->NextNFe($Ferraments->GetConfigNFe('config_nfe_ambiente'), $Ferraments->GetConfigNFe('config_nfe_serie'));
    
    
?>