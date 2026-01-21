<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-bold mb-0">Exams</h2>
            <a href="{{ route('lecturer.exams.create') }}" class="btn btn-primary">Create Exam</a>
        </div>
    </x-slot>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Subject</th>
                            <th>Time Limit</th>
                            <th>Assigned Classes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $exam)
                            <tr>
                                <td>{{ $exam->title }}</td>
                                <td>{{ $exam->subject->name }}</td>
                                <td>{{ $exam->time_limit }} minutes</td>
                                <td>
                                    @foreach($exam->examAssignments as $assignment)
                                        <span class="badge bg-primary me-1">{{ $assignment->class->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($exam->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('lecturer.exams.show', $exam) }}" class="btn btn-sm btn-outline-primary me-1">View</a>
                                    <a href="{{ route('lecturer.exams.edit', $exam) }}" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                                    <form action="{{ route('lecturer.exams.destroy', $exam) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No exams found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
