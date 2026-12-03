@extends('layouts.app')
@section('title', 'Inventory Medical')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>For healthcare in Cairo, Lumenandco uses Inventory Medical instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Inventory Medical</h3><p>SKU, Bin, On hand, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Inventory Medical</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenandco</h3><p>Currency, Late fee, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Cairo</h3><p>Phone, Hired, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Inventory Medical</h3><p>Supplier SKU, Last cost, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenandco</h3><p>Location, Witness, Minutes, Cost impact</p></div></a></div>
</div></section>
@endsection
