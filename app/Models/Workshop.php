<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    use HasFactory;

    /**
     * The categories a workshop can belong to.
     *
     * @var list<string>
     */
    public const CATEGORIES = ['Web Development', 'UI/UX Design', 'Cybersecurity', 'Data Science'];

    /** Maximum seats in a computer lab (Lab 1 - Lab 12). */
    public const LAB_CAPACITY = 25;

    /** Maximum seats in a lecture hall (Hall 101 - Hall 105). */
    public const HALL_CAPACITY = 50;

    /**
     * All locations in the IT Faculty building, with the maximum seats each one allows.
     *
     * @return array<string, int>
     */
    public static function locations(): array
    {
        $locations = [];

        foreach (range(1, 12) as $lab) {
            $locations["IT Faculty - Lab {$lab}"] = self::LAB_CAPACITY;
        }

        foreach (range(101, 105) as $hall) {
            $locations["IT Faculty - Hall {$hall}"] = self::HALL_CAPACITY;
        }

        return $locations;
    }

    /**
     * The maximum number of seats allowed in the given location.
     */
    public static function maxSeatsFor(?string $location): int
    {
        return self::locations()[$location] ?? self::HALL_CAPACITY;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'category',
        'trainer',
        'date',
        'seats',
        'location',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'seats' => 'integer',
    ];
}
