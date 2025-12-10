<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IW_EMAIL_LOG extends Model
{
    protected $table = 'IW_EMAIL_LOG';
    protected $primaryKey = 'ID_EMAIL_LOG';
    public $incrementing = false;
    // protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ID_EMAIL_LOG',
        'ID_EMAIL',
        'STATUS',
        'CREATE_BY',
        'CREATE_DATE'
    ];
    public function email()
    {
        return $this->belongsTo(IW_EMAIL::class, 'ID_EMAIL', 'ID_EMAIL');
    }

}
