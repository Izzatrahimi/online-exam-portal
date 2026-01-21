<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-bold mb-0">{{ $exam->title }}</h2>
            <div class="h5 fw-bold mb-0" id="timer">
                <span id="time-display" class="badge bg-primary">00:00</span>
            </div>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card mb-3">
                <div class="card-body">
                    <p class="mb-1"><strong>Subject:</strong> {{ $exam->subject->name }}</p>
                    <p class="mb-1"><strong>Time Limit:</strong> {{ $exam->time_limit }} minutes</p>
                    <p class="mb-0"><strong>Total Marks:</strong> {{ $exam->total_marks }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('student.exams.submit', $exam) }}" id="exam-form">
                @csrf

                <div class="card shadow-sm">
                    <div class="card-body">
                        @foreach($exam->questions as $question)
                            <div class="card mb-3">
                                <div class="card-body">
                                    <p class="fw-bold mb-3">{{ $loop->iteration }}. {{ $question->question_text }} <span class="text-muted">({{ $question->marks }} marks)</span></p>
                                    
                                    @if($question->question_type === 'multiple_choice' && $question->options)
                                        <div class="form-check-group">
                                            @foreach($question->options as $option)
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" 
                                                        id="q{{ $question->id }}_{{ $loop->index }}"
                                                        {{ isset($answers[$question->id]) && $answers[$question->id] === $option ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="q{{ $question->id }}_{{ $loop->index }}">
                                                        {{ $option }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <textarea name="answers[{{ $question->id }}]" rows="4" 
                                            class="form-control"
                                            placeholder="Type your answer here...">{{ $answers[$question->id] ?? '' }}</textarea>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" id="submit-btn" class="btn btn-success btn-lg">
                                Submit Exam
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        let timeRemaining = Math.max(0, Math.floor({{ $timeRemaining }}));
        const timerElement = document.getElementById('time-display');
        const examForm = document.getElementById('exam-form');
        const submitBtn = document.getElementById('submit-btn');

        function updateTimer() {
            if (timeRemaining <= 0) {
                timerElement.textContent = '00:00';
                timerElement.className = 'badge bg-danger';
                alert('Time is up! The exam will be submitted automatically.');
                examForm.submit();
                return;
            }

            const minutes = Math.floor(timeRemaining / 60);
            const seconds = timeRemaining % 60;
            timerElement.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

            if (timeRemaining <= 300) {
                timerElement.className = 'badge bg-danger';
            } else {
                timerElement.className = 'badge bg-primary';
            }

            timeRemaining = Math.max(0, timeRemaining - 1);

            setTimeout(updateTimer, 1000);
        }

        updateTimer();

        examForm.addEventListener('submit', function(e) {
            if (timeRemaining <= 0) {
                e.preventDefault();
                return false;
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
        });

        setInterval(function() {
            const answers = {};
            
            document.querySelectorAll('input[type="radio"]:checked, textarea[name^="answers"]').forEach(function(input) {
                const name = input.name.match(/answers\[(\d+)\]/);
                if (name) {
                    answers[name[1]] = input.value;
                }
            });

            fetch('{{ route("student.exams.submitAnswer", $exam) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ answers: answers })
            }).catch(function(error) {
                console.error('Error saving answers:', error);
            });
        }, 30000);
    </script>
</x-app-layout>
