@extends('layouts.app')
@section('title', 'Vividgate')
@section('meta_description', 'Vividgate in Kathmandu: For professional services in Kathmandu, Vividgate uses Engineer Job Manager instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Kathmandu · Professional services</p>
<h1>Engineer Job Manager</h1>
<p>Vividgate in Kathmandu: For professional services in Kathmandu, Vividgate uses Engineer Job Manager instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividgate keeps</h2>
<p class="lede">These six books are the operating record for Engineer Job Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Engineer Job Manager</h3><p>Matter, Opened, Hours, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Engineer Job Manager</h3><p>Account, Contact, Owner, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividgate</h3><p>Payer, Issued, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Kathmandu</h3><p>Role title, Shift, Phone, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Engineer Job Manager</h3><p>Item, Supplier SKU, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividgate</h3><p>Next step, Extra note, Happened, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@engineer-job-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@engineer-job-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
