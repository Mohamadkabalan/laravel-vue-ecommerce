<?php

namespace Extensions\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Extensions\Core\Contracts\CountryTranslation as CountryTranslationContract;

class CountryTranslation extends Model implements CountryTranslationContract
{
    public $timestamps = false;

    protected $fillable = ['name'];
}
