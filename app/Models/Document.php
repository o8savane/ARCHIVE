<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'nom',
        'url',
        'taille',
        'description',
        'user_id',
        'client_id',
        'boite_id',
        'agence_id',
        'status',
        'visible'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function boite()
    {
        return $this->belongsTo(Boite::class);
    }

    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }



    public function documentuser()
    {
        return $this->belongsToMany(User::class,'document_users');
    }



}
