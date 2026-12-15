<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Event extends Model
{
    protected $fillable = ['title', 'description', 'location', 'event_date', 'poster_path'];
    protected $casts = ['event_date' => 'date'];
    public function user() { return $this->belongsTo(User::class); }
}
