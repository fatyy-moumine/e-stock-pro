<?php
//Classe Produit
class Produit {

    private ?int $id;
    private string $libelle;
    private float $prix = 0;
    private int $quantite = 0;
    private int $seuilAlerte = 5;
    private ?string $categorie;

    public function __construct(
        ?int $id,
        string $libelle,
        float $prix,
        int $quantite,
        int $seuilAlerte,
        ?string $categorie = null
    ) {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->setPrix($prix);
        $this->setQuantite($quantite);
        $this->setSeuilAlerte($seuilAlerte);
        $this->categorie = $categorie;
    }

    public function getId(): ?int { return $this->id; }
    public function getLibelle(): string { return $this->libelle; }
    public function getPrix(): float { return $this->prix; }
    public function getQuantite(): int { return $this->quantite; }
    public function getSeuilAlerte(): int { return $this->seuilAlerte; }
    public function getCategorie(): ?string { return $this->categorie; }

    public function setLibelle(string $libelle): bool {
        if (trim($libelle) === '') {
            return false;
        }
        $this->libelle = $libelle;
        return true;
    }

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

    public function setSeuilAlerte(int $seuilAlerte): bool {
        if ($seuilAlerte < 0) {
            return false;
        }
        $this->seuilAlerte = $seuilAlerte;
        return true;
    }

    public function setCategorie(?string $categorie): void {
        $this->categorie = $categorie;
    }

    public function estEnAlerte(): bool {
        return $this->quantite <= $this->seuilAlerte;
    }

    public function __toString(): string {
        return $this->libelle . ' - ' . $this->prix . ' DH (quantité : ' . $this->quantite . ')';
    }
}