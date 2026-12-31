<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_QUOTED = 'quoted';

    public const STATUS_WON = 'won';

    public const STATUS_LOST = 'lost';

    public const STATUS_ARCHIVED = 'archived';

    /** Stages in the order a lead moves through them, with their names in the admin. */
    public const STAGES = [
        self::STATUS_NEW => 'New',
        self::STATUS_CONTACTED => 'Contacted',
        self::STATUS_QUOTED => 'Quote sent',
        self::STATUS_WON => 'Won',
        self::STATUS_LOST => 'Lost',
        self::STATUS_ARCHIVED => 'Archived',
    ];

    /** Stages where there is still somebody to call. */
    public const OPEN = [self::STATUS_NEW, self::STATUS_CONTACTED, self::STATUS_QUOTED];

    /**
     * The budget bands offered on the public contact form, in INR. Single
     * source of truth: the form renders these and the controller validates
     * against them, so a tampered or mis-encoded hidden input fails
     * validation cleanly instead of reaching the database. Older leads keep
     * the wording they were saved with.
     */
    public const BUDGETS = [
        'Not sure yet',
        'Under ₹2 lakh',
        '₹2 to 5 lakh',
        '₹5 to 15 lakh',
        '₹15 lakh and above',
    ];

    /** "What are you building?" on the contact form. */
    public const KINDS = [
        'Website',
        'Mobile app',
        'ERP, CRM or HRMS',
        'Automation or AI',
        'Marketing and SEO',
        'SolarOS demo',
        'See your work',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'kind',
        'budget',
        'brief',
        'status',
        'next_call_on',
        'source_page',
        'came_from',
        'ip_address',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'next_call_on' => 'date',
        ];
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->latest()->latest('id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class)->latest()->latest('id');
    }

    /** Open leads whose call date is today (in the studio's time zone) or already past. */
    public function scopeCallDue(Builder $query): Builder
    {
        return $query->whereIn('status', self::OPEN)
            ->whereNotNull('next_call_on')
            ->whereDate('next_call_on', '<=', self::today());
    }

    public function isCallDue(): bool
    {
        return in_array($this->status, self::OPEN, true)
            && $this->next_call_on !== null
            && $this->next_call_on->toDateString() <= self::today();
    }

    public static function today(): string
    {
        return now()->displayTz()->toDateString();
    }

    public function stageName(): string
    {
        return self::STAGES[$this->status] ?? ucfirst($this->status);
    }

    /** Digits with the country code; a plain 10-digit number is taken as Indian. */
    public function phoneDigits(): ?string
    {
        $digits = ltrim(preg_replace('/\D/', '', (string) $this->phone), '0');

        if (strlen($digits) < 8) {
            return null;
        }

        return strlen($digits) === 10 && ! str_starts_with(trim($this->phone), '+') ? '91'.$digits : $digits;
    }

    /** Opens a WhatsApp chat with a first line already typed. */
    public function whatsappUrl(): ?string
    {
        if (! $digits = $this->phoneDigits()) {
            return null;
        }

        $about = match ($this->kind) {
            null => '',
            'SolarOS demo' => ' about a SolarOS demo',
            'See your work' => ' to see our work',
            default => ' about your project',
        };

        return 'https://wa.me/'.$digits.'?text='.rawurlencode("Hello {$this->name}, this is Voidlayer. You wrote to us{$about}. When is a good time to talk?");
    }
}
