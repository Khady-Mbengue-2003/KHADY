<?php

class Personne {
    private int $id;
    private string $nom;
    private string $email;

    public function __construct(int $id, string $nom, string $email) {
        $this->id    = $id;
        $this->nom   = $nom;
        $this->email = $email;
    }

    public function getId(): int       { return $this->id; }
    public function getNom(): string   { return $this->nom; }
    public function getEmail(): string { return $this->email; }

    public function setId(int $id): void         { $this->id = $id; }
    public function setNom(string $nom): void     { $this->nom = $nom; }
    public function setEmail(string $email): void { $this->email = $email; }

    public function afficherInfos(): void {
        echo "ID: {$this->id} | Nom: {$this->nom} | Email: {$this->email}<br>";
    }
}

interface Authentifiable {
    public function seConnecter(): void;
}

interface Affichable {
    public function afficher(): void;
}

abstract class Utilisateur extends Personne implements Authentifiable, Affichable {
    protected string $login;
    protected string $motDePasse;
    private static int $nombreUtilisateurs = 0;

    public function __construct(int $id, string $nom, string $email,
                                string $login, string $motDePasse) {
        parent::__construct($id, $nom, $email);
        $this->login      = $login;
        $this->motDePasse = $motDePasse;
        self::$nombreUtilisateurs++;
    }

    public function seConnecter(): void {
        echo "Connexion de [{$this->login}] réussie.<br>";
    }

    public static function afficherNombre(): void {
        echo "Nombre total d'utilisateurs : " . self::$nombreUtilisateurs . "<br>";
    }

    abstract public function afficherRole(): void;
}

class Client extends Utilisateur {
    const TAUX_SIMPLE  = 0.05;
    const TAUX_PREMIUM = 0.15;
    private string $typeClient;

    public function __construct(int $id, string $nom, string $email,
                                string $login, string $motDePasse,
                                string $typeClient = "simple") {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->typeClient = $typeClient;
    }

    public function calculerReduction(float $montant): float {
        $taux = ($this->typeClient === "premium")
            ? self::TAUX_PREMIUM : self::TAUX_SIMPLE;
        return $montant * $taux;
    }

    public function afficherInfos(): void {
        parent::afficherInfos();
        echo "Type client : {$this->typeClient}<br>";
    }

    public function afficherRole(): void {
        echo "Rôle : Client ({$this->typeClient})<br>";
    }

    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
    }
}

class Employe extends Utilisateur {
    private float $salaire;

    public function __construct(int $id, string $nom, string $email,
                                string $login, string $motDePasse, float $salaire) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->salaire = $salaire;
    }

    public function calculerSalaireAnnuel(): float {
        return $this->salaire * 12;
    }

    public function afficherRole(): void {
        echo "Rôle : Employé<br>";
    }

    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
        echo "Salaire mensuel : {$this->salaire} FCFA<br>";
    }
}

class Administrateur extends Utilisateur {
    public function __construct(int $id, string $nom, string $email,
                                string $login, string $motDePasse) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
    }

    public function supprimerUtilisateur(Utilisateur $u): void {
        echo "Utilisateur [{$u->getNom()}] supprimé par l'admin.<br>";
    }

    public function afficherRole(): void {
        echo "Rôle : Administrateur<br>";
    }

    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
    }
}

function afficherUtilisateur(Affichable $u): void {
    $u->afficher();
}

// ===== TESTS =====
echo "<h2>CLIENT</h2>";
$client = new Client(1, "Amadou Diallo", "amadou@mail.com", "amadou", "1234", "premium");
$client->afficherInfos();
$client->seConnecter();
$reduction = $client->calculerReduction(50000);
echo "Réduction : {$reduction} FCFA<br>";

echo "<h2>EMPLOYÉ</h2>";
$employe = new Employe(2, "Fatou Sow", "fatou@mail.com", "fatou", "abcd", 300000);
$employe->afficherInfos();
$employe->seConnecter();
echo "Salaire annuel : " . $employe->calculerSalaireAnnuel() . " FCFA<br>";

echo "<h2>ADMINISTRATEUR</h2>";
$admin = new Administrateur(3, "Mamadou Ba", "admin@mail.com", "admin", "admin123");
$admin->afficherInfos();
$admin->seConnecter();
$admin->supprimerUtilisateur($client);

echo "<h2>POLYMORPHISME</h2>";
afficherUtilisateur($client);
echo "<hr>";
afficherUtilisateur($employe);
echo "<hr>";
afficherUtilisateur($admin);

echo "<h2>STATIQUE</h2>";
Utilisateur::afficherNombre


