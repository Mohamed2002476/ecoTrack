<?php
/**
 * EcoTrack - Modèle ReservationTransport
 * Gestion des réservations de transport
 */

class ReservationTransport {
    private $conn;
    private $table_name = "ReservationTransport";

    // Propriétés
    public $id_reservation;
    public $id_transport;
    public $id_user;
    public $nbr_places_reservees;
    public $date_reservation;
    public $statut_reservation;
    public $region;
    public $ville;

    /**
     * Constructeur
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Récupérer toutes les réservations
     */
    public function getAll() {
        $query = "SELECT r.*, t.type_transport, t.depart, t.destination, t.date_heure_depart, t.tarif
                  FROM " . $this->table_name . " r
                  LEFT JOIN Transport t ON r.id_transport = t.id_transport
                  ORDER BY r.date_reservation DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Récupérer une réservation par ID
     */
    public function getById($id) {
        $query = "SELECT r.*, t.type_transport, t.depart, t.destination, t.date_heure_depart, t.tarif
                  FROM " . $this->table_name . " r
                  LEFT JOIN Transport t ON r.id_transport = t.id_transport
                  WHERE r.id_reservation = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Récupérer les réservations par transport
     */
    public function getByTransport($id_transport) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE id_transport = :id_transport 
                  ORDER BY date_reservation DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_transport', $id_transport);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Créer une nouvelle réservation
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (id_transport, id_user, nbr_places_reservees, date_reservation, statut_reservation, region, ville)
                  VALUES 
                  (:id_transport, :id_user, :nbr_places_reservees, :date_reservation, :statut_reservation, :region, :ville)";

        $stmt = $this->conn->prepare($query);

        // Nettoyage des données
        $this->id_transport = htmlspecialchars(strip_tags($this->id_transport));
        $this->id_user = htmlspecialchars(strip_tags($this->id_user)); // Added cleaning for id_user
        $this->nbr_places_reservees = htmlspecialchars(strip_tags($this->nbr_places_reservees));
        $this->statut_reservation = htmlspecialchars(strip_tags($this->statut_reservation));

        // Binding des paramètres
        $stmt->bindParam(':id_transport', $this->id_transport);
        $stmt->bindParam(':id_user', $this->id_user); // Added binding for id_user
        $stmt->bindParam(':nbr_places_reservees', $this->nbr_places_reservees);
        $stmt->bindParam(':date_reservation', $this->date_reservation);
        $stmt->bindParam(':statut_reservation', $this->statut_reservation);
        $stmt->bindParam(':region', $this->region);
        $stmt->bindParam(':ville', $this->ville);

        if($stmt->execute()) {
            $this->id_reservation = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    /**
     * Mettre à jour une réservation
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nbr_places_reservees = :nbr_places_reservees,
                      statut_reservation = :statut_reservation,
                      region = :region,
                      ville = :ville
                  WHERE id_reservation = :id";

        $stmt = $this->conn->prepare($query);

        // Nettoyage
        $this->nbr_places_reservees = htmlspecialchars(strip_tags($this->nbr_places_reservees));
        $this->statut_reservation = htmlspecialchars(strip_tags($this->statut_reservation));
        $this->id_reservation = htmlspecialchars(strip_tags($this->id_reservation));

        // Binding
        $stmt->bindParam(':nbr_places_reservees', $this->nbr_places_reservees);
        $stmt->bindParam(':statut_reservation', $this->statut_reservation);
        $stmt->bindParam(':region', $this->region);
        $stmt->bindParam(':ville', $this->ville);
        $stmt->bindParam(':id', $this->id_reservation);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Supprimer une réservation
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_reservation = :id";
        $stmt = $this->conn->prepare($query);
        $this->id_reservation = htmlspecialchars(strip_tags($this->id_reservation));
        $stmt->bindParam(':id', $this->id_reservation);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Confirmer une réservation
     */
    public function confirm($id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET statut_reservation = 'confirmée' 
                  WHERE id_reservation = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Annuler une réservation
     */
    public function cancel($id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET statut_reservation = 'non confirmée' 
                  WHERE id_reservation = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Calculer le nombre total de places réservées pour un transport
     */
    public function getTotalReservedPlaces($id_transport) {
        $query = "SELECT SUM(nbr_places_reservees) as total 
                  FROM " . $this->table_name . " 
                  WHERE id_transport = :id_transport 
                  AND statut_reservation = 'confirmée'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_transport', $id_transport);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    /**
     * Obtenir les statistiques des réservations
     */
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_reservations,
                    SUM(CASE WHEN statut_reservation = 'confirmée' THEN 1 ELSE 0 END) as confirmees,
                    SUM(CASE WHEN statut_reservation = 'non confirmée' THEN 1 ELSE 0 END) as non_confirmees,
                    SUM(nbr_places_reservees) as total_places
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>
