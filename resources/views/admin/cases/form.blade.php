@extends('layouts.admin')
@php($editing = $caseStudy->exists)
@section('title', $editing ? 'Edit Case Study' : 'Add Case Study')
@section('page-title', $editing ? 'Edit Case Study' : 'Add Case Study')

@section('content')
@php($initialSlides = old('slides') ?? collect($caseStudy->slides ?? [])->map(function ($slide) {
    $headers = $slide['table_headers'] ?? [];
    $rows = collect($slide['table_rows'] ?? [])->map(fn ($r) => ($r[0] ?? '') . ' | ' . ($r[1] ?? ''))->implode("\n");
    return [
        'label' => $slide['label'] ?? '',
        'icon' => $slide['icon'] ?? 'fa-solid fa-notes-medical',
        'heading' => $slide['heading'] ?? '',
        'focus_text' => $slide['focus_text'] ?? '',
        'intro_text' => $slide['intro_text'] ?? '',
        'paragraphs_text' => implode("\n", $slide['paragraphs'] ?? []),
        'points_text' => implode("\n", $slide['points'] ?? []),
        'table_col_1' => $headers[0] ?? '',
        'table_col_2' => $headers[1] ?? '',
        'table_rows_text' => $rows,
        'note_text' => $slide['note_text'] ?? '',
    ];
})->all())
    <form class="panel" id="caseForm" method="POST" action="{{ $editing ? route('admin.cases.update', $caseStudy) : route('admin.cases.store') }}">
        @csrf @if($editing) @method('PUT') @endif
        <div class="panel-head">
            <div>
                <h2>{{ $editing ? 'Case '.$caseStudy->case_number.' configuration' : 'New case configuration' }}</h2>
                <div class="hint">Build slides in structured parts so doctors view everything without scrolling.</div>
            </div>
            <a class="button secondary" href="{{ route('admin.cases.index') }}">Back</a>
        </div>

        <div class="form-grid">
            <div class="field">
                <label for="case_number">Case number <span style="color:#c23d3d">*</span></label>
                <input class="control" id="case_number" name="case_number" type="number" min="1" max="999" value="{{ old('case_number', $caseStudy->case_number) }}" required>
                @error('case_number')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="status">Status <span style="color:#c23d3d">*</span></label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', $caseStudy->status ?: 'active') === 'active')>Active (Open for Doctors)</option>
                    <option value="coming_soon" @selected(old('status', $caseStudy->status) === 'coming_soon')>Coming Soon (Card Visible, Locked)</option>
                    <option value="inactive" @selected(old('status', $caseStudy->status) === 'inactive')>Inactive (Hidden)</option>
                </select>
                @error('status')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field full">
                <label for="title">Case title <span style="color:#c23d3d">*</span></label>
                <input class="control" id="title" name="title" type="text" maxlength="255" value="{{ old('title', $caseStudy->title) }}" placeholder="e.g. Diminished Ovarian Reserve with Documented Poor Ovarian Response" required>
                @error('title')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field full">
                <label for="clinical_focus">Clinical focus / Card summary</label>
                <textarea id="clinical_focus" name="clinical_focus" style="min-height:70px" placeholder="Brief summary shown on the Case Selection card">{{ old('clinical_focus', $caseStudy->clinical_focus) }}</textarea>
                @error('clinical_focus')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div style="margin-top:22px;padding-top:16px;border-top:1.5px solid #f0f2f5">
            <div class="panel-head" style="border-bottom:0;margin-bottom:8px;padding-bottom:4px">
                <div>
                    <h2>Case content slides</h2>
                    <div class="hint">Each slide appears as one clean screen with Next / Previous buttons.</div>
                </div>
                <button type="button" class="button small" id="addSlideBtn">+ Add Slide</button>
            </div>
            @error('slides')<div class="error" style="margin-bottom:10px">{{ $message }}</div>@enderror
            <div id="slidesContainer" style="display:flex;flex-direction:column;gap:14px"></div>
        </div>

        <div class="form-grid" style="margin-top:22px;padding-top:16px;border-top:1.5px solid #f0f2f5">
            <div class="field full">
                <label for="participant_instructions">Participant instructions (shown in popup before questions)</label>
                <textarea id="participant_instructions" name="participant_instructions" style="min-height:90px" placeholder="Instructions shown in popup before Start Question">{{ old('participant_instructions', $caseStudy->participant_instructions) }}</textarea>
            </div>
            <div class="field full">
                <label for="participant_disclaimer">Participant disclaimer (optional italic note in popup)</label>
                <textarea id="participant_disclaimer" name="participant_disclaimer" style="min-height:65px" placeholder="e.g. This is a synthetic educational case...">{{ old('participant_disclaimer', $caseStudy->participant_disclaimer) }}</textarea>
            </div>
            <div class="field full">
                <label for="moderator_brief">Moderator brief (shown after all questions, before Thank You popup)</label>
                <textarea id="moderator_brief" name="moderator_brief" style="min-height:130px" placeholder="Use blank lines to separate paragraphs">{{ old('moderator_brief', $caseStudy->moderator_brief) }}</textarea>
            </div>
        </div>

        <div style="text-align:right;margin-top:24px">
            <button class="button" type="submit">{{ $editing ? 'Update Case Study' : 'Create Case Study' }}</button>
        </div>
    </form>
@endsection

