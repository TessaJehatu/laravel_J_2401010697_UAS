<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional, karena Laravel otomatis)
     */
    protected $table = 'tasks';

    /**
     * Kolom yang boleh diisi (Mass Assignment)
     */
    protected $fillable = [
        'title',
        'description',
        'deadline',
        'priority',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'deadline' => 'date',
    ];
}
