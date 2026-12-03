@extends('layouts.app')
@section('title', 'Orchardyard')
@section('meta_description', 'Orchardyard keeps Clinic Accounting on one screen so a healthcare team in Berlin can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Berlin · Healthcare</p>
<h1>Clinic Accounting</h1>
<p>Orchardyard keeps Clinic Accounting on one screen so a healthcare team in Berlin can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orchardyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orchardyard keeps</h2>
<p class="lede">These six books are the operating record for Clinic Accounting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Accounting</h3><p>Chart, Clinician, Fee, Note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Accounting</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardyard</h3><p>Currency, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Station, Skill, Language, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Accounting</h3><p>Supplier SKU, Pack quantity, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardyard</h3><p>Location, Follow up, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orchardyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-accounting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-accounting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
