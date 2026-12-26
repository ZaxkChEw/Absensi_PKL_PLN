<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'jurusan',
        'alamat',
        'no_hp',
        'asal_sekolah',
        'tanggal_mulai',
        'tanggal_selesai',
        'password'
    ];
    public function absensi()
{
    return $this->hasMany(Absen::class, 'id_user');
}

}
?>