<?php

namespace Extensions\CartRule\Models;

use Illuminate\Database\Eloquent\Model;
use Extensions\CartRule\Contracts\CartRuleTranslation as CartRuleTranslationContract;

class CartRuleTranslation extends Model implements CartRuleTranslationContract
{
    public $timestamps = false;

    protected $fillable = ['label'];
}
