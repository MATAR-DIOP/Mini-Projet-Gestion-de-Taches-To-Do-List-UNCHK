<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //On autorise ces colonnes pour la création/modification
    protected $fillable = ['title', 'description', 'status'];
}
