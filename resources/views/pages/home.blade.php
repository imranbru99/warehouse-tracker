@extends('layouts.app')

@section('title', 'Warebin')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Warebin</h1>
        <p>Warebin is a bin in a warehouse, the aisle, and what should be there.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Warehouse</a>
        </div>
        <ul><li><strong>Bin</strong> — stored on each Warehouse Tracker record.</li><li><strong>Aisle</strong> — stored on each Warehouse Tracker record.</li><li><strong>Should hold</strong> — stored on each Warehouse Tracker record.</li><li><strong>Checked</strong> — stored on each Warehouse Tracker record.</li></ul>
    </div>
</section>
@endsection
