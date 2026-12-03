@extends('layouts.app')
@section('title', 'Lanterndock')
@section('meta_description', 'Medellin is where Lanterndock put Veterinary Clinic. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Local business</p>
<h1>Veterinary Clinic</h1>
<p>Medellin is where Lanterndock put Veterinary Clinic. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lanterndock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lanterndock keeps</h2>
<p class="lede">These six books are the operating record for Veterinary Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Veterinary Clinic</h3><p>Job title, Booked for, Quantity, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Veterinary Clinic</h3><p>Account, Contact, Quantity, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanterndock</h3><p>Reference, Receipt sent, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Phone, Review, Badge, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Veterinary Clinic</h3><p>Currency, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanterndock</h3><p>Owner, Closed, What happened, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lanterndock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@veterinary-clinic-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@veterinary-clinic-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
