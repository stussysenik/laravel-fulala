<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>FULALA Menu</title>
    <style>
        @page { size: A4; margin: 20mm; }
        body { font-family: 'Outfit', sans-serif; color: #6B3900; }
        h1 { color: #EF4136; font-family: 'Chewy', cursive; font-size: 28pt; text-align: center; margin-bottom: 5mm; }
        h2 { color: #6B3900; font-size: 16pt; border-bottom: 2px solid #FCEBDC; padding-bottom: 3mm; margin-top: 10mm; }
        .item { display: flex; justify-content: space-between; padding: 3mm 0; border-bottom: 1px dotted #FCEBDC; }
        .item-name { font-weight: 600; }
        .item-local { font-size: 10pt; color: #999; margin-left: 4mm; }
        .item-price { font-weight: 700; color: #EF4136; }
        .item-meta { font-size: 9pt; color: #aaa; }
        .allergens { font-size: 8pt; color: #bbb; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <h1>FULALA — Menu</h1>
    @foreach($items as $category => $catItems)
    <h2>{{ $category }}</h2>
    @foreach($catItems as $item)
    <div class="item">
        <div>
            <span class="item-name">{{ $item->name }}</span>
            @if($item->name_local)<span class="item-local">{{ $item->name_local }}</span>@endif
            @if($item->name_chinese)<span class="item-meta"> | {{ $item->name_chinese }}</span>@endif
            @if($item->description)<div class="item-meta">{{ $item->description }}</div>@endif
            @if($item->allergen_codes)<div class="allergens">Allergens: {{ implode(', ', $item->allergen_codes) }}</div>@endif
        </div>
        <span class="item-price">{{ $item->price }} Kč</span>
    </div>
    @endforeach
    @endforeach
</body>
</html>
