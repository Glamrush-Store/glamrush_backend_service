@component('mail::table')
| Item | Qty | Unit | Total |
| :--- | --: | --: | --: |
@foreach ($order->items as $item)
@php
    $thumbnail = null;
    if ($showThumbnails ?? false) {
        foreach ((array) ($item->product_snapshot['images'] ?? []) as $image) {
            $urls = is_array($image) ? [$image['thumb'] ?? null, $image['medium'] ?? null, $image['url'] ?? null] : [$image];
            foreach ($urls as $url) {
                if (is_string($url) && filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['https', 'http'], true)) {
                    $thumbnail = str_replace('|', '%7C', $url);
                    break 2;
                }
            }
        }
    }
@endphp
| @if ($thumbnail)<img src="{{ $thumbnail }}" alt="" width="48" height="48" style="display: block; width: 48px; height: 48px; object-fit: cover; margin-bottom: 4px;">@endif{{ $item->product_name }}<br><small>{{ $item->sku }}</small> | {{ $item->quantity }} | {{ $order->currency }} {{ number_format((float) $item->unit_price, 2) }} | {{ $order->currency }} {{ number_format((float) $item->line_total, 2) }} |
@endforeach
@endcomponent
