@extends('layouts.app')

@section('title', 'Filebin')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Filebin</h1>
        <p>Filebin records where a file lives, the folder rule, and whether it is in the right place.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Files</a>
        </div>
        <ul><li><strong>File</strong> — stored on each File Organizer record.</li><li><strong>Folder</strong> — stored on each File Organizer record.</li><li><strong>Rule</strong> — stored on each File Organizer record.</li><li><strong>Right place</strong> — stored on each File Organizer record.</li></ul>
    </div>
</section>
@endsection
