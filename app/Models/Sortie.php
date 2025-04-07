<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sortie extends Model
{
    protected $fillable = [
        'nom',
        'url',
        'description',
        'user_id',
        'client_id',
        'document_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function client()
    {
        return $this->belongsTo(Client::class);
    }


    public function document()
    {
        return $this->belongsTo(Document::class);
    }

}
