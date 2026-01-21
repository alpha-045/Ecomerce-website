@extends('pages.outlet.Layout')
@section('main')
    <article class="art1">
        @include('pages/pagesDashboard/art1')
    </article>
    <article class="art2">
        @include('pages/pagesDashboard/art2')
    </article>
    <article class="art3">
        @include('pages/pagesDashboard/art3')
    </article>
    @auth
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>{{ session()->get('success') }}</strong>
            </div>
        @endif
    @else
        <article class="art4">
            @include('pages/pagesDashboard/art4')
        </article>
    @endauth
@endsection
