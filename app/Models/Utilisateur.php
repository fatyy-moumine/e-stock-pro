<?php
//classe utilisateure

class Utilisateur extends Personne {
    private string $motDePasse;
    private string $role;


    public function __construct(string $nom,string $prenom,string $email,string $motDePasse,string $role){
        $this->motDePasse=password_hash($motDePasse, PASSWORD_DEFAULT);
        $this->role=$role;
        parent::__construct($nom, $prenom, $email);



    }
      public function getmotDePasse():string{
        return $this->motDePasse;
    }
      public function getrole():string{
        return $this->role;
    }
    
    public function setmotDePasse(string $mdp): void {
        $this->motDePasse = password_hash($mdp, PASSWORD_DEFAULT);
}

    public function estAdmin(): bool {
        return $this->role === 'ADMIN';
    }
     


}