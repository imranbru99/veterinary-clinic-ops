@extends('layouts.app')
@section('title', 'Veterinary Clinic')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Medellin is where Lanterndock put Veterinary Clinic. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Veterinary Clinic</h3><p>Job title, Booked for, Quantity, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Veterinary Clinic</h3><p>Account, Contact, Quantity, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanterndock</h3><p>Reference, Receipt sent, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Phone, Review, Badge, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Veterinary Clinic</h3><p>Currency, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanterndock</h3><p>Owner, Closed, What happened, File reference</p></div></a></div>
</div></section>
@endsection
