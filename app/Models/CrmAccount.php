<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrmAccount extends Model
{
    protected $table = 'crm_accounts';

    protected $fillable = ['account', 'last_touch', 'next_touch', 'owner', 'note'];

    protected $casts = ['last_touch' => 'date', 'next_touch' => 'date'];
}
