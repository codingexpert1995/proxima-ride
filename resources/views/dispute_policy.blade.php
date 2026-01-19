@extends('layouts.template')

@section('content')

<div class="container mx-auto my-10 md:my-14 px-4">
    <div class="pb-2 hideheader1">
        <h1 class="mb-0">
            @isset($disputePolicyPage->main_heading)
                {{ $disputePolicyPage->main_heading }}
            @endisset
        </h1>
    </div>
    <div class="pb-2">
        @isset($disputePolicyPage->main_text)
            {!! $disputePolicyPage->main_text !!}
        @endisset
    </div>
</div>

@endsection