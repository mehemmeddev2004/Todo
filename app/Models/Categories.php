<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;

    // 🧱 Mass assignment üçün icazə verilən sütunlar
    protected $fillable = ['name', 'description'];
}
