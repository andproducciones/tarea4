<?php
namespace App\Models;

use App\Core\Model;

class Room extends Model {
    protected static string $table = 'rooms';
    protected static array $fillable = ['name','type','price_per_night'];
}
