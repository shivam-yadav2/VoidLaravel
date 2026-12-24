<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** A quotation. The client opens it as a PDF at /quote/{token}. */
class Quote extends Model
{
    public const DRAFT = 'draft';

    public const SENT = 'sent';

    public const ACCEPTED = 'accepted';

    public const DECLINED = 'declined';

    public const STATUSES = [
        self::DRAFT => 'Draft',
        self::SENT => 'Sent',
        self::ACCEPTED => 'Accepted',
        self::DECLINED => 'Declined',
    ];

    /** GST rates offered on the form. */
    public const GST_RATES = [0, 5, 18];

    protected $fillable = [
        'lead_id', 'user_id', 'client_name', 'client_company', 'client_email', 'client_phone', 'client_gstin',
        'title', 'items', 'discount', 'gst_rate', 'terms', 'valid_until', 'status',
    ];

    protected $attributes = ['status' => self::DRAFT, 'discount' => 0, 'gst_rate' => 0];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'discount' => 'float',
            'gst_rate' => 'float',
            'valid_until' => 'date',
            'sent_at' => 'datetime',
            'viewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Quote $quote) {
            $quote->token = Str::random(40);
            $quote->number = self::nextNumber();
        });
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function statusName(): string
    {
        return self::STATUSES[$this->status];
    }

    public function subtotal(): float
    {
        return array_sum(array_map(fn (array $item) => $item['qty'] * $item['rate'], $this->items ?? []));
    }

    public function gst(): float
    {
        return round(max(0, $this->subtotal() - $this->discount) * $this->gst_rate / 100, 2);
    }

    public function total(): float
    {
        return max(0, $this->subtotal() - $this->discount) + $this->gst();
    }

    public function url(): string
    {
        return route('quote.show', $this->token);
    }

    public function fileName(): string
    {
        return Str::slug("quotation {$this->number} {$this->client_name}").'.pdf';
    }

    /** The message that goes out with the link, on WhatsApp or by email. */
    public function message(): string
    {
        return "Hello {$this->client_name}, here is the quotation for {$this->title}: {$this->url()}"
            .($this->valid_until ? " It is valid until {$this->valid_until->format('d M Y')}." : '');
    }

    public function whatsappUrl(): ?string
    {
        $digits = (new Lead(['phone' => $this->client_phone]))->phoneDigits();

        return $digits ? "https://wa.me/{$digits}?text=".rawurlencode($this->message()) : null;
    }

    public function mailtoUrl(): ?string
    {
        return $this->client_email
            ? "mailto:{$this->client_email}?subject=".rawurlencode("Quotation {$this->number}").'&body='.rawurlencode($this->message())
            : null;
    }

    /** 1234567.5 as ₹12,34,567.50: lakhs and crores, paise only when there are any. */
    public static function inr(float $amount): string
    {
        [$rupees, $paise] = explode('.', number_format(abs($amount), 2, '.', ''));
        $rupees = preg_replace('/(?<=\d)(?=(\d\d)+\d$)/', ',', $rupees);

        return ($amount < 0 ? '-' : '').'₹'.$rupees.($paise === '00' ? '' : '.'.$paise);
    }

    private static function nextNumber(): string
    {
        $prefix = (Setting::get('quote_prefix') ?: config('site.defaults.quote_prefix')).'-'.now()->displayTz()->year.'-';
        $last = self::where('number', 'like', $prefix.'%')->pluck('number')
            ->map(fn (string $number) => (int) Str::afterLast($number, '-'))->max();

        return $prefix.str_pad((string) ($last + 1), 3, '0', STR_PAD_LEFT);
    }
}
