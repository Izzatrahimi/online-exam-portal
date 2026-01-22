<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold mb-0">Create Exam</h2>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('lecturer.exams.store') }}" id="exam-form">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input id="title" type="text" name="title" value="{{ old('title') }}" required class="form-control @error('title') is-invalid @enderror">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subject_id" class="form-label">Subject</label>
                            <select id="subject_id" name="subject_id" required class="form-select @error('subject_id') is-invalid @enderror">
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }} ({{ $subject->class->name }})</option>
                                @endforeach
                            </select>
                            @error('subject_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="time_limit" class="form-label">Time Limit (minutes)</label>
                            <input id="time_limit" type="number" name="time_limit" value="{{ old('time_limit', 15) }}" min="1" required class="form-control @error('time_limit') is-invalid @enderror">
                            @error('time_limit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="max_attempts" class="form-label">Maximum Attempts</label>
                            <input id="max_attempts" type="number" name="max_attempts" value="{{ old('max_attempts', 1) }}" min="1" required class="form-control @error('max_attempts') is-invalid @enderror">
                            @error('max_attempts')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Assign to Classes</label>
                            <div class="row">
                                @foreach(\App\Models\ClassModel::all() as $class)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="classes[]" value="{{ $class->id }}" id="class_{{ $class->id }}">
                                            <label class="form-check-label" for="class_{{ $class->id }}">
                                                {{ $class->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h5 class="fw-bold mb-3">Questions</h5>
                            <div id="questions-container">
                                <div class="question-item card mb-3">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Question Type</label>
                                            <select name="questions[0][question_type]" class="question-type form-select">
                                                <option value="multiple_choice">Multiple Choice</option>
                                                <option value="open_text">Open Text</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Question Text</label>
                                            <textarea name="questions[0][question_text]" rows="2" required class="form-control"></textarea>
                                        </div>
                                        <div class="mb-3 multiple-choice-options">
                                            <label class="form-label">Options</label>
                                            <div class="options-container">
                                                <div class="option-item mb-2">
                                                    <div class="input-group">
                                                        <input type="text" name="questions[0][options][]" placeholder="Option 1" class="form-control option-input">
                                                        <button type="button" class="btn btn-outline-danger remove-option" style="display: none;">Remove</button>
                                                    </div>
                                                </div>
                                                <div class="option-item mb-2">
                                                    <div class="input-group">
                                                        <input type="text" name="questions[0][options][]" placeholder="Option 2" class="form-control option-input">
                                                        <button type="button" class="btn btn-outline-danger remove-option" style="display: none;">Remove</button>
                                                    </div>
                                                </div>
                                                <div class="option-item mb-2">
                                                    <div class="input-group">
                                                        <input type="text" name="questions[0][options][]" placeholder="Option 3" class="form-control option-input">
                                                        <button type="button" class="btn btn-outline-danger remove-option" style="display: none;">Remove</button>
                                                    </div>
                                                </div>
                                                <div class="option-item mb-2">
                                                    <div class="input-group">
                                                        <input type="text" name="questions[0][options][]" placeholder="Option 4" class="form-control option-input">
                                                        <button type="button" class="btn btn-outline-danger remove-option">Remove</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-secondary add-option mt-2">+ Add Option</button>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Correct Answer</label>
                                            <select name="questions[0][correct_answer]" class="correct-answer form-select">
                                                <option value="">Select correct answer</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Marks</label>
                                            <input type="number" name="questions[0][marks]" value="1" min="1" required class="form-control">
                                        </div>
                                        <button type="button" class="remove-question btn btn-sm btn-outline-danger">Remove</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="add-question" class="btn btn-secondary">
                                <i class="bi bi-plus-circle"></i> Add Question
                            </button>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('lecturer.exams.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Create Exam</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let questionIndex = 1;

        function updateCorrectAnswerSelect(questionItem) {
            const options = Array.from(questionItem.querySelectorAll('.option-input'))
                .map(input => input.value)
                .filter(val => val.trim());
            
            const correctAnswerSelect = questionItem.querySelector('.correct-answer');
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

        function attachOptionHandlers(questionItem) {
            const optionsContainer = questionItem.querySelector('.options-container');
            const addOptionBtn = questionItem.querySelector('.add-option');
            
            // Update answer dropdown when options change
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
                            <input type="text" name="questions[${questionItem.dataset.index}][options][]" placeholder="Option ${optionCount}" class="form-control option-input">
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
            updateCorrectAnswerSelect(questionItem);
        }

        function updateRemoveButtonVisibility(optionsContainer) {
            const options = optionsContainer.querySelectorAll('.option-item');
            optionsContainer.querySelectorAll('.remove-option').forEach((btn, index) => {
                btn.style.display = options.length > 1 ? 'block' : 'none';
            });
        }

        document.getElementById('add-question').addEventListener('click', function() {
            const container = document.getElementById('questions-container');
            const questionHtml = `
                <div class="question-item card mb-3" data-index="${questionIndex}">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Question Type</label>
                            <select name="questions[${questionIndex}][question_type]" class="question-type form-select">
                                <option value="multiple_choice">Multiple Choice</option>
                                <option value="open_text">Open Text</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Question Text</label>
                            <textarea name="questions[${questionIndex}][question_text]" rows="2" required class="form-control"></textarea>
                        </div>
                        <div class="mb-3 multiple-choice-options">
                            <label class="form-label">Options</label>
                            <div class="options-container">
                                <div class="option-item mb-2">
                                    <div class="input-group">
                                        <input type="text" name="questions[${questionIndex}][options][]" placeholder="Option 1" class="form-control option-input">
                                        <button type="button" class="btn btn-outline-danger remove-option" style="display: none;">Remove</button>
                                    </div>
                                </div>
                                <div class="option-item mb-2">
                                    <div class="input-group">
                                        <input type="text" name="questions[${questionIndex}][options][]" placeholder="Option 2" class="form-control option-input">
                                        <button type="button" class="btn btn-outline-danger remove-option" style="display: none;">Remove</button>
                                    </div>
                                </div>
                                <div class="option-item mb-2">
                                    <div class="input-group">
                                        <input type="text" name="questions[${questionIndex}][options][]" placeholder="Option 3" class="form-control option-input">
                                        <button type="button" class="btn btn-outline-danger remove-option" style="display: none;">Remove</button>
                                    </div>
                                </div>
                                <div class="option-item mb-2">
                                    <div class="input-group">
                                        <input type="text" name="questions[${questionIndex}][options][]" placeholder="Option 4" class="form-control option-input">
                                        <button type="button" class="btn btn-outline-danger remove-option">Remove</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary add-option mt-2">+ Add Option</button>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correct Answer</label>
                            <select name="questions[${questionIndex}][correct_answer]" class="correct-answer form-select">
                                <option value="">Select correct answer</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Marks</label>
                            <input type="number" name="questions[${questionIndex}][marks]" value="1" min="1" required class="form-control">
                        </div>
                        <button type="button" class="remove-question btn btn-sm btn-outline-danger">Remove</button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', questionHtml);
            const newQuestion = container.querySelector(`[data-index="${questionIndex}"]`);
            attachQuestionHandlers(newQuestion);
            questionIndex++;
        });

        function attachQuestionHandlers(questionItem = null) {
            const questions = questionItem ? [questionItem] : document.querySelectorAll('.question-item');
            
            questions.forEach(question => {
                const questionTypeSelect = question.querySelector('.question-type');
                const multipleChoiceSection = question.querySelector('.multiple-choice-options');
                
                // Set data-index if not set
                if (!question.dataset.index) {
                    question.dataset.index = Array.from(document.querySelectorAll('.question-item')).indexOf(question);
                }
                
                // Handle question type change
                if (questionTypeSelect) {
                    questionTypeSelect.addEventListener('change', function() {
                        if (this.value === 'open_text') {
                            multipleChoiceSection.style.display = 'none';
                            question.querySelector('.mb-3:has(.correct-answer)').style.display = 'none';
                            // Add open text answer field if doesn't exist
                            if (!question.querySelector('.open-text-answer')) {
                                const openTextAnswerDiv = document.createElement('div');
                                openTextAnswerDiv.className = 'mb-3 open-text-answer';
                                openTextAnswerDiv.innerHTML = `
                                    <label class="form-label">Correct Answer</label>
                                    <input type="text" name="questions[${question.dataset.index}][correct_answer]" placeholder="Enter the exact correct answer" class="form-control">
                                `;
                                multipleChoiceSection.parentNode.insertBefore(openTextAnswerDiv, multipleChoiceSection.nextSibling);
                            }
                        } else {
                            multipleChoiceSection.style.display = 'block';
                            question.querySelector('.mb-3:has(.correct-answer)').style.display = 'block';
                            const openTextAnswer = question.querySelector('.open-text-answer');
                            if (openTextAnswer) openTextAnswer.style.display = 'none';
                        }
                    });
                    questionTypeSelect.dispatchEvent(new Event('change'));
                }
                
                // Attach option handlers
                attachOptionHandlers(question);
                
                // Remove question button
                const removeQuestionBtn = question.querySelector('.remove-question');
                if (removeQuestionBtn) {
                    removeQuestionBtn.addEventListener('click', function() {
                        question.remove();
                    });
                }
            });
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.question-item').forEach((item, index) => {
                item.dataset.index = index;
            });
            attachQuestionHandlers();
        });

        document.getElementById('exam-form').addEventListener('submit', function(e) {
            // Form is ready to submit - options are already in the correct format
        });
    </script>
</x-app-layout>
