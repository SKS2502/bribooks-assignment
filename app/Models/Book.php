<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'title', 'description', 'status'];

    public function user() { return $this->belongsTo(User::class); }
    public function chapters() { return $this->hasMany(Chapter::class)->orderBy('order'); }
    public function versions() { return $this->hasMany(BookVersion::class); }
}
