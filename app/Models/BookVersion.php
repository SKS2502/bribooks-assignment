<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookVersion extends Model
{
    use HasFactory;
    protected $fillable = ['book_id', 'version_number', 'snapshot_data'];

    protected $casts = [
        'snapshot_data' => 'array',
    ];

    public function book() { return $this->belongsTo(Book::class); }
}
