<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_id',
        'category_name',
        'category_description',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'category_id' => 'string',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->category_id = Str::uuid();
        });
    }

    public static function deleteCategory(string $category_id)
    {
        $category = self::where('category_id', $category_id)->first();

        if ($category) {
            $category->delete();
        }

        return $category;
    }

    public static function updateCategory(array $data, string $category_id)
    {
        $category = self::where('category_id', $category_id)->first();
        
        if ($category) {
            $category->update($data);
        }

        return $category;
    }
}
