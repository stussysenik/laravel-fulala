<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FULALA — Menu</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        @page { size: A4; margin: 15mm; }
        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            color: #4A2500;
            line-height: 1.5;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .cover {
            text-align: center;
            padding: 40mm 0 20mm;
            page-break-after: always;
        }
        .cover h1 {
            font-family: 'Georgia', serif;
            font-size: 48pt;
            color: #CC0000;
            margin-bottom: 5mm;
            letter-spacing: -1px;
        }
        .cover .subtitle {
            font-size: 14pt;
            color: #888;
            margin-bottom: 10mm;
        }
        .cover .info {
            font-size: 11pt;
            color: #666;
            margin-top: 20mm;
            border-top: 1px solid #e8d5c0;
            padding-top: 8mm;
            display: inline-block;
        }
        h2 {
            font-family: 'Georgia', serif;
            font-size: 16pt;
            color: #CC0000;
            border-bottom: 2px solid #f5e6d0;
            padding-bottom: 3mm;
            margin: 10mm 0 5mm;
            page-break-after: avoid;
        }
        .item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 3mm 0;
            border-bottom: 1px dotted #f0e0c8;
            page-break-inside: avoid;
        }
        .item:last-child { border-bottom: none; }
        .item-left { flex: 1; }
        .item-name { font-weight: 700; font-size: 11pt; }
        .item-name .code { font-size: 8pt; color: #aaa; margin-left: 3mm; }
        .item-local { font-size: 9pt; color: #999; }
        .item-desc { font-size: 9pt; color: #888; margin-top: 1mm; }
        .item-meta { font-size: 8pt; color: #bbb; margin-top: 1mm; }
        .item-tags { margin-top: 1mm; }
        .item-tags span {
            display: inline-block;
            font-size: 7pt;
            padding: 0 3mm;
            border-radius: 10px;
            background: #fcebdc;
            color: #8c6b3c;
            margin-right: 1mm;
        }
        .item-tags span.gf { background: #d4edda; color: #2d5016; }
        .item-price {
            font-weight: 700;
            font-size: 12pt;
            color: #CC0000;
            white-space: nowrap;
            margin-left: 8mm;
            min-width: 20mm;
            text-align: right;
        }
        .item-tiers { font-size: 8pt; color: #bbb; text-align: right; }
        .footer {
            text-align: center;
            font-size: 9pt;
            color: #aaa;
            margin-top: 10mm;
            padding-top: 5mm;
            border-top: 1px solid #eee;
        }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>

<!-- Cover page -->
<div class="cover">
    <h1>FULALA</h1>
    <p class="subtitle">Old School New Soul</p>
    <p style="font-size: 11pt; color: #666;">Full Menu</p>
    <p class="info">
        Kostečná 121/3, Prague 1 &nbsp;|&nbsp; Mon–Sun 11:00–22:00<br>
        ahoj@fulala.cz &nbsp;|&nbsp; +420 123 456 789<br>
        fulala.cz
    </p>
</div>

@foreach($items as $category => $catItems)
    <h2>{{ $category }}</h2>
    @foreach($catItems as $item)
    <div class="item">
        <div class="item-left">
            <div class="item-name">
                {{ $item->name }}
                @if($item->item_code)<span class="code">#{{ $item->item_code }}</span>@endif
            </div>
            @if($item->name_local)
                <div class="item-local">{{ $item->name_local }}</div>
            @endif
            @if($item->name_chinese)
                <div class="item-meta">{{ $item->name_chinese }}</div>
            @endif
            @if($item->description)
                <div class="item-desc">{{ $item->description }}</div>
            @endif
            @if($item->allergen_codes || $item->is_gluten_free || $item->dietary_tags)
            <div class="item-tags">
                @if($item->is_gluten_free)<span class="gf">GF</span>@endif
                @if($item->is_sweet)<span>Sweet</span>@endif
                @if($item->dietary_tags)
                    @foreach($item->dietary_tags as $tag)
                        <span>{{ $tag }}</span>
                    @endforeach
                @endif
            </div>
            @endif
            @if($item->allergen_codes)
                <div class="item-meta">Allergens: {{ implode(', ', $item->allergen_codes) }}</div>
            @endif
        </div>
        <div style="text-align: right;">
            <div class="item-price">{{ $item->price }} Kč</div>
            @if($item->price_tiers)
                @foreach($item->price_tiers as $tier)
                    <div class="item-tiers">{{ $tier['quantity'] ?? '' }}: {{ $tier['price'] ?? '' }} Kč</div>
                @endforeach
            @endif
        </div>
    </div>
    @endforeach
@endforeach

<div class="footer">
    <p>FULALA — Old School New Soul &nbsp;|&nbsp; fulala.cz &nbsp;|&nbsp; Kostečná 121/3, Prague 1</p>
</div>

</body>
</html>
