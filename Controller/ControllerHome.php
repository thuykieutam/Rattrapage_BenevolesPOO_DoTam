<?php

class ControllerHome extends Controller{

//methods
    public function displayBenevole():self{
        $tab = $this->getModel()->findAll();
        $this->getView()->setDatas($tab);
        return $this;
    }

    public function registerBenevole():self{
      
//1) VERIFIER la recéption des Superglobals : isset()
if(isset($_POST['submit'])){
    //2) Vérifier les champs vides : empty()
    
    if(!empty($_POST['nom']) && !empty($_POST['password']) && !empty($_POST['email'])){
        //3) Vérifier le format des données
       $nom = sanitize($_POST['nom']); // (remplace le trim) 
       $email = sanitize($_POST['email']);

        if(filter_var($email, FILTER_VALIDATE_EMAIL)){
        $model = $this->getModel()->setEmail($email);
        if($model->findByEmail() == false) {

            // Vérifier la taille du mot de passe : strlen()
            
            if(strlen($_POST['password']) >= 12){

                // chiffrement du mot de passe : password_hash()
                $password = password_hash($_POST['password'],PASSWORD_DEFAULT);

                $model->setNom($nom)->setPassword($password)->add();
                $this->getView()->setMessage("Bénévole ajouté ");
                }

            else{
                $this->getView()->setMessage("MOT DE PASSE TROP PETIT. MOINS DE 12 CARACTERES");
            }
            }else{
            $this->getView()->setMessage("EMAIL DEJA ENREGISTRE!");
        }
        }else{
            $this->getView()->setMessage("EMAIL PAS AU BON FORMAT !");
        }
    }else{
       $this->getView()->setMessage("REMPLISSEZ TOUS VOS CHAMPS !");
    }
}
return $this;
}
    }
