<?php
require_once __DIR__ . '/database.php';

class Faculty {
    public $panelist_id;
    public $first_name;
    public $last_name;
    public $email;
    public $department;
    public $expertise;

    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function addFaculty() {
        $conn = $this->db->connect();
        
        // No need to manually set Date - database handles it with CURRENT_TIMESTAMP
        $sql = "INSERT INTO faculty (first_name, last_name, email, department, expertise)
                VALUES (:first_name, :last_name, :email, :department, :expertise)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':first_name', $this->first_name);
        $stmt->bindParam(':last_name', $this->last_name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':department', $this->department);
        $stmt->bindParam(':expertise', $this->expertise);
        return $stmt->execute();
    }

    public function viewFaculty($filterDate = null) {
        $conn = $this->db->connect();
        
        if ($filterDate !== null) {
            // Filter faculty added on or before the selected date
            // Convert timestamp datetime to Unix timestamp for comparison
            $sql = "SELECT *, UNIX_TIMESTAMP(Date) as date_unix FROM faculty 
                    WHERE UNIX_TIMESTAMP(Date) <= :filterDate 
                    ORDER BY panelist_id DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':filterDate', $filterDate, PDO::PARAM_INT);
        } else {
            // Show all faculty with Unix timestamp conversion
            $sql = "SELECT *, UNIX_TIMESTAMP(Date) as date_unix FROM faculty ORDER BY panelist_id DESC";
            $stmt = $conn->prepare($sql);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

  
    public function getFacultyById($id) {
        $conn = $this->db->connect();
        $sql = "SELECT *, UNIX_TIMESTAMP(Date) as date_unix FROM faculty WHERE panelist_id = :id LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateFaculty($id, $first_name, $last_name, $email, $department, $expertise) {
        $conn = $this->db->connect();
        $sql = "UPDATE faculty 
                SET first_name = :first_name, 
                    last_name = :last_name, 
                    email = :email, 
                    department = :department, 
                    expertise = :expertise 
                WHERE panelist_id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':department', $department);
        $stmt->bindParam(':expertise', $expertise);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteFaculty($id) {
        $conn = $this->db->connect();
        $sql = "DELETE FROM faculty WHERE panelist_id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

  
    public function getFacultyCount($filterDate = null) {
        $conn = $this->db->connect();
        
        if ($filterDate !== null) {
            $sql = "SELECT COUNT(*) AS total FROM faculty WHERE UNIX_TIMESTAMP(Date) <= :filterDate";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':filterDate', $filterDate, PDO::PARAM_INT);
        } else {
            $sql = "SELECT COUNT(*) AS total FROM faculty";
            $stmt = $conn->prepare($sql);
        }
        
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['total'] : 0;
    }
}
?>