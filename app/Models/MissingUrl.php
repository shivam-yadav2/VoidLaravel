<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** An address somebody asked for that doesn't exist. Listed at /admin/seo/missing. */
class MissingUrl extends Model
{
    private const KEEP = 300;

    /** What scanners try on every site on the internet. Not worth a line in the list. */
    private const NOISE = '#\.(php\d?|env|aspx?|jsp|cgi|sql|zip|gz|tar|rar|bak|old|ini|ya?ml|json|xml|txt|map|js|css|log|sh)$|(^|/)(wp-|\.|cgi-bin|vendor|phpmyadmin|xmlrpc|admin)#i';

    protected $fillable = ['path', 'hits', 'referrer', 'last_seen_at'];

    protected function casts(): array
    {
        return ['last_seen_at' => 'datetime'];
    }

    public static function record(Request $request): void
    {
        $path = Redirect::normalize('/'.$request->path());

        if (strlen($path) > 190 || preg_match(self::NOISE, $path)) {
            return;
        }

        $row = static::firstOrNew(['path' => $path]);
        $row->fill([
            'hits' => $row->exists ? $row->hits + 1 : 1,
            'referrer' => str((string) $request->headers->get('referer'))->limit(500, '')->toString() ?: $row->referrer,
            'last_seen_at' => now(),
        ])->save();

        if ($row->wasRecentlyCreated && static::count() > self::KEEP) {
            static::orderBy('hits')->orderBy('last_seen_at')->first()?->delete();
        }
    }
}
