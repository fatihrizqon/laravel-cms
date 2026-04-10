<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use ModelTrait;

    protected $fillable = ['key', 'value', 'group'];
}
