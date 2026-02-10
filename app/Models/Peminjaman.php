<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    
    protected $table = 'peminjaman'; // Helper to ensure table name is not pluralized wrongly if Laravel assumes 'peminjamans'
    
    protected $guarded = [];
    
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'aset_id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
