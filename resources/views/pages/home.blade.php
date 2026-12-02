@extends('layouts.app')

@section('title', 'Deskcrm')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Deskcrm</h1>
        <p>Deskcrm is a small book of accounts: who they are, the last touch, and the next one.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Accounts</a>
        </div>
        <ul><li><strong>Account</strong> — stored on each Simple CRM record.</li><li><strong>Last touch</strong> — stored on each Simple CRM record.</li><li><strong>Next</strong> — stored on each Simple CRM record.</li><li><strong>Owner</strong> — stored on each Simple CRM record.</li><li><strong>Note</strong> — stored on each Simple CRM record.</li></ul>
    </div>
</section>
@endsection
