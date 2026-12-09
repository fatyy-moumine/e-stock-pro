<?php
//Classe Produit
class Produit {

    private int $id;
    private string $libelle;
    private float $prix;
    private int $quantite;
    private int $seuilAlerte;
    private string $categorie;

    public function __construct(
        string $libelle,
        float $prix,
        int $quantite,
        int $seuilAlerte,
        string $categorie="",
        int $id=0
    ) {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->$prix;
        $this->$quantite;
        $this->seuilAlerte=$seuilAlerte;
        $this->categorie = $categorie;
    }
    //getter

    public function getId(): int {
         return $this->id; 
    }
    public function getLibelle(): string { 
        return $this->libelle;
    }
    public function getPrix(): float {
         return $this->prix; 
    }
    public function getQuantite(): int {
         return $this->quantite; 
    }
    public function getSeuilAlerte(): int {
         return $this->seuilAlerte;
    }
    public function getCategorie(): string {
         return $this->categorie;
    }


    //setters
    public function setPrix(float $prix): bool {
        if ($prix <= 0) {
            return false;
        }
        $this->prix = $prix;
        return true;

        
    }

    public function setQuantite(int $quantite): bool {
        if ($quantite < 0) {
            return false;
        }
        $this->quantite = $quantite;
        return true;
    }

    public function estEnAlerte(): bool{
        if($this->quantite<= $this->seuilAlerte){
            return true;

        }
        else{
            return false;
        }
    }

    public function __toString(): string {
        return $this->libelle . ' - ' . $this->prix . ' DH (quantite : ' . $this->quantite . ')';
    }
}
?>