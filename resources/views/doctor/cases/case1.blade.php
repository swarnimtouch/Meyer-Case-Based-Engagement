@extends('layouts.doctor')
@section('title', 'Case 1: Clinical Case Study')

@push('styles')
<style>
    .register-card.case-card.case-brief-card {
        max-width: 840px;
        height: min(670px, 95dvh);
        padding: clamp(10px, 1.8dvh, 20px) clamp(16px, 3.2vw, 34px);
        overflow: hidden;
    }
    .case-brief-card .form-header {
        gap: clamp(3px, 0.5dvh, 6px);
        padding-bottom: clamp(6px, 1dvh, 10px);
    }
    .case-brief-card .logo-img {
        height: clamp(34px, 4.8dvh, 48px);
    }
    .case-brief-card .header-title-group h1 {
        font-size: clamp(13.5px, 1.95dvh, 17.5px);
        line-height: 1.25;
    }
    .case-brief-shell {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex: 1;
        min-height: 0;
        padding-top: clamp(6px, 1.1dvh, 12px);
        overflow: hidden;
    }
    .case-brief-card .case-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
        overflow: hidden;
        padding-right: 0;
        gap: clamp(6px, 1.1dvh, 10px);
    }
    .case-slides-viewport {
        flex: 1;
        min-height: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .case-slide {
        display: none;
        flex-direction: column;
        gap: clamp(6px, 1.1dvh, 10px);
        flex: 1;
        min-height: 0;
        overflow: hidden;
    }
    .case-slide.is-active {
        display: flex;
    }
    .case-section-heading {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: clamp(13px, 1.75dvh, 15.5px);
        color: var(--brand-black);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .case-section-heading i {
        color: var(--brand-red);
        font-size: clamp(12.5px, 1.65dvh, 14.5px);
    }
    .clinical-focus-box {
        background: #fdf6f6;
        border-left: 3.5px solid var(--brand-red);
        border-top: 1px solid rgba(200, 30, 43, 0.14);
        border-right: 1px solid rgba(200, 30, 43, 0.14);
        border-bottom: 1px solid rgba(200, 30, 43, 0.14);
        border-radius: 9px;
        padding: clamp(7px, 1.1dvh, 11px) clamp(10px, 1.6vw, 14px);
        flex-shrink: 0;
    }
    .clinical-focus-box p {
        font-size: clamp(11.5px, 1.5dvh, 13px);
        line-height: 1.42;
        color: var(--brand-black);
    }
    .narrative-stack {
        display: flex;
        flex-direction: column;
        gap: clamp(6px, 1dvh, 10px);
    }
    .narrative-card {
        background: #fafbfc;
        border: 1px solid var(--border-color);
        border-radius: 9px;
        padding: clamp(8px, 1.2dvh, 12px) clamp(10px, 1.6vw, 14px);
        font-size: clamp(11.5px, 1.52dvh, 13.2px);
        line-height: 1.48;
        color: #242933;
    }
    .clinical-table-wrap {
        border: 1px solid var(--border-color);
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
        flex-shrink: 0;
    }
    .clinical-table {
        width: 100%;
        border-collapse: collapse;
        font-size: clamp(11px, 1.42dvh, 12.8px);
    }
    .clinical-table thead th {
        background: #f8f9fb;
        color: var(--brand-black);
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: clamp(10px, 1.3dvh, 11.5px);
        text-transform: uppercase;
        letter-spacing: 0.4px;
        text-align: left;
        padding: clamp(5px, 0.85dvh, 8px) clamp(10px, 1.5vw, 14px);
        border-bottom: 1.5px solid #e4e8ee;
    }
    .clinical-table thead th:last-child,
    .clinical-table tbody td:last-child {
        text-align: right;
    }
    .clinical-table tbody td {
        padding: clamp(4.5px, 0.72dvh, 7.5px) clamp(10px, 1.5vw, 14px);
        border-bottom: 1px solid #f0f2f5;
        color: #262b35;
        line-height: 1.3;
    }
    .clinical-table tbody tr:last-child td {
        border-bottom: none;
    }
    .clinical-table tbody tr:nth-child(even) {
        background: #fafbfc;
    }
    .clinical-table tbody td.val-cell {
        font-weight: 700;
        color: var(--brand-black);
        white-space: nowrap;
    }
    .clinical-note-pill {
        background: #f6f8fb;
        border: 1px solid #e1e6ee;
        border-left: 3px solid var(--brand-red);
        border-radius: 8px;
        padding: clamp(7px, 1dvh, 10px) clamp(10px, 1.5vw, 13px);
        font-size: clamp(11.5px, 1.48dvh, 12.8px);
        line-height: 1.42;
        color: #2b313d;
        flex-shrink: 0;
    }
    .cycle-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: clamp(6px, 1dvh, 10px);
    }
    .cycle-info-item {
        background: #fafbfc;
        border: 1px solid var(--border-color);
        border-radius: 9px;
        padding: clamp(8px, 1.2dvh, 12px) clamp(10px, 1.4vw, 14px);
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: clamp(11.5px, 1.48dvh, 12.8px);
        line-height: 1.42;
        color: #232832;
    }
    .cycle-info-item i {
        color: var(--brand-red);
        font-size: 11px;
        margin-top: 4px;
        flex-shrink: 0;
    }
    .case-brief-card .form-footer {
        margin-top: clamp(4px, 0.8dvh, 8px);
        padding-top: clamp(6px, 0.9dvh, 8px);
        border-top: 1px solid #f0f2f5;
    }
    .case-brief-card .btn-submit {
        flex: 1;
        text-decoration: none;
    }
    .case-brief-card .btn-prev {
        text-decoration: none;
    }
    .case-brief-card .btn-prev[hidden] {
        display: none !important;
    }

    /* Participant Instructions Modal Popup */
    .instructions-modal {
        background: var(--white);
        max-width: 540px;
        width: 100%;
        border-radius: 16px;
        padding: clamp(18px, 3dvh, 26px) clamp(18px, 3vw, 28px);
        border-top: 5px solid var(--brand-red);
        box-shadow: 0 24px 54px rgba(0, 0, 0, 0.24);
        animation: popIn 0.22s ease-out;
        text-align: left;
    }
    .instructions-modal-head {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 12px;
        margin-bottom: 14px;
        border-bottom: 1.5px solid #f0f2f5;
    }
    .instructions-modal-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--brand-red-light);
        color: var(--brand-red);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }
    .instructions-modal-head h3 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: clamp(16px, 2.2dvh, 18.5px);
        color: var(--brand-black);
        margin: 0;
    }
    .instructions-modal-body {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
    }
    .instructions-modal-body p {
        font-size: clamp(12.5px, 1.6dvh, 13.5px);
        line-height: 1.55;
        color: #262b35;
        margin: 0;
        text-align: left;
    }
    .instructions-modal-disclaimer {
        background: #f8f9fb;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 10px 12px;
        font-size: clamp(11px, 1.4dvh, 12px) !important;
        color: var(--text-muted) !important;
        font-style: italic;
        line-height: 1.45 !important;
    }
    .instructions-modal-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .instructions-modal-actions .btn-submit {
        flex: 1;
        text-decoration: none;
    }

    @media (max-height: 760px) and (min-width: 601px) {
        .register-card.case-card.case-brief-card {
            max-height: 97dvh;
            padding: 10px 24px;
        }
        .case-brief-card .logo-img {
            height: 36px;
        }
        .clinical-table tbody td {
            padding: 4px 12px;
        }
        .narrative-card {
            padding: 7px 12px;
            line-height: 1.4;
        }
    }

    @media (max-width: 600px) {
        .register-card.case-card.case-brief-card {
            height: 97dvh;
            max-height: 97dvh;
            padding: 10px 13px;
        }
        .case-brief-card .logo-img {
            height: 32px;
        }
        .case-brief-card .header-title-group h1 {
            font-size: 13px;
        }
        .cycle-info-grid {
            grid-template-columns: 1fr;
            gap: 6px;
        }
        .cycle-info-item {
            padding: 7px 10px;
            font-size: 11px;
            line-height: 1.32;
        }
        .narrative-card {
            padding: 7px 10px;
            font-size: 11px;
            line-height: 1.36;
        }
        .clinical-table {
            font-size: 11px;
        }
        .clinical-table thead th {
            padding: 5px 9px;
            font-size: 10px;
        }
        .clinical-table tbody td {
            padding: 4px 9px;
            line-height: 1.22;
        }
        .case-brief-card .btn-prev,
        .case-brief-card .btn-submit {
            height: 36px;
            font-size: 12px;
        }
    }
