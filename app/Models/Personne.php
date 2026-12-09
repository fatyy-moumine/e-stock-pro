<?php
abstract class Personne {
    protected string $nom;
    protected string $prenom;
    protected string $email;
    
    public function __construct(string $nom,string $prenom,string $email){
        $this->nom=$nom;
        $this->prenom=$prenom;
        $this->email=$email;
    }
    
    public function getnom():string{
        return $this->nom;
    }
    
    public function getprenom():string{
        return  $this->prenom;
    }
    
    
    public function getemail():string{
        return $this->email;
    }



}




