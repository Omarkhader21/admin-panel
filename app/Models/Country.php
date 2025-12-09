<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name', 'code', 'phone_code'];

    /**
     * Get the states for the country.
     */
    public function states(): HasMany
    {
        return $this->hasMany(State::class);
    }

    /**
     * Get the employees for the country.
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