@push('scripts')
<style>
    .slide-builder-card{border:1.5px solid var(--border-color);border-left:4px solid var(--brand-red);border-radius:11px;padding:14px 16px;background:#fafbfc}
    .slide-builder-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px;padding-bottom:8px;border-bottom:1px solid #e6e9ef}
    .slide-builder-title{font-family:'Montserrat',sans-serif;font-weight:800;font-size:13px;color:var(--brand-black)}
    .slide-builder-actions{display:flex;gap:6px}
</style>
<script>
(() => {
    const container = document.getElementById('slidesContainer');
    const addBtn = document.getElementById('addSlideBtn');
    const initialSlides = @json($initialSlides);

    function esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function createSlideCard(slide = {}) {
        const card = document.createElement('div');
        card.className = 'slide-builder-card';
        card.innerHTML = `
            <div class="slide-builder-head">
                <span class="slide-builder-title">Slide</span>
                <div class="slide-builder-actions">
                    <button type="button" class="button small secondary move-up-btn" title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                    <button type="button" class="button small secondary move-down-btn" title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                    <button type="button" class="button small danger remove-slide-btn"><i class="fa-solid fa-trash" style="margin-right:4px"></i>Remove</button>
                </div>
            </div>
            <div class="form-grid">
                <div class="field">
                    <label>Section Heading</label>
                    <input class="control" data-field="heading" type="text" value="${esc(slide.heading)}" placeholder="e.g. Ovarian reserve assessment">
                </div>
                <div class="field">
                    <label>Part Label (top right hint)</label>
                    <input class="control" data-field="label" type="text" value="${esc(slide.label)}" placeholder="e.g. Ovarian Reserve Assessment">
                </div>
                <div class="field">
                    <label>Icon Class (FontAwesome)</label>
                    <input class="control" data-field="icon" type="text" value="${esc(slide.icon || 'fa-solid fa-notes-medical')}" placeholder="fa-solid fa-notes-medical">
                </div>
                <div class="field">
                    <label>Clinical Focus Callout (optional)</label>
                    <input class="control" data-field="focus_text" type="text" value="${esc(slide.focus_text)}" placeholder="Optional focus highlight box">
                </div>
                <div class="field full">
                    <label>Intro Note (optional)</label>
                    <input class="control" data-field="intro_text" type="text" value="${esc(slide.intro_text)}" placeholder="Optional note above points or table">
                </div>
                <div class="field full">
                    <label>Narrative Paragraphs (one paragraph per line)</label>
                    <textarea data-field="paragraphs_text" style="min-height:85px" placeholder="Paragraph 1&#10;Paragraph 2">${esc(slide.paragraphs_text)}</textarea>
                </div>
                <div class="field full">
                    <label>Bullet / Key Points (one per line, use &quot;Label: text&quot; to bold prefix)</label>
                    <textarea data-field="points_text" style="min-height:85px" placeholder="Protocol: GnRH antagonist.&#10;Gonadotropin: Recombinant FSH...">${esc(slide.points_text)}</textarea>
                </div>
                <div class="field">
                    <label>Table Column 1 Header (optional)</label>
                    <input class="control" data-field="table_col_1" type="text" value="${esc(slide.table_col_1)}" placeholder="e.g. Investigation">
                </div>
                <div class="field">
                    <label>Table Column 2 Header (optional)</label>
                    <input class="control" data-field="table_col_2" type="text" value="${esc(slide.table_col_2)}" placeholder="e.g. Result">
                </div>
                <div class="field full">
                    <label>Table Rows (one per line: Column 1 | Column 2)</label>
                    <textarea data-field="table_rows_text" style="min-height:95px" placeholder="AMH (Roche Elecsys AMH Plus) | 0.65 ng/mL&#10;Day-3 FSH | 12.2 IU/L">${esc(slide.table_rows_text)}</textarea>
                </div>
                <div class="field full">
                    <label>Bottom Note (optional)</label>
                    <input class="control" data-field="note_text" type="text" value="${esc(slide.note_text)}" placeholder="Optional clinical note below table/points">
                </div>
            </div>
        `;
        return card;
    }

    function reindexSlides() {
        const cards = Array.from(container.querySelectorAll('.slide-builder-card'));
        cards.forEach((card, index) => {
            card.querySelector('.slide-builder-title').textContent = `Slide ${index + 1}`;
            card.querySelectorAll('[data-field]').forEach(input => {
                input.name = `slides[${index}][${input.dataset.field}]`;
            });
        });
    }

    (initialSlides.length ? initialSlides : [{}]).forEach(slide => {
        container.appendChild(createSlideCard(slide));
    });
    reindexSlides();

    addBtn.addEventListener('click', () => {
        container.appendChild(createSlideCard({}));
        reindexSlides();
    });

    container.addEventListener('click', event => {
        const card = event.target.closest('.slide-builder-card');
        if (!card) return;
        if (event.target.closest('.remove-slide-btn')) {
            card.remove();
            reindexSlides();
        } else if (event.target.closest('.move-up-btn') && card.previousElementSibling) {
            container.insertBefore(card, card.previousElementSibling);
            reindexSlides();
        } else if (event.target.closest('.move-down-btn') && card.nextElementSibling) {
            container.insertBefore(card.nextElementSibling, card);
            reindexSlides();
        }
    });
})();
</script>
@endpush
