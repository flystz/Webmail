<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IW_EMAIL extends Model
{
    protected $table = 'IW_EMAIL';
    protected $primaryKey = 'ID_EMAIL';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'ID_EMAIL',
        'ID_PENERIMAAN',
        'MODUL',
        'EMAIL_FROM',
        'EMAIL_TO',
        'EMAIL_BB',
        'EMAIL_CC',
        'EMAIL_SUBJECT',
        'EMAIL_CONTENT',
        'STATUS',
        'CREATE_BY',
        'CREATE_DATE',
        'LAST_UPDATE_BY',
        'LAST_UPDATE_DATE'
    ];

    public function logs()
    {
        return $this->hasMany(IW_EMAIL_LOG::class, 'ID_EMAIL', 'ID_EMAIL');
    }

}
