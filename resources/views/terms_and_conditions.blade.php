@extends('layouts.template')

@section('content')

<div class="container mx-auto  my-6 md:my-10 xl:my-14 px-4 xl:px-0">
        <div class="pb-2 flex flex-col md:flex-row items-center justify-between hideheader1">
            <h1 class="mb-0">
                @isset($termsAndConditionPage->main_heading)
                    {{ $termsAndConditionPage->main_heading }}
                @endisset
            </h1>
        </div>
        <div class="pb-2">
            @isset($termsAndConditionPage->main_text)
                {!! $termsAndConditionPage->main_text !!}
            @endisset
        </div>
</div>

@endsection