<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_category';

    protected $fillable = [
        'category_name',
        'category_description',
        'category_status',
        'category_order',
    ];
    
    public function phones()
    {
        return $this->hasMany(Phone::class, 'category_id', 'id_category');
    }
}
