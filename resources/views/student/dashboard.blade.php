<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold mb-0">Student Dashboard</h2>
    </x-slot>

    <div class="mb-4">
        <h3 class="h5 mb-3">Assigned Exams</h3>
        <div class="row g-3">
            @forelse($assignedExams as $exam)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $exam->title }}</h5>
                            <p class="card-text"><strong>Subject:</strong> {{ $exam->subject->name }}</p>
                            <p class="card-text"><strong>Time Limit:</strong> {{ $exam->time_limit }} minutes</p>
                            <p class="card-text"><strong>Total Marks:</strong> {{ $exam->total_marks }}</p>
                            <a href="{{ route('student.exams.show', $exam) }}" class="btn btn-primary">Take Exam</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">No exams assigned to your class.</div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-4">
        <h3 class="h5 mb-3">Completed Exams</h3>
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Score</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($completedExams as $exam)
                                @php
                                    $attempt = auth()->user()->examAttempts()->where('exam_id', $exam->id)->where('status', 'submitted')->orderBy('score', 'desc')->first();
                                @endphp
                                <tr>
                                    <td>{{ $exam->title }}</td>
                                    <td>{{ $exam->subject->name }}</td>
                                    <td>
                                        @if($attempt)
                                            {{ $attempt->score }} / {{ $attempt->total_marks }}
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('student.exams.result', $exam) }}" class="btn btn-sm btn-outline-primary">View Result</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No completed exams</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
