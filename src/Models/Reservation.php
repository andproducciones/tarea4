<?php
namespace App\Models;

use App\Core\Model;
use App\Core\DB;
use PDO;

class Reservation extends Model {
    protected static string $table = 'reservations';
    protected static array $fillable = ['customer_id','room_id','check_in','check_out','total'];

    public function customer() {
        $stmt = DB::pdo()->prepare('SELECT * FROM customers WHERE id = :id');
        $stmt->execute(['id' => $this->customer_id]);
        $row = $stmt->fetch();
        return $row ? new \App\Models\Customer($row) : null;
    }

    public function room() {
        $stmt = DB::pdo()->prepare('SELECT * FROM rooms WHERE id = :id');
        $stmt->execute(['id' => $this->room_id]);
        $row = $stmt->fetch();
        return $row ? new \App\Models\Room($row) : null;
    }
}
