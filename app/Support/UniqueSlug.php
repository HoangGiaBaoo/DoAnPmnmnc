<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UniqueSlug
{
    /** "Áo Polo" => ao-polo; đã có thì ao-polo-2, ao-polo-3... Tính cả dòng đã xóa mềm vì cột slug là duy nhất. */
    public static function make(string $table, string $name): string
    {
        $base = Str::limit(Str::slug($name), 100, '') ?: 'muc';
        $slug = $base;
        for ($i = 2; DB::table($table)->where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
