<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    use HasFactory;
    protected $fillable = ['book_id', 'title', 'order'];

    public function book() { return $this->belongsTo(Book::class); }
    public function pages() { return $this->hasMany(Page::class)->orderBy('page_number'); }
}
