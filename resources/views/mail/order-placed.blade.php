<x-mail::message>
# New Order: {{ $orderNumber }}

**Customer:** {{ $customerName }}<br>
@if($customerPhone)**Phone:** {{ $customerPhone }}<br>@endif
@if($tableName)**Table:** {{ $tableName }}<br>@endif

---

<x-mail::table>
| Item | Qty | Price |
| :--- | :-- | ----: |
@foreach($items as $item)
| {{ $item->name }} | {{ $item->quantity }} | {{ $item->unit_price * $item->quantity }} Kč |
@endforeach
</x-mail::table>

**Total: {{ $total }} Kč**

@if($notes)
**Notes:** {{ $notes }}
@endif

<x-mail::button url="{{ url('/admin/orders') }}">
View in Admin
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
