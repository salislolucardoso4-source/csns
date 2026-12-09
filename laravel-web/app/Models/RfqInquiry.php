<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RfqInquiry extends Model
{
    public const STATUSES = [
        'pending' => 'Pending',
        'contacted' => 'Contacted',
        'proposal_sent' => 'Proposal Sent',
        'closed' => 'Closed (Deal)',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'reference_code', 'inquiry_type', 'product_id', 'service_id', 'assigned_to',
        'customer_name', 'company_name', 'email', 'phone_whatsapp',
        'quantity', 'budget_range', 'message', 'status', 'admin_notes', 'source', 'ip_address',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
