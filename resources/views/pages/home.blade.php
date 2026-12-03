@extends('layouts.app')
@section('title', 'Lumenandco')
@section('meta_description', 'For healthcare in Cairo, Lumenandco uses Inventory Medical instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Cairo · Healthcare</p>
<h1>Inventory Medical</h1>
<p>For healthcare in Cairo, Lumenandco uses Inventory Medical instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumenandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumenandco keeps</h2>
<p class="lede">These six books are the operating record for Inventory Medical. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Inventory Medical</h3><p>SKU, Bin, On hand, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Inventory Medical</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenandco</h3><p>Currency, Late fee, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Cairo</h3><p>Phone, Hired, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Inventory Medical</h3><p>Supplier SKU, Last cost, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenandco</h3><p>Location, Witness, Minutes, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumenandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@inventory-medical.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@inventory-medical.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
