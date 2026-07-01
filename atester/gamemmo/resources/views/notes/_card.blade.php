<div class="col-sm-6 col-xl-4">
    <div class="card h-100" style="background:{{ $note->color ?: '#fef9c3' }};border:none">
        <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="fw-bold mb-0">{{ $note->title }}</h6>
                <div class="d-flex gap-1 ms-2">
                    <form action="{{ route('notes.pin', $note) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm p-1 border-0 bg-transparent" title="{{ $note->is_pinned ? 'Désépingler' : 'Épingler' }}">
                            <i class="bi bi-pin{{ $note->is_pinned ? '-angle-fill text-warning' : '' }}"></i>
                        </button>
                    </form>
                    <button class="btn btn-sm p-1 border-0 bg-transparent"
                            data-bs-toggle="modal" data-bs-target="#editNote{{ $note->id }}Modal">
                        <i class="bi bi-pencil"></i>
                    </button>
                </div>
            </div>
            @if($note->content)
                <p class="small text-dark mb-2 flex-grow-1" style="white-space:pre-wrap">{{ Str::limit($note->content, 200) }}</p>
            @endif
            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top border-dark border-opacity-10">
                <span class="text-muted" style="font-size:.72rem">
                    {{ $note->user->name ?? '' }} · {{ $note->updated_at->diffForHumans() }}
                </span>
            </div>
        </div>
    </div>
</div>
