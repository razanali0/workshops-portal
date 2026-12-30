@extends('layouts.app')

@section('title', 'Edit Workshop - SkillHub Portal')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <a href="{{ route('workshops.index') }}"
               class="btn btn-outline-secondary btn-sm mb-4">
                &larr; Back to All Workshops
            </a>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <h1 class="fw-bold mb-1">Edit Workshop</h1>
                    <p class="text-muted mb-4">
                        Update the workshop details below.
                        Fields marked with <span class="text-danger">*</span> are required.
                    </p>

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Please fix the {{ $errors->count() }} error(s) below.</strong>
                        </div>
                    @endif

                    <form action="{{ route('workshops.update', $workshop->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">
                                Title <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="title" name="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $workshop->title) }}">

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            {{-- Category --}}
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label fw-semibold">
                                    Category <span class="text-danger">*</span>
                                </label>

                                <select id="category" name="category"
                                        class="form-select @error('category') is-invalid @enderror">

                                    <option value="">-- Choose a category --</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category }}"
                                            @selected(old('category', $workshop->category) === $category)>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Trainer --}}
                            <div class="col-md-6 mb-3">
                                <label for="trainer" class="form-label fw-semibold">
                                    Trainer <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="trainer" name="trainer"
                                       class="form-control @error('trainer') is-invalid @enderror"
                                       value="{{ old('trainer', $workshop->trainer) }}">

                                @error('trainer')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">

                            {{-- Date --}}
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label fw-semibold">
                                    Date <span class="text-danger">*</span>
                                </label>

                                <input type="date" id="date" name="date"
                                       class="form-control @error('date') is-invalid @enderror"
                                       value="{{ old('date', \Carbon\Carbon::parse($workshop->date)->format('Y-m-d')) }}">

                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Location --}}
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label fw-semibold">
                                    Location <span class="text-danger">*</span>
                                </label>

                                <select id="location" name="location"
                                        class="form-select @error('location') is-invalid @enderror">

                                    <option value="">-- Choose a location --</option>

                                    <optgroup label="Computer Labs (max {{ \App\Models\Workshop::LAB_CAPACITY }} seats)">
                                        @foreach ($locations as $location => $maxSeats)
                                            @if ($maxSeats === \App\Models\Workshop::LAB_CAPACITY)
                                                <option value="{{ $location }}"
                                                        data-max="{{ $maxSeats }}"
                                                        @selected(old('location', $workshop->location) === $location)>
                                                    {{ $location }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </optgroup>

                                    <optgroup label="Lecture Halls (max {{ \App\Models\Workshop::HALL_CAPACITY }} seats)">
                                        @foreach ($locations as $location => $maxSeats)
                                            @if ($maxSeats === \App\Models\Workshop::HALL_CAPACITY)
                                                <option value="{{ $location }}"
                                                        data-max="{{ $maxSeats }}"
                                                        @selected(old('location', $workshop->location) === $location)>
                                                    {{ $location }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </optgroup>
                                </select>

                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Seats --}}
                        <div class="mb-3">
                            <label for="seats" class="form-label fw-semibold">
                                Available Seats <span class="text-danger">*</span>
                            </label>

                            <input type="number" id="seats" name="seats"
                                   min="0"
                                   max="{{ \App\Models\Workshop::HALL_CAPACITY }}"
                                   class="form-control @error('seats') is-invalid @enderror"
                                   value="{{ old('seats', $workshop->seats) }}">

                            @error('seats')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div id="seats-help" class="form-text">
                                Labs allow up to {{ \App\Models\Workshop::LAB_CAPACITY }} seats,
                                halls up to {{ \App\Models\Workshop::HALL_CAPACITY }} seats.
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                Description <span class="text-danger">*</span>
                            </label>

                            <textarea id="description" name="description" rows="4"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $workshop->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                Update Workshop
                            </button>

                            <a href="{{ route('workshops.index') }}"
                               class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Dynamic Seat Limit --}}
    <script>
        const locationSelect = document.getElementById('location');

        locationSelect.addEventListener('change', function () {
            const max = this.selectedOptions[0]?.dataset.max;
            const seats = document.getElementById('seats');
            const help = document.getElementById('seats-help');

            if (max) {
                seats.max = max;
                help.textContent = 'This location allows up to ' + max + ' seats.';
            }
        });

        locationSelect.dispatchEvent(new Event('change'));
    </script>
@endsection
