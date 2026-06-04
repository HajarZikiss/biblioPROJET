<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
use HasFactory;
protected $fillable = ['designation', 'description', 'prix', 'auteur', 'cover', 'type',
'langue', 'editeur', 'categorie'];

protected $attributes = [
        'cover' => '16.jpg',
    ];
}