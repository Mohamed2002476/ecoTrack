<?php
/**
 * EcoTrack - Modèle Transport
 * Gestion des opérations CRUD pour l'entité Transport
 */

class Transport {
    private $conn;
    private $table_name = "Transport";

    // Propriétés
    public $id_transport;
    public $type_transport;
    public $depart;
    public $destination;
    public $date_heure_depart;
    public $date_heure_arrivee;
    public $tarif;
    public $commentaire;
    public $matricule_voiture;
    public $marque;
    public $couleur;
    public $place_dispo;
    public $statut;
    public $id_user;

    /**
     * Constructeur
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Récupérer tous les transports
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY date_heure_depart DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Récupérer un transport par ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_transport = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Créer un nouveau transport
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (type_transport, depart, destination, date_heure_depart, date_heure_arrivee, 
                   tarif, commentaire, matricule_voiture, marque, couleur, place_dispo, statut, id_user)
                  VALUES 
                  (:type_transport, :depart, :destination, :date_heure_depart, :date_heure_arrivee,
                   :tarif, :commentaire, :matricule_voiture, :marque, :couleur, :place_dispo, :statut, :id_user)";

        $stmt = $this->conn->prepare($query);

        // Nettoyage des données
        $this->type_transport = htmlspecialchars(strip_tags($this->type_transport));
        $this->depart = htmlspecialchars(strip_tags($this->depart));
        $this->destination = htmlspecialchars(strip_tags($this->destination));

        // Binding des paramètres
        $stmt->bindParam(':type_transport', $this->type_transport);
        $stmt->bindParam(':depart', $this->depart);
        $stmt->bindParam(':destination', $this->destination);
        $stmt->bindParam(':date_heure_depart', $this->date_heure_depart);
        $stmt->bindParam(':date_heure_arrivee', $this->date_heure_arrivee);
        $stmt->bindParam(':tarif', $this->tarif);
        $stmt->bindParam(':commentaire', $this->commentaire);
        $stmt->bindParam(':matricule_voiture', $this->matricule_voiture);
        $stmt->bindParam(':marque', $this->marque);
        $stmt->bindParam(':couleur', $this->couleur);
        $stmt->bindParam(':place_dispo', $this->place_dispo);
        $stmt->bindParam(':statut', $this->statut);
        $stmt->bindParam(':id_user', $this->id_user);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Mettre à jour un transport
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET type_transport = :type_transport,
                      depart = :depart,
                      destination = :destination,
                      date_heure_depart = :date_heure_depart,
                      date_heure_arrivee = :date_heure_arrivee,
                      tarif = :tarif,
                      commentaire = :commentaire,
                      matricule_voiture = :matricule_voiture,
                      marque = :marque,
                      couleur = :couleur,
                      place_dispo = :place_dispo,
                      statut = :statut,
                      id_user = :id_user
                  WHERE id_transport = :id";

        $stmt = $this->conn->prepare($query);

        // Nettoyage
        $this->type_transport = htmlspecialchars(strip_tags($this->type_transport));
        $this->depart = htmlspecialchars(strip_tags($this->depart));
        $this->destination = htmlspecialchars(strip_tags($this->destination));
        $this->id_transport = htmlspecialchars(strip_tags($this->id_transport));

        // Binding
        $stmt->bindParam(':type_transport', $this->type_transport);
        $stmt->bindParam(':depart', $this->depart);
        $stmt->bindParam(':destination', $this->destination);
        $stmt->bindParam(':date_heure_depart', $this->date_heure_depart);
        $stmt->bindParam(':date_heure_arrivee', $this->date_heure_arrivee);
        $stmt->bindParam(':tarif', $this->tarif);
        $stmt->bindParam(':commentaire', $this->commentaire);
        $stmt->bindParam(':matricule_voiture', $this->matricule_voiture);
        $stmt->bindParam(':marque', $this->marque);
        $stmt->bindParam(':couleur', $this->couleur);
        $stmt->bindParam(':place_dispo', $this->place_dispo);
        $stmt->bindParam(':statut', $this->statut);
        $stmt->bindParam(':id_user', $this->id_user);
        $stmt->bindParam(':id', $this->id_transport);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Supprimer un transport
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_transport = :id";
        $stmt = $this->conn->prepare($query);
        $this->id_transport = htmlspecialchars(strip_tags($this->id_transport));
        $stmt->bindParam(':id', $this->id_transport);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Rechercher des transports
     */
    public function search($depart = null, $destination = null, $type = null, $date = null) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE 1=1";
        
        if($depart) {
            $query .= " AND depart LIKE :depart";
        }
        if($destination) {
            $query .= " AND destination LIKE :destination";
        }
        if($type) {
            $query .= " AND type_transport = :type";
        }
        if($date) {
            $query .= " AND DATE(date_heure_depart) = :date";
        }
        
        $query .= " AND (statut = 'disponible' OR statut IS NULL) ORDER BY date_heure_depart DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if($depart) {
            $depart_param = "%{$depart}%";
            $stmt->bindParam(':depart', $depart_param);
        }
        if($destination) {
            $destination_param = "%{$destination}%";
            $stmt->bindParam(':destination', $destination_param);
        }
        if($type) {
            $stmt->bindParam(':type', $type);
        }
        if($date) {
            $stmt->bindParam(':date', $date);
        }
        
        $stmt->execute();
        return $stmt;
    }

    /**
     * Vérifier la disponibilité
     */
    public function checkAvailability($id, $nbr_places) {
        $transport = $this->getById($id);
        
        if(!$transport) {
            return false;
        }
        
        // Si pas de places définies (Bus, Vélo), toujours disponible
        if($transport['place_dispo'] === null) {
            return true;
        }
        
        // Vérifier si assez de places
        if($transport['place_dispo'] >= $nbr_places && $transport['statut'] == 'disponible') {
            return true;
        }
        
        return false;
    }

    /**
     * Mettre à jour les places disponibles
     */
    public function updatePlaces($id, $nbr_places_reservees) {
        $transport = $this->getById($id);
        
        if(!$transport || $transport['place_dispo'] === null) {
            return false;
        }
        
        $nouvelles_places = $transport['place_dispo'] - $nbr_places_reservees;
        $nouveau_statut = $nouvelles_places <= 0 ? 'complet' : 'disponible';
        
        $query = "UPDATE " . $this->table_name . " 
                  SET place_dispo = :places, statut = :statut 
                  WHERE id_transport = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':places', $nouvelles_places);
        $stmt->bindParam(':statut', $nouveau_statut);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
}
?>
