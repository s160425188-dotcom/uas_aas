@php $rows = old('items', [[]]); @endphp
<div id="items" data-next="{{ count($rows) }}">
    @foreach ($rows as $i => $row)
        @include('partials.item-row', ['index' => $i, 'row' => $row, 'products' => $products, 'showPrice' => $showPrice])
    @endforeach
</div>
<template id="item-template">
    @include('partials.item-row', ['index' => '__INDEX__', 'row' => [], 'products' => $products, 'showPrice' => $showPrice])
</template>
<button type="button" id="add-item" class="btn btn-sm btn-outline-secondary mb-3">+ Tambah baris</button>
<script src="/js/items.js"></script>