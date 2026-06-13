<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model {
    protected $table = 'vehicle__types';
    protected $fillable = ['jenis','menit_pertama','menit_berikutnya','max_perhari'];
    public function transactions() { return $this->hasMany(Transaction::class, 'id_jenis'); }
}
