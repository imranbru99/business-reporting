@extends('layouts.app')
@section('title', 'Business Reporting')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Elmpoint keeps Business Reporting on one screen so a local business team in Buenos Aires can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Reporting</h3><p>Job title, Booked for, Charge, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Reporting</h3><p>Account, Phone, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmpoint</h3><p>Money record, Payer, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Role title, Shift, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Reporting</h3><p>Supplier, Item, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmpoint</h3><p>Entry, Happened, Owner, What happened</p></div></a></div>
</div></section>
@endsection