</style>
@endpush

@section('content')
<div class="page-wrapper">
    <main class="register-card case-card case-brief-card">
        <header class="form-header">
            <div class="logo-box"><img src="{{ asset('meyer/logo.png') }}" alt="Meyer Vitabiotics" class="logo-img"></div>
            <div class="header-title-group">
                <h1>CASE 1: Diminished Ovarian Reserve with Documented Poor Ovarian Response</h1>
            </div>
        </header>

        <div class="case-brief-shell">
            <div class="case-body">
                <div class="case-progress-wrap">
                    <div class="case-progress-meta">
                        <span class="question-badge" id="caseStepBadge">Case Review &bull; Part 1 of 5</span>
                        <span class="question-step-hint" id="caseStepLabel">Clinical Case</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" id="caseProgressFill" style="width:20%"></div>
                    </div>
                </div>

                <div class="case-slides-viewport">
                    {{-- Slide 1: Clinical focus & Clinical case --}}
                    <section class="case-slide is-active" data-step="1" data-label="Clinical Case">
                        <div class="clinical-focus-box">
                            <p><strong>Clinical focus:</strong> Assessment of diminished ovarian reserve and previous poor ovarian response, with individualization of subsequent IVF treatment.</p>
                        </div>

                        <h2 class="case-section-heading"><i class="fa-solid fa-user-injured"></i><span>Clinical case</span></h2>

                        <div class="narrative-stack">
                            <div class="narrative-card">
                                A 38-year-old woman presents for further fertility management following an unsuccessful IVF cycle. She has primary infertility of 3.5 years and wishes to pursue pregnancy using her own oocytes, if clinically reasonable.
                            </div>
                            <div class="narrative-card">
                                Her menstrual cycles are regular, occurring every 27&ndash;29 days. She has no previous pregnancy.
                            </div>
                            <div class="narrative-card">
                                There is no known history of endometriosis, ovarian or pelvic surgery, pelvic inflammatory disease, chemotherapy, radiotherapy or premature ovarian insufficiency. Her mother attained natural menopause at approximately 49 years of age. There is no known family history of early menopause or infertility.
                            </div>
                        </div>
                    </section>

                    {{-- Slide 2: Ovarian reserve assessment --}}
                    <section class="case-slide" data-step="2" data-label="Ovarian Reserve Assessment">
                        <h2 class="case-section-heading"><i class="fa-solid fa-flask-vial"></i><span>Ovarian reserve assessment</span></h2>

                        <div class="clinical-table-wrap">
                            <table class="clinical-table">
                                <thead>
                                    <tr>
                                        <th>Investigation</th>
                                        <th>Result</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>AMH (Roche Elecsys AMH Plus)</td><td class="val-cell">0.65 ng/mL</td></tr>
                                    <tr><td>Day-3 FSH</td><td class="val-cell">12.2 IU/L</td></tr>
                                    <tr><td>Day-3 LH</td><td class="val-cell">5.1 IU/L</td></tr>
                                    <tr><td>Day-3 estradiol</td><td class="val-cell">44 pg/mL</td></tr>
                                    <tr><td>TSH</td><td class="val-cell">2.1 mIU/L</td></tr>
                                    <tr><td>Prolactin</td><td class="val-cell">14 ng/mL</td></tr>
                                    <tr><td>Right ovarian AFC</td><td class="val-cell">2</td></tr>
                                    <tr><td>Left ovarian AFC</td><td class="val-cell">2</td></tr>
                                    <tr><td>Total AFC</td><td class="val-cell">4</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="clinical-note-pill">
                            Ultrasonography showed no dominant follicle, ovarian cyst, or endometrioma.
                        </div>
                    </section>

                    {{-- Slide 3: Previous IVF cycle --}}
                    <section class="case-slide" data-step="3" data-label="Previous IVF Cycle">
                        <h2 class="case-section-heading"><i class="fa-solid fa-notes-medical"></i><span>Previous IVF cycle</span></h2>

                        <div class="clinical-note-pill">
                            One IVF cycle was performed approximately six months earlier, when the patient was 37 years old.
                        </div>

                        <div class="cycle-info-grid">
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span><strong>Protocol:</strong> GnRH antagonist.</span>
                            </div>
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span><strong>Gonadotropin:</strong> Recombinant FSH, 300 IU/day for 10 days (total 3,000 IU).</span>
                            </div>
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Cetrorelix 0.25 mg/day was initiated on stimulation day 6.</span>
                            </div>
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>On stimulation day 10, three leading follicles measured 18, 17 and 16 mm; a fourth measured approximately 12 mm.</span>
                            </div>
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Recombinant hCG 250 micrograms was administered, followed by oocyte retrieval approximately 36 hours later.</span>
                            </div>
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>No missed trigger dose, premature ovulation or retrieval difficulty was documented.</span>
                            </div>
                        </div>
                    </section>

                    {{-- Slide 4: Treatment outcomes --}}
                    <section class="case-slide" data-step="4" data-label="Treatment Outcomes">
                        <h2 class="case-section-heading"><i class="fa-solid fa-microscope"></i><span>Treatment outcomes</span></h2>

                        <div class="clinical-table-wrap">
                            <table class="clinical-table">
                                <thead>
                                    <tr>
                                        <th>Parameter</th>
                                        <th>Result</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td>Oocytes retrieved</td><td class="val-cell">3</td></tr>
                                    <tr><td>Mature oocytes (MII)</td><td class="val-cell">2</td></tr>
                                    <tr><td>Immature oocytes (MI)</td><td class="val-cell">1</td></tr>
                                    <tr><td>Normal fertilization after ICSI (2PN)</td><td class="val-cell">1</td></tr>
                                    <tr><td>Day-3 embryos transferred</td><td class="val-cell">1</td></tr>
                                    <tr><td>Frozen embryos</td><td class="val-cell">0</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="clinical-note-pill">
                            The transferred embryo was an 8-cell, Grade 2 embryo with approximately 5&ndash;10% fragmentation and no multinucleation. The pregnancy test was negative.
                        </div>
                    </section>

                    {{-- Slide 5: Other fertility evaluation --}}
                    <section class="case-slide" data-step="5" data-label="Other Fertility Evaluation">
                        <h2 class="case-section-heading"><i class="fa-solid fa-clipboard-check"></i><span>Other fertility evaluation</span></h2>

                        <div class="cycle-info-grid">
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span><strong>Partner:</strong> 40 years old; semen analysis showed no major abnormality in the reported parameters.</span>
                            </div>
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span><strong>HSG:</strong> Bilateral tubal patency, with no hydrosalpinx.</span>
                            </div>
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span><strong>Previous pelvic ultrasonography:</strong> Normal uterine morphology, with no known fibroids or endometrial polyps.</span>
                            </div>
                            <div class="cycle-info-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>No hysteroscopy or saline infusion sonography has been performed.</span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <div class="form-footer">
                <div class="btn-action-row">
                    <button type="button" class="btn-prev" id="casePrevBtn" hidden style="display:none">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Previous</span>
                    </button>
                    <button type="button" class="btn-submit" id="caseNextBtn">
                        <span>Next</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                    <button type="button" class="btn-submit" id="caseOpenInstructionsBtn" style="display:none !important">
                        <span>Proceed to Instructions</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </main>
