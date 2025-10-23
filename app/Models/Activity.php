<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class Activity extends Model
    {
        use HasFactory;

        /**
         * The attributes that are mass assignable.
         *
         * @var array<int, string>
         */
        protected $fillable = [
            'lesson_id',
            'title',
            'instruction',
            'kunci_jawaban',
        ];

        /**
         * Mendapatkan lesson yang memiliki activity ini.
         */
        public function lesson()
        {
            return $this->belongsTo(Lesson::class);
        }
    }
