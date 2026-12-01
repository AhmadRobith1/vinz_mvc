<?php
require_once __DIR__ . '/../../config/database.php';

class BookingModel {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->connect();
    }

    public function getAllBookings() {
        $result = @mysqli_query($this->conn, "SELECT * FROM bookings ORDER BY id DESC");
        $bookings = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $row['hours'] = json_decode($row['slots_json'], true);
                $row['addons'] = json_decode($row['addons_json'], true);
                $bookings[] = $row;
            }
        }
        return $bookings;
    }

    public function getAllFields() {
        $result = @mysqli_query($this->conn, "SELECT * FROM fields ORDER BY id ASC");
        $fields = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $fields[] = $row;
            }
        }
        return $fields;
    }

    public function addBooking($data) {
        $code = mysqli_real_escape_string($this->conn, $data['code']);
        $field_id = ($data['court'] === 'Lapangan A (Utama)') ? 1 : 2;
        $name = mysqli_real_escape_string($this->conn, $data['customerName']);
        $phone = mysqli_real_escape_string($this->conn, $data['phone']);
        $date = mysqli_real_escape_string($this->conn, $data['date']);
        $slots = mysqli_real_escape_string($this->conn, json_encode($data['hours']));
        $addons = mysqli_real_escape_string($this->conn, json_encode($data['addons'] ?? []));
        $scheme = ($data['scheme'] === 'full') ? 'Lunas' : 'DP 50%';
        $method = mysqli_real_escape_string($this->conn, $data['method']);
        $total = intval($data['totalAmount']);
        $paid = intval($data['paidAmount']);

        $query = "INSERT INTO bookings (booking_code, field_id, customer_name, customer_phone, booking_date, slots_json, addons_json, payment_type, payment_method, total_price, paid_amount, status) 
                  VALUES ('$code', $field_id, '$name', '$phone', '$date', '$slots', '$addons', '$scheme', '$method', $total, $paid, 'Confirmed')";
        
        return mysqli_query($this->conn, $query);
    }

    public function deleteBooking($id) {
        $id = intval($id);
        return mysqli_query($this->conn, "DELETE FROM bookings WHERE id = $id");
    }
}
?>
