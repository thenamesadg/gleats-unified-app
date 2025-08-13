@extends('master')

@section('title', 'Edit SWMS Template')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Edit SWMS Template</h1>

    <form method="POST" action="{{ route('swmstemplate.update', $swmsTemplate->id) }}" id="formTemplate">
        @csrf
        @method('PUT')
        
        <input type="hidden" name="template_structure" id="templateStructureInput">

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $swmsTemplate->title) }}">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" required>{{ old('description', $swmsTemplate->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="swms_template_id" class="form-label">SWMS Template ID</label>
            <input type="text" class="form-control" id="swms_template_id" value="{{ $swmsTemplate->swms_template_id }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Created By</label>
            <input type="text" class="form-control" value="{{ $swmsTemplate->createdBy->name }}" readonly>
        </div>

        <hr />

        <div id="form-fields">
            @foreach($templateStructure as $index => $field)
                <div class="mb-3 border p-3 field-item">
                    <div class="mb-2">
                        <label class="form-label">Field ID:</label>
                        <input type="text" class="form-control field-id" value="{{ $field['id'] }}">
                    </div>

                    @if($field['type'] === 'heading' || $field['type'] === 'paragraph_text')
                        <div class="mb-2 text-content-div">
                            <label class="form-label">{{ $field['type'] === 'heading' ? 'Heading Text:' : 'Paragraph Text:' }}</label>
                            <textarea class="form-control text-content" rows="3">{{ $field['text'] }}</textarea>
                        </div>
                    @elseif($field['type'] !== 'line_separator')
                        <div class="mb-2 question-text-div">
                            <label class="form-label">Question Text:</label>
                            <input type="text" class="form-control question-text" value="{{ $field['question_text'] }}">
                        </div>
                    @endif

                    <div class="mb-2">
                        <label class="form-label">Field Type:</label>
                        <select class="form-select field-type">
                            <option value="short_text" {{ $field['type'] == 'short_text' ? 'selected' : '' }}>Short Text</option>
                            <option value="long_text" {{ $field['type'] == 'long_text' ? 'selected' : '' }}>Long Text</option>
                            <option value="number" {{ $field['type'] == 'number' ? 'selected' : '' }}>Number</option>
                            <option value="date" {{ $field['type'] == 'date' ? 'selected' : '' }}>Date</option>
                            <option value="checkbox" {{ $field['type'] == 'checkbox' ? 'selected' : '' }}>Checkbox</option>
                            <option value="multiple_choice" {{ $field['type'] == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                            <option value="dropdown" {{ $field['type'] == 'dropdown' ? 'selected' : '' }}>Dropdown</option>
                            <option value="heading" {{ $field['type'] == 'heading' ? 'selected' : '' }}>Heading</option>
                            <option value="line_separator" {{ $field['type'] == 'line_separator' ? 'selected' : '' }}>Line Separator</option>
                            <option value="paragraph_text" {{ $field['type'] == 'paragraph_text' ? 'selected' : '' }}>Long Text (Non-Question)</option>
                        </select>
                    </div>

                    @if($field['type'] == 'multiple_choice' || $field['type'] == 'dropdown')
                        <div class="mb-2 options-container">
                            <label class="form-label">Options (one per line):</label>
                            <textarea class="form-control options-text" rows="3">{{ isset($field['options']) ? implode("\n", $field['options']) : '' }}</textarea>
                        </div>
                    @else
                        <div class="mb-2 options-container" style="display: none;">
                            <label class="form-label">Options (one per line):</label>
                            <textarea class="form-control options-text" rows="3"></textarea>
                        </div>
                    @endif

                    <div class="mb-2 numbering-div" style="{{ $field['type'] === 'line_separator' ? 'display: none;' : '' }}">
                        <label class="form-label">Will this be numbered?</label>
                        <input type="checkbox" class="form-check-input is-numbered" {{ !empty($field['is_numbered']) ? 'checked' : '' }}>
                    </div>
                    <div class="mb-2 number-container" style="{{ !empty($field['is_numbered']) ? '' : 'display: none;' }}">
                        <label class="form-label">Number:</label>
                        <input type="number" class="form-control field-number" min="1" value="{{ $field['number'] ?? '' }}">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Group with last item</label>
                        <input type="checkbox" class="form-check-input group-with-last" {{ !empty($field['group_with_last']) ? 'checked' : '' }}>
                    </div>

                    <button type="button" class="btn btn-danger btn-sm remove-field">Remove</button>
                </div>
            @endforeach
        </div>

        <button type="button" id="addFieldBtn" class="btn btn-secondary mb-3">Add Field</button>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Update Template</button>
            <a href="{{ route('swmstemplate.show', $swmsTemplate->id) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formFields = document.getElementById('form-fields');
    const addFieldBtn = document.getElementById('addFieldBtn');
    let fieldCounter = {{ count($templateStructure) }};

    function addFieldToForm(fieldData = null) {
        const fieldDiv = document.createElement('div');
        fieldDiv.className = 'mb-3 border p-3 field-item';

        const fieldId = fieldData ? fieldData.id : `field_${fieldCounter++}`;

        fieldDiv.innerHTML = `
            <div class="mb-2">
                <label class="form-label">Field ID:</label>
                <input type="text" class="form-control field-id" value="${fieldId}">
            </div>
            <div class="mb-2 question-text-div">
                <label class="form-label">Question Text:</label>
                <input type="text" class="form-control question-text" value="${fieldData ? fieldData.question_text || '' : ''}">
            </div>
            <div class="mb-2 text-content-div" style="display: none;">
                <label class="form-label">Text Content:</label>
                <textarea class="form-control text-content" rows="3">${fieldData ? fieldData.text || '' : ''}</textarea>
            </div>
            <div class="mb-2">
                <label class="form-label">Field Type:</label>
                <select class="form-select field-type">
                    <option value="short_text">Short Text</option>
                    <option value="long_text">Long Text</option>
                    <option value="number">Number</option>
                    <option value="date">Date</option>
                    <option value="checkbox">Checkbox</option>
                    <option value="multiple_choice">Multiple Choice</option>
                    <option value="dropdown">Dropdown</option>
                    <option value="heading">Heading</option>
                    <option value="line_separator">Line Separator</option>
                    <option value="paragraph_text">Long Text (Non-Question)</option>
                </select>
            </div>
            <div class="mb-2 options-container" style="display: none;">
                <label class="form-label">Options (one per line):</label>
                <textarea class="form-control options-text" rows="3">${fieldData && fieldData.options ? fieldData.options.join('\n') : ''}</textarea>
            </div>
            <div class="mb-2 numbering-div">
                <label class="form-label">Will this be numbered?</label>
                <input type="checkbox" class="form-check-input is-numbered" ${fieldData && fieldData.is_numbered ? 'checked' : ''}>
            </div>
            <div class="mb-2 number-container" style="${fieldData && fieldData.is_numbered ? '' : 'display: none;'}">
                <label class="form-label">Number:</label>
                <input type="number" class="form-control field-number" min="1" value="${fieldData && fieldData.number ? fieldData.number : ''}">
            </div>
            <div class="mb-2">
                <label class="form-label">Group with last item</label>
                <input type="checkbox" class="form-check-input group-with-last" ${fieldData && fieldData.group_with_last ? 'checked' : ''}>
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-field">Remove</button>
        `;

        const fieldTypeSelect = fieldDiv.querySelector('.field-type');
        const optionsContainer = fieldDiv.querySelector('.options-container');
        const questionTextDiv = fieldDiv.querySelector('.question-text-div');
        const textContentDiv = fieldDiv.querySelector('.text-content-div');
        const numberingDiv = fieldDiv.querySelector('.numbering-div');
        const isNumberedCheckbox = fieldDiv.querySelector('.is-numbered');
        const numberContainer = fieldDiv.querySelector('.number-container');

        if (fieldData && fieldData.type) {
            fieldTypeSelect.value = fieldData.type;
        }

        fieldTypeSelect.addEventListener('change', function() {
            const selectedType = this.value;

            if (selectedType === 'multiple_choice' || selectedType === 'dropdown') {
                optionsContainer.style.display = 'block';
            } else {
                optionsContainer.style.display = 'none';
            }

            if (selectedType === 'heading' || selectedType === 'paragraph_text') {
                questionTextDiv.style.display = 'none';
                textContentDiv.style.display = 'block';
            } else if (selectedType === 'line_separator') {
                questionTextDiv.style.display = 'none';
                textContentDiv.style.display = 'none';
            } else {
                questionTextDiv.style.display = 'block';
                textContentDiv.style.display = 'none';
            }

            if (selectedType === 'line_separator') {
                numberingDiv.style.display = 'none';
                numberContainer.style.display = 'none';
                isNumberedCheckbox.checked = false;
            } else {
                numberingDiv.style.display = 'block';
            }
        });

        isNumberedCheckbox.addEventListener('change', function() {
            if (this.checked) {
                numberContainer.style.display = 'block';
                autoPopulateNumber(fieldDiv);
            } else {
                numberContainer.style.display = 'none';
                fieldDiv.querySelector('.field-number').value = '';
            }
        });

        fieldDiv.querySelector('.remove-field').addEventListener('click', function() {
            fieldDiv.remove();
        });

        formFields.appendChild(fieldDiv);

        // Trigger change event to set initial visibility
        fieldTypeSelect.dispatchEvent(new Event('change'));
    }

    // Initialize existing fields
    document.querySelectorAll('.field-item').forEach(fieldDiv => {
        const fieldTypeSelect = fieldDiv.querySelector('.field-type');
        const optionsContainer = fieldDiv.querySelector('.options-container');
        const questionTextDiv = fieldDiv.querySelector('.question-text-div');
        const textContentDiv = fieldDiv.querySelector('.text-content-div');
        const numberingDiv = fieldDiv.querySelector('.numbering-div');
        const isNumberedCheckbox = fieldDiv.querySelector('.is-numbered');
        const numberContainer = fieldDiv.querySelector('.number-container');

        fieldTypeSelect.addEventListener('change', function() {
            const selectedType = this.value;

            if (selectedType === 'multiple_choice' || selectedType === 'dropdown') {
                optionsContainer.style.display = 'block';
            } else {
                optionsContainer.style.display = 'none';
            }

            if (selectedType === 'heading' || selectedType === 'paragraph_text') {
                questionTextDiv.style.display = 'none';
                textContentDiv.style.display = 'block';
            } else if (selectedType === 'line_separator') {
                questionTextDiv.style.display = 'none';
                textContentDiv.style.display = 'none';
            } else {
                questionTextDiv.style.display = 'block';
                textContentDiv.style.display = 'none';
            }

            if (selectedType === 'line_separator') {
                numberingDiv.style.display = 'none';
                numberContainer.style.display = 'none';
                isNumberedCheckbox.checked = false;
            } else {
                numberingDiv.style.display = 'block';
            }
        });

        isNumberedCheckbox.addEventListener('change', function() {
            if (this.checked) {
                numberContainer.style.display = 'block';
                autoPopulateNumber(fieldDiv);
            } else {
                numberContainer.style.display = 'none';
                fieldDiv.querySelector('.field-number').value = '';
            }
        });

        fieldDiv.querySelector('.remove-field').addEventListener('click', function() {
            fieldDiv.remove();
        });

        // Trigger change event to set initial visibility
        fieldTypeSelect.dispatchEvent(new Event('change'));
    });

    addFieldBtn.addEventListener('click', function() {
        addFieldToForm();
    });

    function autoPopulateNumber(fieldDiv) {
        const allNumberFields = document.querySelectorAll('.field-number');
        let maxNumber = 0;
        allNumberFields.forEach(function(numberField) {
            const value = parseInt(numberField.value);
            if (value > maxNumber) {
                maxNumber = value;
            }
        });
        fieldDiv.querySelector('.field-number').value = maxNumber + 1;
    }

    document.getElementById('formTemplate').addEventListener('submit', function(e) {
        e.preventDefault();

        const templateStructure = Array.from(formFields.querySelectorAll('.field-item')).map(getFieldData);

        document.getElementById('templateStructureInput').value = JSON.stringify(templateStructure);

        this.submit();
    });

    function getFieldData(fieldDiv) {
        const fieldData = {
            id: fieldDiv.querySelector('.field-id').value,
            type: fieldDiv.querySelector('.field-type').value
        };

        if (fieldData.type === 'heading' || fieldData.type === 'paragraph_text') {
            fieldData.text = fieldDiv.querySelector('.text-content').value;
        } else if (fieldData.type !== 'line_separator') {
            fieldData.question_text = fieldDiv.querySelector('.question-text').value;
        }

        const isNumbered = fieldDiv.querySelector('.is-numbered').checked;
        fieldData.is_numbered = isNumbered;
        if (isNumbered) {
            fieldData.number = parseInt(fieldDiv.querySelector('.field-number').value);
        }

        fieldData.group_with_last = fieldDiv.querySelector('.group-with-last').checked;

        if (fieldData.type === 'multiple_choice' || fieldData.type === 'dropdown') {
            const optionsText = fieldDiv.querySelector('.options-text').value;
            fieldData.options = optionsText.split('\n').filter(option => option.trim() !== '');
        }

        return fieldData;
    }
});
</script>
@endsection
