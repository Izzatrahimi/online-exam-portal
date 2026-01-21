<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold mb-0">Exam Result</h2>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card mb-3">
                <div class="card-body">
                    <h3 class="h4 fw-bold mb-3">{{ $exam->title }}</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Subject:</strong> {{ $exam->subject->name }}</p>
                            <p class="mb-0"><strong>Time Spent:</strong> {{ floor($attempt->time_spent / 60) }} minutes {{ $attempt->time_spent % 60 }} seconds</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Score:</strong> {{ $attempt->score }} / {{ $attempt->total_marks }}</p>
                            <p class="mb-0"><strong>Percentage:</strong> {{ $attempt->total_marks > 0 ? round(($attempt->score / $attempt->total_marks) * 100, 2) : 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Your Answers</h5>
                </div>
                <div class="card-body">
                    @foreach($exam->questions as $question)
                        @php
                            $answer = $answers[$question->id] ?? null;
                            $answerModel = $answers[$question->id] ?? null;
                            $marksObtained = $answerModel ? $answerModel->marks_obtained : 0;
                        @endphp
                        <div class="card mb-3">
                            <div class="card-body">
                                <p class="fw-bold mb-3">{{ $loop->iteration }}. {{ $question->question_text }} <span class="text-muted">({{ $question->marks }} marks)</span></p>
                                
                                @if($question->question_type === 'multiple_choice' && $question->options)
                                    <div class="mb-2">
                                        @foreach($question->options as $option)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" disabled {{ $answer && $answer->answer_text === $option ? 'checked' : '' }}>
                                                <label class="form-check-label {{ $answer && $answer->answer_text === $option && $answer->answer_text === $question->correct_answer ? 'text-success fw-bold' : ($answer && $answer->answer_text === $option ? 'text-danger' : '') }}">
                                                    {{ $option }}
                                                    @if($option === $question->correct_answer)
                                                        <span class="badge bg-success ms-2">Correct</span>
                                                    @endif
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="mb-2">
                                        <p class="fw-bold">Your Answer:</p>
                                        <div class="alert alert-light">{{ $answer ? $answer->answer_text : 'No answer provided' }}</div>
                                    </div>
                                @endif

                                @if($answer)
                                    <p class="mb-0">
                                        <span class="badge {{ $answer->answer_text === $question->correct_answer ? 'bg-success' : 'bg-danger' }}">
                                            Marks Obtained: {{ $marksObtained }} / {{ $question->marks }}
                                        </span>
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-4">
                        <a href="{{ route('student.dashboard') }}" class="btn btn-primary">
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
