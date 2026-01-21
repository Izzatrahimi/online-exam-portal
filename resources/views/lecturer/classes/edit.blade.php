<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold mb-0">Edit Class</h2>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="POST" action="{{ route('lecturer.classes.update', $class) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $class->name) }}" required class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $class->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-3">Manage Students</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Available Students</label>
                                    <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto; background-color: #f8f9fa;">
                                        @php
                                            $classStudentIds = $class->students->pluck('id')->toArray();
                                        @endphp
                                        @if($allStudents->isEmpty())
                                            <p class="text-muted mb-0">No students available.</p>
                                        @else
                                            <div class="list-group list-group-flush">
                                                @foreach($allStudents as $student)
                                                    <label class="list-group-item">
                                                        <input type="checkbox" name="students[]" value="{{ $student->id }}" class="form-check-input me-2" {{ in_array($student->id, $classStudentIds) ? 'checked' : '' }}>
                                                        <span>{{ $student->name }}</span>
                                                        <small class="text-muted d-block ms-4">{{ $student->email }}</small>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Class Students ({{ $class->students->count() }})</label>
                                    <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto; background-color: #e7f3ff;">
                                        @if($class->students->isEmpty())
                                            <p class="text-muted mb-0">No students in this class yet.</p>
                                        @else
                                            <div class="list-group list-group-flush">
                                                @foreach($class->students as $student)
                                                    <div class="list-group-item d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <strong>{{ $student->name }}</strong>
                                                            <small class="text-muted d-block">{{ $student->email }}</small>
                                                        </div>
                                                        <span class="badge bg-primary">Added</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('lecturer.classes.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Class</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
