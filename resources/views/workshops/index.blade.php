{{-- Workshops index page: lists all workshops using the workshop-card component --}}

@extends('layouts.app')

@section('title', 'All Workshops - SkillHub Portal')

@section('content')
    {{-- Page header --}}
    <div class="text-center mb-4">
        <h1 class="fw-bold">All Workshops</h1>
        <p class="text-muted">
            Browse our upcoming training workshops and pick the one that fits your goals.
        </p>
        <a href="{{ route('workshops.create') }}" class="btn btn-success">
            + Add Workshop
        </a>
    </div>

    {{-- Stats bar: numbers calculated in WorkshopController@index --}}
    <div class="row text-center mb-4 g-3">
        <div class="col-6 col-md-3">
            <div class="bg-white rounded shadow-sm p-3">
                <div class="fs-3 fw-bold text-primary">{{ $stats['total'] }}</div>
                <div class="small text-muted">Workshops</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="bg-white rounded shadow-sm p-3">
                <div class="fs-3 fw-bold text-success">{{ $stats['seats'] }}</div>
                <div class="small text-muted">Seats Available</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="bg-white rounded shadow-sm p-3">
                <div class="fs-3 fw-bold text-danger">{{ $stats['full'] }}</div>
                <div class="small text-muted">Fully Booked</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="bg-white rounded shadow-sm p-3">
                <div class="fs-3 fw-bold text-info">{{ $stats['categories'] }}</div>
                <div class="small text-muted">Categories</div>
            </div>
        </div>
    </div>

    {{-- Search: a GET form, so the search term stays in the URL (?search=...) --}}
    <form action="{{ route('workshops.index') }}" method="GET" class="row justify-content-center mb-3">
        <div class="col-md-8 col-lg-6">
            @if ($selectedCategory)
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <div class="input-group">
                <input type="search" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Search by title, trainer or description..." aria-label="Search workshops">
                <button type="submit" class="btn btn-primary">Search</button>
                @if ($search !== '')
                    <a href="{{ route('workshops.index', array_filter(['category' => $selectedCategory])) }}"
                       class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </div>
    </form>

    {{-- Category filter: each button keeps the current search and sets ?category= --}}
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="{{ route('workshops.index', array_filter(['search' => $search])) }}"
           class="btn btn-sm {{ $selectedCategory ? 'btn-outline-primary' : 'btn-primary' }}">
            All
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('workshops.index', array_filter(['category' => $category, 'search' => $search])) }}"
               class="btn btn-sm {{ $selectedCategory === $category ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $category }}
            </a>
        @endforeach
    </div>

    {{-- Workshop list: 9 per page --}}
    <div class="row">
        @forelse ($workshops as $workshop)
            @if ($loop->first)
                <div class="col-12 mb-3 text-muted small">
                    Showing {{ $workshops->firstItem() }}–{{ $workshops->lastItem() }} of {{ $workshops->total() }} workshops
                    @if ($selectedCategory)
                        in <strong>{{ $selectedCategory }}</strong>
                    @endif
                    @if ($search !== '')
                        matching "<strong>{{ $search }}</strong>"
                    @endif
                </div>
            @endif

            <x-workshop-card :workshop="$workshop" />
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    No workshops found
                    @if ($search !== '')
                        for "<strong>{{ $search }}</strong>"
                    @endif
                    @if ($selectedCategory)
                        in <strong>{{ $selectedCategory }}</strong>
                    @endif.
                    <a href="{{ route('workshops.index') }}" class="alert-link">Show all workshops</a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Page links (‹ 1 2 ›) only: the "Showing X–Y of Z" line is already shown above the cards --}}
    <nav class="d-flex justify-content-center mt-3" aria-label="Workshop pages">
        {{ $workshops->links('pagination::bootstrap-4') }}
    </nav>
@endsection
