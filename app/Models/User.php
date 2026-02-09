<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Client;
use App\Enums\UserStatus;
use Illuminate\Support\Str;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'client_id',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    public function isboiteuser($boite)
    {
        return $this->belongsToMany(User::class,'boite_users')->wherePivot('boite_id',$boite)->count();
    }

    public function isdocumentuser($document)
    {
        return $this->belongsToMany(User::class,'document_users')->wherePivot('document_id',$document)->count();
    }


    public function client()
    {
        return $this->belongsTo(Client::class);
    }



    public function boiteuser()
    {
        return $this->belongsToMany(Boite::class,'boite_users')->withPivot('user_id','boite_id');
    }


    public function documentuser()
    {
        return $this->belongsToMany(Document::class,'document_users')->withPivot('user_id','document_id');
    }



    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role'=>UserStatus::class
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }
}
