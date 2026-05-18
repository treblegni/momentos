<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email'])]
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function albums()
    {
        return $this->hasMany(Album::class);
    }
}
