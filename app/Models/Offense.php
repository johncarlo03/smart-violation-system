<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Offense extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = ['name', 'category'];
    public function penalties()
    {
        // One offense has many possible penalty levels
        return $this->hasMany(OffensePenalty::class, 'offense_id')->orderBy('level', 'asc');
    }

    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class, 'offense_id');
    }
}
