<x-mail::message>
# Pembaruan Status Permintaan Penawaran

Halo **{{ $rfq->customer_name }}**,

Status permintaan penawaran Anda dengan kode referensi **{{ $rfq->reference_code }}** telah diperbarui menjadi:

**{{ \App\Models\RfqInquiry::STATUSES[$rfq->status] ?? strtoupper($rfq->status) }}**

@if($rfq->admin_notes)
**Catatan Tim Sales:**
{{ $rfq->admin_notes }}
@endif

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
