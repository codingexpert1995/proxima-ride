@extends('layouts.template')

@section('content')

<div class="container mx-auto my-14">
    <div class="pb-2 flex flex-col md:flex-row items-center justify-between hideheader1">
        <h1 class="mb-0">
            @isset($refundPolicyPage->main_heading)
                {{ $refundPolicyPage->main_heading }}
            @endisset
        </h1>
    </div>
    <div class="pb-2">
        @isset($refundPolicyPage->main_text)
            {!! $refundPolicyPage->main_text !!}
        @endisset
    </div>
</div>

@endsection