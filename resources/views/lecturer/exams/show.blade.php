<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold mb-0">Exam Details</h2>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="h4 fw-bold mb-3">{{ $exam->title }}</h3>
                    <p class="mb-2"><strong>Subject:</strong> {{ $exam->subject->name }}</p>
                    <p class="mb-2"><strong>Time Limit:</strong> {{ $exam->time_limit }} minutes</p>
                    <p class="mb-3"><strong>Total Marks:</strong> {{ $exam->total_marks }}</p>
                    @if($exam->description)
                        <p class="mb-3"><strong>Description:</strong> {{ $exam->description }}</p>
                    @endif

                    <hr>

                    <h4 class="h5 fw-bold mt-4 mb-3">Questions</h4>
                    @foreach($exam->questions as $question)
                        <div class="card mb-3">
                            <div class="card-body">
                                <p class="fw-bold mb-2">{{ $loop->iteration }}. {{ $question->question_text }} <span class="text-muted">({{ $question->marks }} marks)</span></p>
                                @if($question->question_type === 'multiple_choice' && $question->options)
                                    <ul class="list-group list-group-flush">
                                        @foreach($question->options as $option)
                                            <li class="list-group-item">{{ $option }}</li>
                                        @endforeach
                                    </ul>
                                    <p class="mt-2 text-success"><strong>Correct Answer:</strong> {{ $question->correct_answer }}</p>
                                @elseif($question->question_type === 'open_text')
                                    <div class="alert alert-info mt-2">
                                        <p class="mb-0"><strong>Correct Answer:</strong></p>
                                        <p class="mb-0 mt-1">{{ $question->correct_answer ?? 'Not set' }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-4">
                        <a href="{{ route('lecturer.exams.index') }}" class="btn btn-secondary">Back to Exams</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
