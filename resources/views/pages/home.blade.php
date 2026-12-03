@extends('layouts.app')
@section('title', 'Elmpoint')
@section('meta_description', 'Elmpoint keeps Business Reporting on one screen so a local business team in Buenos Aires can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Local business</p>
<h1>Business Reporting</h1>
<p>Elmpoint keeps Business Reporting on one screen so a local business team in Buenos Aires can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Elmpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Elmpoint keeps</h2>
<p class="lede">These six books are the operating record for Business Reporting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Reporting</h3><p>Job title, Booked for, Charge, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Reporting</h3><p>Account, Phone, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmpoint</h3><p>Money record, Payer, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Role title, Shift, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Reporting</h3><p>Supplier, Item, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmpoint</h3><p>Entry, Happened, Owner, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Elmpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-reporting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-reporting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
