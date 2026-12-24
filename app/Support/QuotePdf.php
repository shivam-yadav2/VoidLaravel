<?php

namespace App\Support;

use App\Models\Quote;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

/** Draws a quotation as a PDF. The layout is resources/views/pdf/quote.blade.php. */
class QuotePdf
{
    public static function response(Quote $quote, bool $download = false): Response
    {
        return response(self::render($quote), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => ($download ? 'attachment' : 'inline').'; filename="'.$quote->fileName().'"',
            'Cache-Control' => 'private, no-store',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }

    public static function render(Quote $quote): string
    {
        // Dompdf keeps its measurements of our fonts here.
        File::ensureDirectoryExists($cache = storage_path('framework/cache/dompdf'));

        $pdf = new Dompdf(new Options([
            'chroot' => [resource_path('fonts'), public_path('site')],
            'fontDir' => $cache,
            'fontCache' => $cache,
            'tempDir' => $cache,
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
            'isFontSubsettingEnabled' => true,
        ]));
        $pdf->setPaper('A4');
        $pdf->loadHtml(view('pdf.quote', ['quote' => $quote])->render(), 'UTF-8');
        $pdf->render();

        return $pdf->output();
    }
}
