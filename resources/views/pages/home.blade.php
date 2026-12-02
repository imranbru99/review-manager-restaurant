@extends('layouts.app')
@section('title', 'Silverdesk')
@section('meta_description', 'In Nairobi, Silverdesk runs Review Manager Restaurant as the daily book of the kitchen, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Restaurant</p>
<h1>Review Manager Restaurant</h1>
<p>In Nairobi, Silverdesk runs Review Manager Restaurant as the daily book of the kitchen, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silverdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silverdesk keeps</h2>
<p class="lede">These six books are the operating record for Review Manager Restaurant. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Review Manager Restaurant</h3><p>Ticket, Table, Covers, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Review Manager Restaurant</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverdesk</h3><p>Money record, Net, Tax, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Person, Phone, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Review Manager Restaurant</h3><p>Supplier, Lead days, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverdesk</h3><p>Entry, Follow up, Severity, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silverdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@review-manager-restaurant.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@review-manager-restaurant.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
