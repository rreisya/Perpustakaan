<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Shelf extends Model
{
    use HasFactory;

    protected $table = 'shelfs'; // tabel di database
    protected $primaryKey = 'shelf_id';

    protected $fillable = [
        'shelf_id',
        'shelf_name',
        'shelf_position',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'shelf_id' => 'string',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($shelf) {
            $shelf->shelf_id = Str::uuid();
        });
    }

    public static function deleteShelf(string $shelf_id)
    {
        $shelf = self::where('shelf_id', $shelf_id)->first();

        if ($shelf) {
            $shelf->delete();
        }

        return $shelf;
    }

    public static function updateShelf(array $data, string $shelf_id)
    {
        $shelf = self::where('shelf_id', $shelf_id)->first();
        
        if ($shelf) {
            $shelf->update($data);
        }

        return $shelf;
    }
}
