
@props(['workshop'])

<div class="col-md-4 mb-4">
    <div class="card portal-card h-100 shadow-sm border-0">
        <div class="card-body d-flex flex-column">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-info text-dark">
                    {{ $workshop->category }}
                </span>

                @if($workshop->seats > 0)
                    <span class="badge bg-success">
                        {{ $workshop->seats }} Seats Left
                    </span>
                @else
                    <span class="badge bg-danger">Full</span>
                @endif
            </div>

            <h5 class="card-title fw-bold">
                {{ $workshop->title }}
            </h5>

            <p class="text-muted small mb-2">
                <strong>Trainer:</strong> {{ $workshop->trainer }}<br>
                <strong>Date:</strong> {{ $workshop->date }}
            </p>

            <p class="card-text text-secondary flex-grow-1">
                {{ Str::limit($workshop->description, 85) }}
            </p>

            <!-- View Details -->
            <a href="{{ route('workshops.show', $workshop->id) }}"
               class="btn btn-outline-primary mt-3 w-100">
                View Workshop Details
            </a>

            <!-- Edit Workshop -->
            <a href="{{ route('workshops.edit', $workshop->id) }}"
               class="btn btn-warning mt-2 w-100">
                Edit Workshop
            </a>

            <!-- Delete Workshop -->
            <form action="{{ route('workshops.destroy', $workshop->id) }}"
                  method="POST"
                  class="mt-2"
                  onsubmit="return confirm('Are you sure you want to delete this workshop?');">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger w-100">
                    Delete Workshop
                </button>

            </form>

        </div>
    </div>
</div>


