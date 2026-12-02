@extends('layouts.app')
@section('title', 'Maplelane')
@section('meta_description', 'Product Catalog Manager is the operating desk Maplelane uses in Sao Paulo for retail work: customers, stock, money, and the people on the shop.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Retail</p>
<h1>Product Catalog Manager</h1>
<p>Product Catalog Manager is the operating desk Maplelane uses in Sao Paulo for retail work: customers, stock, money, and the people on the shop.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Maplelane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Maplelane keeps</h2>
<p class="lede">These six books are the operating record for Product Catalog Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Product Catalog Manager</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Product Catalog Manager</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Maplelane</h3><p>Money record, Payer, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Person, Role title, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Product Catalog Manager</h3><p>Supplier, Item, Last cost, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Maplelane</h3><p>Entry, Happened, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Maplelane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@product-catalog-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@product-catalog-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
