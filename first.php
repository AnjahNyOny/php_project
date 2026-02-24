<?php
    $creneaux = [];
    while (true){
        $ouverture = (int)readline('Entrez l\'heure d\'ouverture : ');
        $fermeture = (int)readline('Entrez l\'heure de fermeture : ');
        if ($ouverture>=$fermeture){
            echo 'error';
        } else {
            $creneaux[] = [$ouverture, $fermeture];
            $action = readline('Voulez-vous ajoutez un nouveau creneaux? (o/n)');
            if ($action === 'n' ){
                break;
            }
        }
    }
    $heure=(int)readline('À quelle allez-vous passer? : ');
    $creneauTrouve = false;

    foreach($creneaux as $creneau){
        if($heure >= $ouverture && $heure <= $fermeture){
            $creneauTrouve = true;
            break;
        }
    }

    if ($creneauTrouve){
        echo 'ouvert';
    }else{
        echo 'fermé';
    }
?> 