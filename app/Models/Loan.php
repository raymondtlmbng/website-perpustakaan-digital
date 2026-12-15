<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal_pinjam' => 'date', 'jatuh_tempo' => 'date', 'tanggal_kembali' => 'date'];
    public function member() { return $this->belongsTo(Member::class); }
    public function book() { return $this->belongsTo(Book::class); }
    public function fine() { return $this->hasOne(Fine::class); }
}