</div>

<div class="success-banner" id="instructionsPopup" role="dialog" aria-modal="true" aria-labelledby="instructions-title">
    <div class="instructions-modal">
        <div class="instructions-modal-head">
            <span class="instructions-modal-icon"><i class="fa-solid fa-clipboard-list"></i></span>
            <h3 id="instructions-title">Participant instructions</h3>
        </div>
        <div class="instructions-modal-body">
            <p>Review the complete case and answer all five questions. Support your recommendations with relevant clinical evidence and guidelines. Where more than one management approach is reasonable, explain the rationale for your preferred approach. Recommendations should be individualized to the patient's age, clinical profile and reproductive preferences.</p>
            <p class="instructions-modal-disclaimer">This is a synthetic educational case. All patient details, investigations and treatment outcomes are illustrative and do not represent an actual patient or a published clinical trial participant.</p>
        </div>
        <div class="instructions-modal-actions">
            <a href="{{ route('doctor.questions') }}" class="btn-submit" id="startQuestionsBtn">
                <span>Start Question</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const slides = Array.from(document.querySelectorAll('.case-slide'));
    const totalSlides = slides.length;
    const badge = document.getElementById('caseStepBadge');
    const stepLabel = document.getElementById('caseStepLabel');
    const progressFill = document.getElementById('caseProgressFill');
    const prevBtn = document.getElementById('casePrevBtn');
    const nextBtn = document.getElementById('caseNextBtn');
    const openInstructionsBtn = document.getElementById('caseOpenInstructionsBtn');
    const instructionsPopup = document.getElementById('instructionsPopup');
    let currentIndex = 0;

    function renderSlide(index) {
        currentIndex = Math.max(0, Math.min(index, totalSlides - 1));
        const activeSlide = slides[currentIndex];
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === currentIndex));

        const stepNumber = currentIndex + 1;
        badge.innerHTML = `Case Review &bull; Part ${stepNumber} of ${totalSlides}`;
        stepLabel.textContent = activeSlide.dataset.label || '';
        progressFill.style.width = `${(stepNumber / totalSlides) * 100}%`;

        const isFirst = currentIndex === 0;
        const isLast = currentIndex === totalSlides - 1;

        prevBtn.hidden = isFirst;
        prevBtn.style.setProperty('display', isFirst ? 'none' : 'inline-flex', 'important');
        nextBtn.style.setProperty('display', isLast ? 'none' : 'flex', 'important');
        openInstructionsBtn.style.setProperty('display', isLast ? 'flex' : 'none', 'important');
    }

    prevBtn.addEventListener('click', () => renderSlide(currentIndex - 1));
    nextBtn.addEventListener('click', () => renderSlide(currentIndex + 1));
    openInstructionsBtn.addEventListener('click', () => {
        instructionsPopup.classList.add('visible');
    });
    renderSlide(0);
})();
</script>
@endpush
