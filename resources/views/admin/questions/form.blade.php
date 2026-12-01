@extends('layouts.admin')
@php($editing = $question->exists)
@section('title', $editing ? 'Edit Question' : 'Add Question')
@section('page-title', $editing ? 'Edit Question' : 'Add Question')

@section('content')
    <form class="panel" method="POST" action="{{ $editing ? route('admin.questions.update', $question) : route('admin.questions.store') }}">
        @csrf @if($editing) @method('PUT') @endif
        <div class="panel-head"><h2>Question configuration</h2><a class="button secondary" href="{{ route('admin.questions.index') }}">Back</a></div>
        <div class="form-grid">
            <div class="field full"><label for="question_title">Question title</label><input class="control" id="question_title" name="question_title" type="text" maxlength="255" value="{{ old('question_title', $question->question_title) }}" placeholder="e.g. Clinical assessment and diagnosis">@error('question_title')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field full"><label for="question_text">Question <span style="color:#c23d3d">*</span></label><textarea id="question_text" name="question_text" required>{{ old('question_text', $question->question_text) }}</textarea>@error('question_text')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field"><label for="answer_type">Answer type</label><select id="answer_type" name="answer_type" required><option value="text" @selected(old('answer_type', $question->answer_type) === 'text')>Text box</option><option value="textarea" @selected(old('answer_type', $question->answer_type) === 'textarea')>Long text</option><option value="radio" @selected(old('answer_type', $question->answer_type) === 'radio')>Radio buttons</option><option value="checkbox" @selected(old('answer_type', $question->answer_type) === 'checkbox')>Checkboxes</option></select></div>
            <div class="field"><label for="status">Status</label><select id="status" name="status"><option value="active" @selected(old('status', $question->status ?: 'active') === 'active')>Active</option><option value="inactive" @selected(old('status', $question->status) === 'inactive')>Inactive</option></select></div>
            <div class="field full" id="options-field"><label for="options_text">Answer options</label><textarea id="options_text" name="options_text" placeholder="Option A&#10;Option B&#10;Option C">{{ old('options_text', implode("\n", $question->options ?? [])) }}</textarea><div class="hint">For radio/checkbox types, enter one option per line. Minimum two.</div>@error('options_text')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field full"><label for="correct_answer_text">Correct answer</label><textarea id="correct_answer_text" name="correct_answer_text" placeholder="Enter the correct answer exactly as it appears">{{ old('correct_answer_text', implode("\n", $question->correct_answer ?? [])) }}</textarea><div class="hint">Use one line for text/radio answers. For checkboxes, put every correct selection on a separate line. Leave blank for subjective questions.</div>@error('correct_answer_text')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field full"><label for="correct_answer_description">Right-answer description / explanation</label><textarea id="correct_answer_description" name="correct_answer_description" placeholder="Explain why this is the correct answer">{{ old('correct_answer_description', $question->correct_answer_description) }}</textarea></div>
            <div class="field">
                <label for="case_number">Case</label>
                <select id="case_number" name="case_number" required>
                    @forelse($cases as $case)
                        <option value="{{ $case->case_number }}" @selected((int) old('case_number', $question->case_number ?: ($cases->first()->case_number ?? 1)) === $case->case_number)>
                            Case {{ $case->case_number }} &mdash; {{ \Illuminate\Support\Str::limit($case->title, 45) }}
                        </option>
                    @empty
                        <option value="1">Case 1</option>
                    @endforelse
                </select>
                @error('case_number')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field"><label for="sort_order">Display order</label><input class="control" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $question->sort_order ?? 0) }}" required></div>
        </div>
        <div style="text-align:right;margin-top:25px"><button class="button" type="submit">{{ $editing ? 'Update Question' : 'Create Question' }}</button></div>
    </form>
@endsection

@push('scripts')
<script>
    const type = document.getElementById('answer_type');
    const optionsField = document.getElementById('options-field');
    function toggleOptions() { optionsField.style.display = ['radio', 'checkbox'].includes(type.value) ? 'block' : 'none'; }
    type.addEventListener('change', toggleOptions); toggleOptions();
</script>
@endpush
