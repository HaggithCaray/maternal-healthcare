{{-- Growth and Immunization when there is no child to show. Expects $title. --}}
@extends('layouts.app')

@section('title', $title)

@section('content')
@include('partials.flash')

<div class="bg-surface-container-lowest rounded-xl p-lg soft-drop-shadow flex flex-col items-center text-center gap-sm">
    <span class="material-symbols-outlined text-primary text-5xl">child_care</span>
    @if(auth()->user()->isAdmin())
    <h3 class="font-headline-sm text-headline-sm text-on-surface">No child registered yet</h3>
    <p class="text-body-md text-on-surface-variant max-w-md">Growth and immunization records appear here once a child is registered.</p>
    <a href="{{ route('register') }}" class="mt-sm px-md py-sm bg-primary text-on-primary rounded-lg font-label-md text-label-md">Register a child</a>
    @else
    <h3 class="font-headline-sm text-headline-sm text-on-surface">No child linked to your account yet</h3>
    <p class="text-body-md text-on-surface-variant max-w-md">Ask your midwife at the health station to link your child's record to you.</p>
    <a href="{{ route('patient.portal') }}" class="mt-sm py-sm text-primary font-label-md text-label-md hover:underline">Back to My Portal</a>
    @endif
</div>
@endsection
