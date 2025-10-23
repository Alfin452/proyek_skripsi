<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'order',
    ];

    /**
     * Mendefinisikan relasi "has many" ke model Lesson.
     * Satu modul bisa memiliki banyak materi (lesson).
     */
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
}
