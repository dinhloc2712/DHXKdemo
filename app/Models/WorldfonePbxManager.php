<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorldfonePbxManager extends Model
{
    protected $table = 'crm_worldfonepbxmanager';
    protected $primaryKey = 'worldfonepbxmanagerid';

    protected $fillable = [
        'direction', 'callstatus', 'workstatus',
        'starttime', 'answertime', 'endtime',
        'totalduration', 'billduration',
        'calluuid', 'calluuid2',
        'user', 'userextension',
        'customername', 'customernumber', 'customertype', 'customercode',
        'calltype', 'disposition', 'activitydisposition',
        'callnote', 'causetxt',
    ];

    protected $casts = [
        'starttime'  => 'datetime',
        'answertime' => 'datetime',
        'endtime'    => 'datetime',
    ];
}
