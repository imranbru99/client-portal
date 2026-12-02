@extends('layouts.app')

@section('title', 'Clientroom')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Clientroom</h1>
        <p>Clientroom lists what one client can open: the item, the client, and a visible flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Client room</a>
        </div>
        <ul><li><strong>Client</strong> — stored on each Client Portal record.</li><li><strong>Item</strong> — stored on each Client Portal record.</li><li><strong>Visible</strong> — stored on each Client Portal record.</li><li><strong>Updated</strong> — stored on each Client Portal record.</li></ul>
    </div>
</section>
@endsection
