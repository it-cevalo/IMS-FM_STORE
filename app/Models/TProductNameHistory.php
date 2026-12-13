<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TProductNameHistory extends Model
{
    use HasFactory;

    protected $table   = 't_product_name_history';
    protected $guarded = [];

    public function product()
    {
    	return $this->hasOne('App\Models\Mproduct', 'id', 'id_product');
    }

    public function user()
    {
    	return $this->hasOne('App\Models\User', 'id', 'changed_by');
    }
}
