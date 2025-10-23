<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'module_id',
        'title',
        'content',
    ];

    /**
     * Mendapatkan modul yang memiliki lesson ini.
     */
    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * PERBAIKAN: Mendefinisikan relasi "has many" ke model Activity.
     * Satu materi bisa memiliki banyak aktivitas.
     */
    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
