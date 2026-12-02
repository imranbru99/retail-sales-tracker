@extends('layouts.app')
@section('title', 'Copperlane')
@section('meta_description', 'Copperlane\'s Retail Sales Tracker is the retail record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Toronto · Retail</p>
<h1>Retail Sales Tracker</h1>
<p>Copperlane\'s Retail Sales Tracker is the retail record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperlane keeps</h2>
<p class="lede">These six books are the operating record for Retail Sales Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Sales Tracker</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Sales Tracker</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperlane</h3><p>Money record, Payer, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Toronto</h3><p>Person, Role title, Hourly rate, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Sales Tracker</h3><p>Supplier, Item, Last cost, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperlane</h3><p>Entry, Happened, Follow up, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-sales-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-sales-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
