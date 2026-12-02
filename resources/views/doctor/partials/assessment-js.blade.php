<script>
(() => {
    const form = document.getElementById('caseStudyForm');
    const qaStageWrap = document.getElementById('qaStageWrap');
    const moderatorStage = document.getElementById('moderatorBriefStage');
    const thankYouBanner = document.getElementById('thankYouBanner');
    const openThankYouBtn = document.getElementById('openThankYouBtn');
    const previousBtn = document.getElementById('qaPreviousBtn');
    const hasModeratorBrief = Boolean(moderatorStage);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const questionHistory = @json(array_values($questionHistory ?? []));
    const totalQuestions = Number(@json($total ?? 0));
    let historyIndex = Math.max(0, questionHistory.length - 1);

    function configureCompletion(nextCase) {
        const message = document.getElementById('complete-message');
        const button = document.getElementById('thankYouOkBtn');
        if (!message || !button) return;

        if (nextCase) {
            message.innerHTML = '<p>Thank you for submitting your response. Please proceed to the next case study.</p>';
            button.textContent = 'Next Case';
            button.href = nextCase.url;
        } else {
            message.innerHTML = '<p style="margin-bottom:10px">Thank you for completing the case-based questions and submitting your responses.</p><p style="margin-bottom:10px">Your participation and valuable insights contribute to meaningful clinical learning and knowledge sharing.</p><p>We appreciate your time and commitment.</p>';
            button.textContent = 'OK';
            button.href = @json(route('doctors.create'));
        }
    }

    function esc(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function readCurrentAnswer() {
        if (!form) return [];

        const data = new FormData(form);
        const checkboxValues = data.getAll('answer[]').map(value => String(value));
        if (checkboxValues.length) return checkboxValues;

        const value = data.get('answer');
        return value === null ? [] : [String(value)];
    }

    function renderQuestion(q, index, total) {
        const number = index + 1;
        const badge = document.getElementById('qaQuestionBadge');
        const stepHint = document.getElementById('qaStepHint');
        const fill = document.getElementById('qaProgressFill');
        const titleEl = document.getElementById('qaQuestionTitle');
        const textEl = document.getElementById('qaQuestionText');
        const container = document.getElementById('qaAnswerContainer');
        const errorSlot = document.getElementById('qaErrorSlot');
        const savedAnswer = Array.isArray(q.answer) ? q.answer.map(value => String(value)) : [];

        if (badge) badge.textContent = `Question ${number} of ${total}`;
        if (stepHint) stepHint.textContent = `Step ${number}/${total}`;
        if (fill) fill.style.width = `${total ? (number / total) * 100 : 100}%`;

        if (titleEl) {
            if (q.question_title) {
                titleEl.textContent = q.question_title;
                titleEl.hidden = false;
            } else {
                titleEl.textContent = '';
                titleEl.hidden = true;
            }
        }

        if (textEl) textEl.textContent = q.question_text || '';
        if (errorSlot) errorSlot.textContent = '';

        const submitLabel = document.getElementById('qaSubmitLabel') || document.querySelector('#qaSubmitBtn span');
        if (submitLabel) submitLabel.textContent = number < total ? 'Next' : 'Submit Answer';
        if (previousBtn) {
            const showPrevious = index > 0;
            previousBtn.hidden = !showPrevious;
            previousBtn.style.display = showPrevious ? 'inline-flex' : 'none';
        }

        form.action = q.submit_url;

        if (container) {
            if (q.answer_type === 'text') {
                container.innerHTML = `<input class="form-control case-answer-control" name="answer" value="${esc(savedAnswer[0] || '')}" placeholder="Type your response here..." autofocus>`;
            } else if (q.answer_type === 'textarea') {
                container.innerHTML = `<textarea class="form-control case-textarea" name="answer" placeholder="Write your clinical observation, diagnosis, or management plan here..." autofocus>${esc(savedAnswer[0] || '')}</textarea>`;
            } else if (q.answer_type === 'radio') {
                const items = (q.options || []).map(opt =>
                    `<label class="answer-option"><input type="radio" name="answer" value="${esc(opt)}" ${savedAnswer.includes(String(opt)) ? 'checked' : ''}><span>${esc(opt)}</span></label>`
                ).join('');
                container.innerHTML = `<div class="answer-options">${items}</div>`;
            } else {
                const items = (q.options || []).map(opt =>
                    `<label class="answer-option"><input type="checkbox" name="answer[]" value="${esc(opt)}" ${savedAnswer.includes(String(opt)) ? 'checked' : ''}><span>${esc(opt)}</span></label>`
                ).join('');
                container.innerHTML = `<div class="answer-options">${items}</div>`;
            }

            window.scrollTo(0, 0);
            const firstInput = container.querySelector('input, textarea');
            if (firstInput) firstInput.focus({ preventScroll: true });
        }
    }

    if (previousBtn) {
        previousBtn.addEventListener('click', () => {
            if (historyIndex <= 0) return;

            questionHistory[historyIndex].answer = readCurrentAnswer();
            historyIndex -= 1;
            renderQuestion(questionHistory[historyIndex], historyIndex, totalQuestions);
        });
    }

    if (form) {
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const submitBtn = document.getElementById('qaSubmitBtn');
            const errorSlot = document.getElementById('qaErrorSlot');
            if (errorSlot) errorSlot.textContent = '';
            if (submitBtn) submitBtn.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(form),
                });

                if (response.status === 422) {
                    const payload = await response.json();
                    const firstErr = payload?.errors?.answer?.[0] || payload?.errors?.['answer.0']?.[0] || 'Please provide a response.';
                    if (errorSlot) errorSlot.textContent = firstErr;
                    return;
                }

                if (!response.ok) {
                    window.location.replace(window.location.href);
                    return;
                }

                const data = await response.json();
                if (data.redirect) {
                    window.location.replace(data.redirect);
                    return;
                }

                questionHistory[historyIndex].answer = readCurrentAnswer();

                if (historyIndex < questionHistory.length - 1) {
                    historyIndex += 1;
                    renderQuestion(questionHistory[historyIndex], historyIndex, data.total || totalQuestions);
                    return;
                }

                if (data.is_complete) {
                    configureCompletion(data.next_case || null);
                    if (qaStageWrap) {
                        qaStageWrap.hidden = true;
                        qaStageWrap.style.display = 'none';
                    }
                    if (hasModeratorBrief && moderatorStage) {
                        moderatorStage.hidden = false;
                        moderatorStage.style.display = 'flex';
                        window.scrollTo(0, 0);
                    } else if (thankYouBanner) {
                        document.body.classList.add('has-thankyou-modal');
                        thankYouBanner.classList.add('visible');
                    }
                    return;
                }

                if (data.next_question) {
                    data.next_question.answer = data.next_question.answer || [];
                    questionHistory.push(data.next_question);
                    historyIndex = questionHistory.length - 1;
                    renderQuestion(data.next_question, historyIndex, data.total || totalQuestions);
                }
            } catch (err) {
                form.submit();
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    if (openThankYouBtn && thankYouBanner) {
        openThankYouBtn.addEventListener('click', () => {
            document.body.classList.add('has-thankyou-modal');
            thankYouBanner.classList.add('visible');
        });
    }
})();
</script>
