<?php

namespace Tests\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * A stand-in owner (or subject) model. Only its morph class and key are read
 * by TokenMeter, so it never needs a table.
 */
class Owner extends Model
{
    protected $guarded = [];

    public $timestamps = false;

    protected $table = 'owners';
}
