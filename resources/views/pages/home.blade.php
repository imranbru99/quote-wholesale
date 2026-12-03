@extends('layouts.app')
@section('title', 'Fielddock')
@section('meta_description', 'For wholesale in Riyadh, Fielddock uses Quote Wholesale instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Wholesale</p>
<h1>Quote Wholesale</h1>
<p>For wholesale in Riyadh, Fielddock uses Quote Wholesale instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fielddock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fielddock keeps</h2>
<p class="lede">These six books are the operating record for Quote Wholesale. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Quote Wholesale</h3><p>Quote number, Prospect, Margin percent, Pick note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Quote Wholesale</h3><p>Account, Contact, Channel, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fielddock</h3><p>Reference, Chase on, Approved, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Station, Skill, Overtime ok, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Quote Wholesale</h3><p>Supplier SKU, Preferred, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fielddock</h3><p>Owner, Location, Follow up, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fielddock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@quote-wholesale.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@quote-wholesale.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
