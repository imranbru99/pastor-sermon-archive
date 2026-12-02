@extends('layouts.app')

@section('title', 'Homilystack')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Homilystack</h1>
        <p>Homilystack files a preached sermon by date, biblical text, series name, and the manuscript file the pastor can find again.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Archive</a></div>
        <ul><li><strong>Title</strong> — recorded on each archive row.</li><li><strong>Date</strong> — recorded on each archive row.</li><li><strong>Text</strong> — recorded on each archive row.</li><li><strong>Series</strong> — recorded on each archive row.</li><li><strong>Manuscript file</strong> — recorded on each archive row.</li><li><strong>Guest preacher</strong> — recorded on each archive row.</li><li><strong>Abstract</strong> — recorded on each archive row.</li></ul>
    </div>
</section>
@endsection
