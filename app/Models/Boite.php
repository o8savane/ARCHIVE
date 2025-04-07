<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boite extends Model
{
    protected $fillable = [
        'numero',
        'entrepot',
        'position',
        'client_id',
        'agence_id',
        'user_id',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }

    public function boiteuser()
    {
        return $this->belongsToMany(User::class,'boite_users');
    }






}
