<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Support\QuotePdf;
use Illuminate\Http\Response;

class QuoteController extends Controller
{
    /** The client's private link. The token can't be guessed and the page is never indexed. */
    public function show(string $token): Response
    {
        $quote = Quote::where('token', $token)->firstOrFail();

        if (! $quote->viewed_at && ! auth()->check()) {
            $quote->forceFill(['viewed_at' => now()])->save();
        }

        return QuotePdf::response($quote);
    }
}
