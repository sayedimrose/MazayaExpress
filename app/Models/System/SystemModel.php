<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Model;

abstract class SystemModel extends Model
{
    protected $connection = 'system';
}
