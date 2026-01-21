<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-bold mb-0">Classes</h2>
            <a href="{{ route('lecturer.classes.create') }}" class="btn btn-primary">Create Class</a>
        </div>
    </x-slot>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="accordion accordion-flush" id="classesAccordion">
                @forelse($classes as $class)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading{{ $class->id }}">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $class->id }}" aria-expanded="false" aria-controls="collapse{{ $class->id }}">
                                <strong class="me-2">{{ $class->name }}</strong>
                                <span class="badge bg-secondary">{{ $class->students_count }} Students</span>
                                @if($class->description)
                                    <span class="text-muted ms-2">{{ $class->description }}</span>
                                @endif
                            </button>
                        </h2>
                        <div id="collapse{{ $class->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $class->id }}" data-bs-parent="#classesAccordion">
                            <div class="accordion-body p-0">
                                @if($class->students->isEmpty())
                                    <p class="text-muted mb-0 p-3">No students in this class yet.</p>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-sm table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($class->students as $student)
                                                    <tr>
                                                        <td>{{ $student->name }}</td>
                                                        <td>{{ $student->email }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                <div class="p-3 border-top d-flex gap-2">
                                    <a href="{{ route('lecturer.classes.edit', $class) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('lecturer.classes.destroy', $class) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info mb-0">
                        <p class="mb-0">No classes found. <a href="{{ route('lecturer.classes.create') }}">Create your first class</a></p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        .accordion-button {
            transition: all 0.3s ease-in-out;
        }

        .accordion-button:not(.collapsed) {
            transition: all 0.3s ease-in-out;
        }

        .accordion-collapse {
            transition: height 0.35s ease-in-out, opacity 0.35s ease-in-out;
        }
    </style>
</x-app-layout>
