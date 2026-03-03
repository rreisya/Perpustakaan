<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Publisher extends Model
{
    use HasFactory;

    protected $table = 'publishers';
    protected $primaryKey = 'publisher_id';
    
    protected $fillable = [
        'publisher_id',
        'publisher_name',
        'publisher_description',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'publisher_id' => 'string',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($publisher) {
            $publisher->publisher_id = Str::uuid();
        });
    }

    public static function deletePublisher(string $publisher_id)
    {
        $publisher = self::where('publisher_id', $publisher_id)->first();

        if ($publisher) {
            $publisher->delete();
        }

        return $publisher;
    }

    public static function updatePublisher(array $data, string $publisher_id)
    {
        $publisher = self::where('publisher_id', $publisher_id)->first();
        
        if ($publisher) {
            $publisher->update($data);
        }

        return $publisher;
    }
}
