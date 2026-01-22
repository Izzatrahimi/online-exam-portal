<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold mb-0">Edit Exam</h2>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="POST" action="{{ route('lecturer.exams.update', $exam) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input id="title" type="text" name="title" value="{{ old('title', $exam->title) }}" required class="form-control @error('title') is-invalid @enderror">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subject_id" class="form-label">Subject</label>
                            <select id="subject_id" name="subject_id" required class="form-select @error('subject_id') is-invalid @enderror">
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id', $exam->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->name }} ({{ $subject->class->name }})</option>
                                @endforeach
                            </select>
                            @error('subject_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $exam->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="time_limit" class="form-label">Time Limit (minutes)</label>
                            <input id="time_limit" type="number" name="time_limit" value="{{ old('time_limit', $exam->time_limit) }}" min="1" required class="form-control @error('time_limit') is-invalid @enderror">
                            @error('time_limit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="max_attempts" class="form-label">Maximum Attempts</label>
                            <input id="max_attempts" type="number" name="max_attempts" value="{{ old('max_attempts', $exam->max_attempts) }}" min="1" required class="form-control @error('max_attempts') is-invalid @enderror">
                            @error('max_attempts')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Assign to Classes</label>
                            <div class="row">
                                @php
                                    $assignedClassIds = $exam->examAssignments->pluck('class_id')->toArray();
                                @endphp
                                @foreach($classes as $class)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="classes[]" value="{{ $class->id }}" id="class_{{ $class->id }}" {{ in_array($class->id, $assignedClassIds) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="class_{{ $class->id }}">
                                                {{ $class->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="is_active" class="form-label">Status</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ $exam->is_active ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active
                                </label>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-3">Questions</h5>
                            @if($exam->questions->isEmpty())
                                <p class="text-muted">No questions in this exam yet.</p>
                            @else
                                <div id="questions-edit-container">
                                    @foreach($exam->questions as $question)
                                        <div class="question-edit-item card mb-3" data-question-id="{{ $question->id }}">
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Question Type</label>
                                                    <select name="questions[{{ $question->id }}][question_type]" class="question-type form-select">
                                                        <option value="multiple_choice" {{ $question->question_type === 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                                        <option value="open_text" {{ $question->question_type === 'open_text' ? 'selected' : '' }}>Open Text</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Question Text</label>
                                                    <textarea name="questions[{{ $question->id }}][question_text]" rows="2" required class="form-control">{{ $question->question_text }}</textarea>
                                                </div>

                                                @if($question->question_type === 'multiple_choice')
                                                    <div class="mb-3 multiple-choice-options">
                                                        <label class="form-label">Options</label>
                                                        <div class="options-container">
                                                            @foreach($question->options ?? [] as $index => $option)
                                                                <div class="option-item mb-2">
                                                                    <div class="input-group">
                                                                        <input type="text" name="questions[{{ $question->id }}][options][]" value="{{ $option }}" class="form-control option-input">
                                                                        <button type="button" class="btn btn-outline-danger remove-option" {{ count($question->options ?? []) <= 1 ? 'style=display:none' : '' }}>Remove</button>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary add-option mt-2">+ Add Option</button>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Correct Answer</label>
                                                        <select name="questions[{{ $question->id }}][correct_answer]" class="correct-answer form-select">
                                                            <option value="">Select correct answer</option>
                                                            @foreach($question->options ?? [] as $option)
                                                                <option value="{{ $option }}" {{ $question->correct_answer === $option ? 'selected' : '' }}>{{ $option }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                @else
                                                    <div class="mb-3">
                                                        <label class="form-label">Correct Answer</label>
                                                        <input type="text" name="questions[{{ $question->id }}][correct_answer]" value="{{ $question->correct_answer ?? '' }}" placeholder="Enter the exact correct answer" class="form-control">
                                                    </div>
                                                @endif

                                                <div class="mb-3">
                                                    <label class="form-label">Marks</label>
                                                    <input type="number" name="questions[{{ $question->id }}][marks]" value="{{ $question->marks }}" min="1" required class="form-control">
                                                </div>

                                                <button type="button" class="remove-question btn btn-sm btn-outline-danger">Delete Question</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('lecturer.exams.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Exam</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateCorrectAnswerSelect(questionItem) {
            const options = Array.from(questionItem.querySelectorAll('.option-input'))
                .map(input => input.value)
                .filter(val => val.trim());
            
            const correctAnswerSelect = questionItem.querySelector('.correct-answer');
            if (!correctAnswerSelect) return;
            
            const currentValue = correctAnswerSelect.value;
            
            correctAnswerSelect.innerHTML = '<option value="">Select correct answer</option>';
            
            options.forEach(option => {
                const optionElement = document.createElement('option');
                optionElement.value = option;
                optionElement.textContent = option;
                correctAnswerSelect.appendChild(optionElement);
            });
            
            if (options.includes(currentValue)) {
                correctAnswerSelect.value = currentValue;
            }
        }

        function updateRemoveButtonVisibility(optionsContainer) {
            const options = optionsContainer.querySelectorAll('.option-item');
            optionsContainer.querySelectorAll('.remove-option').forEach((btn) => {
                btn.style.display = options.length > 1 ? 'block' : 'none';
            });
        }

        function attachQuestionEditHandlers(questionItem) {
            const questionTypeSelect = questionItem.querySelector('.question-type');
            const multipleChoiceSection = questionItem.querySelector('.multiple-choice-options');
            const optionsContainer = questionItem.querySelector('.options-container');
            const addOptionBtn = questionItem.querySelector('.add-option');

            // Handle question type change
            if (questionTypeSelect) {
                questionTypeSelect.addEventListener('change', function() {
                    if (this.value === 'open_text') {
                        if (multipleChoiceSection) multipleChoiceSection.style.display = 'none';
                        const correctAnswerSelect = questionItem.querySelector('.mb-3:has(.correct-answer)');
                        if (correctAnswerSelect && correctAnswerSelect.querySelector('select')) {
                            correctAnswerSelect.style.display = 'none';
                        }
                        if (!questionItem.querySelector('.open-text-answer')) {
                            const openTextAnswerDiv = document.createElement('div');
                            openTextAnswerDiv.className = 'mb-3 open-text-answer';
                            openTextAnswerDiv.innerHTML = `
                                <label class="form-label">Correct Answer</label>
                                <input type="text" name="questions[${questionItem.dataset.questionId}][correct_answer]" placeholder="Enter the exact correct answer" class="form-control">
                            `;
                            if (multipleChoiceSection) {
                                multipleChoiceSection.parentNode.insertBefore(openTextAnswerDiv, multipleChoiceSection.nextSibling);
                            }
                        }
                    } else {
                        if (multipleChoiceSection) multipleChoiceSection.style.display = 'block';
                        const correctAnswerSelect = questionItem.querySelector('.mb-3:has(.correct-answer)');
                        if (correctAnswerSelect && correctAnswerSelect.querySelector('select')) {
                            correctAnswerSelect.style.display = 'block';
                        }
                        const openTextAnswer = questionItem.querySelector('.open-text-answer');
                        if (openTextAnswer) openTextAnswer.remove();
                    }
                });
            }

            // Handle option changes
            if (optionsContainer) {
                questionItem.querySelectorAll('.option-input').forEach(input => {
                    input.addEventListener('change', () => updateCorrectAnswerSelect(questionItem));
                    input.addEventListener('keyup', () => updateCorrectAnswerSelect(questionItem));
                });

                // Remove option button
                questionItem.querySelectorAll('.remove-option').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        this.closest('.option-item').remove();
                        updateCorrectAnswerSelect(questionItem);
                        updateRemoveButtonVisibility(optionsContainer);
                    });
                });

                // Add option button
                if (addOptionBtn) {
                    addOptionBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        const optionCount = optionsContainer.children.length + 1;
                        const newOption = document.createElement('div');
                        newOption.className = 'option-item mb-2';
                        newOption.innerHTML = `
                            <div class="input-group">
                                <input type="text" name="questions[${questionItem.dataset.questionId}][options][]" placeholder="Option ${optionCount}" class="form-control option-input">
                                <button type="button" class="btn btn-outline-danger remove-option">Remove</button>
                            </div>
                        `;
                        optionsContainer.appendChild(newOption);

                        const newInput = newOption.querySelector('.option-input');
                        newInput.addEventListener('change', () => updateCorrectAnswerSelect(questionItem));
                        newInput.addEventListener('keyup', () => updateCorrectAnswerSelect(questionItem));

                        newOption.querySelector('.remove-option').addEventListener('click', function(e) {
                            e.preventDefault();
                            newOption.remove();
                            updateCorrectAnswerSelect(questionItem);
                            updateRemoveButtonVisibility(optionsContainer);
                        });

                        updateRemoveButtonVisibility(optionsContainer);
                    });
                }

                updateRemoveButtonVisibility(optionsContainer);
            }

            // Remove question button
            const removeQuestionBtn = questionItem.querySelector('.remove-question');
            if (removeQuestionBtn) {
                removeQuestionBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (confirm('Are you sure you want to delete this question?')) {
                        questionItem.remove();
                    }
                });
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.question-edit-item').forEach((item) => {
                item.dataset.questionId = item.dataset.questionId || item.getAttribute('data-question-id');
                attachQuestionEditHandlers(item);
            });
        });
    </script>
</x-app-layout>
