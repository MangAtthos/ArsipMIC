<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteStatistic extends Model
{
    protected $fillable = ['name', 'value'];

    public static function incrementStat(string $name)
    {
        $stat = self::firstOrCreate(['name' => $name], ['value' => 0]);
        $stat->increment('value');
    }
}
