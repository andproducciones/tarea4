<?php
namespace App\Models;

use App\Core\Model;

class Customer extends Model {
    protected static string $table = 'customers';
    protected static array $fillable = ['name','email','phone'];
}
