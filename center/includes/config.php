<?
session_start();
require_once '../admin/includes/config.php';
$walletBalance = wallet($_SESSION['center']['id']);
define('WALLET_BALANCE',$walletBalance);
define('CENTER_ID',$_SESSION['center']['id']);

class Center {
    public $center_id = null;
    protected $db;
    protected $error = [];
    public $data = []; // To hold center data after loading

    public function __construct($con, $center_id = null) {
        $this->db = $con;
        $this->center_id = $center_id;
    }

    public function getLoggedInCenter() {
        $this->center_id = defined('CENTER_ID') ? CENTER_ID : null;

        if (!$this->center_id) {
            $this->error['msg'] = "CENTER_ID constant not defined.";
            return false;
        }

        return $this->loadCenterDetails() ? $this : false;
    }

    public function loadCenterDetails() {
        if (!$this->center_id) {
            $this->error['msg'] = "Center ID is not set.";
            return false;
        }

        $stmt = $this->db->prepare("SELECT * FROM centers WHERE id = ?");
        if (!$stmt) {
            $this->error['msg'] = "Failed to prepare statement.";
            $this->error['sql_error'] = $this->db->error;
            return false;
        }

        $stmt->bind_param("i", $this->center_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $this->data = $result->fetch_assoc();
            return true;
        } else {
            $this->error['msg'] = "Center details not found for ID: {$this->center_id}";
            return false;
        }
    }

    public function getCityName() {
        if (empty($this->data['city_id'])) return null;

        $stmt = $this->db->prepare("SELECT city_name FROM city WHERE id = ?");
        $stmt->bind_param("i", $this->data['city_id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $row = $result->fetch_assoc()) {
            return ucwords($row['city_name']);
        }

        return null;
    }

    public function getStateName() {
        if (empty($this->data['state_id'])) return null;

        $stmt = $this->db->prepare("SELECT state_name FROM states WHERE id = ?");
        $stmt->bind_param("i", $this->data['state_id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $row = $result->fetch_assoc()) {
            return ucwords($row['state_name']);
        }

        return null;
    }

    public function getError() {
        return $this->error;
    }
}


?>
