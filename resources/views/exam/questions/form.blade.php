@extends('layouts.app')

@section('content')
<style>
#tof-fields .custom-control { padding-left: 0; padding-right: 1.5rem; }
#tof-fields .custom-control-label::before,
#tof-fields .custom-control-label::after { left: auto; right: -1.5rem; }
</style>
@php
    $types = ['TOF' => 'صح أو خطأ', 'choose' => 'اختيار من متعدد', 'asay' => 'مقالي'];
    $type = old('question_type', $question->question_type);
    $existingAnswers = $question->answers->values();

    $correctTof = '';
    if ($question->exists && $question->question_type === 'TOF') {
        foreach ($existingAnswers as $answer) {
            if ($answer->is_right) {
                $correctTof = $answer->answer === 'صح' ? 'true' : 'false';
            }
        }
    }
    $correctTof = old('correct_tof', $correctTof);

    $choices = [];
    $correctAnswer = '';
    if ($question->exists && $question->question_type === 'choose') {
        foreach ($existingAnswers as $index => $answer) {
            $choices[$index] = $answer->answer;
            if ($answer->is_right) {
                $correctAnswer = (string) $index;
            }
        }
    }

    if (session()->hasOldInput() && old('answers') !== null && is_array(old('answers'))) {
        $choices = old('answers');
        $correctAnswer = (string) old('correct_answer', '');
    } elseif (session()->hasOldInput() && old('question_type') === 'choose') {
        $choices = [];
        $correctAnswer = '';
    }

    while (count($choices) < 4) {
        $next = count($choices) ? max(array_map('intval', array_keys($choices))) + 1 : 0;
        $choices[$next] = '';
    }
@endphp

<div class="container" dir="rtl" style="text-align: right;">
    <a href="{{ route('exam.questions.index', $exam) }}" class="d-inline-block mb-3">&rarr; العودة إلى الأسئلة</a>
    <h2 class="mb-4">
        {{ $question->exists ? 'تعديل السؤال' : 'إضافة سؤال' }}
        <small class="text-muted">— <span dir="auto">{{ $exam->name }}</span></small>
    </h2>

    @include('exam.questions.partials.messages')

    <form class="card card-body shadow-sm" method="POST"
          action="{{ $question->exists ? route('exam.questions.update', [$exam, $question]) : route('exam.questions.store', $exam) }}">
        @csrf
        @if ($question->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="question_type">نوع السؤال</label>
            <select id="question_type" name="question_type" class="form-control" required>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" {{ $type === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="question">السؤال</label>
            <textarea id="question" name="question" class="form-control" rows="4" maxlength="10000" dir="auto" required>{{ old('question', $question->question) }}</textarea>
        </div>

        <fieldset id="tof-fields" class="form-group">
            <legend class="h6">الإجابة الصحيحة</legend>
            <div class="custom-control custom-radio">
                <input type="radio" id="tof-true" name="correct_tof" value="true" class="custom-control-input" {{ $correctTof === 'true' ? 'checked' : '' }}>
                <label class="custom-control-label" for="tof-true">صح</label>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" id="tof-false" name="correct_tof" value="false" class="custom-control-input" {{ $correctTof === 'false' ? 'checked' : '' }}>
                <label class="custom-control-label" for="tof-false">خطأ</label>
            </div>
        </fieldset>

        <fieldset id="choose-fields" class="form-group">
            <legend class="h6">الإجابات</legend>
            <p class="text-muted">أدخل إجابتين على الأقل واختر الإجابة الصحيحة.</p>
            <div id="choice-list">
                @foreach ($choices as $index => $choice)
                    <div class="form-row align-items-center mb-2 choice-row">
                        <div class="col-9">
                            <input type="text" name="answers[{{ $index }}]" id="answer-{{ $index }}" class="form-control"
                                   maxlength="255" dir="auto" aria-label="الإجابة {{ $loop->iteration }}"
                                   placeholder="الإجابة {{ $loop->iteration }}" value="{{ is_scalar($choice) ? $choice : '' }}">
                        </div>
                        <div class="col-3">
                            <label class="mb-0">
                                <input type="radio" name="correct_answer" value="{{ $index }}"
                                       {{ $correctAnswer === (string) $index ? 'checked' : '' }}>
                                صحيحة
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" id="add-choice" class="btn btn-sm btn-outline-secondary mt-2">إضافة إجابة</button>
        </fieldset>

        <p id="essay-fields" class="text-muted">سيكتب الطلاب إجابتهم الخاصة عن هذا السؤال.</p>

        <div>
            <button type="submit" class="btn btn-primary">{{ $question->exists ? 'حفظ التغييرات' : 'إضافة سؤال' }}</button>
            <a href="{{ route('exam.questions.index', $exam) }}" class="btn btn-link">إلغاء</a>
        </div>
    </form>
</div>

<script>
(function () {
    const type = document.getElementById('question_type');
    const tof = document.getElementById('tof-fields');
    const choose = document.getElementById('choose-fields');
    const essay = document.getElementById('essay-fields');
    const list = document.getElementById('choice-list');
    const add = document.getElementById('add-choice');

    function updateType() {
        tof.hidden = type.value !== 'TOF';
        tof.disabled = tof.hidden;
        choose.hidden = type.value !== 'choose';
        choose.disabled = choose.hidden;
        essay.hidden = type.value !== 'asay';
    }

    function updateAddButton() {
        add.disabled = list.querySelectorAll('.choice-row').length >= 20;
    }

    add.addEventListener('click', function () {
        let next = 0;
        list.querySelectorAll('input[type="radio"]').forEach(function (input) {
            next = Math.max(next, parseInt(input.value, 10) + 1);
        });
        const number = list.querySelectorAll('.choice-row').length + 1;
        const row = document.createElement('div');
        row.className = 'form-row align-items-center mb-2 choice-row';
        row.innerHTML =
            '<div class="col-9"><input type="text" class="form-control" maxlength="255" dir="auto"></div>' +
            '<div class="col-3"><label class="mb-0"><input type="radio" name="correct_answer"> صحيحة</label></div>';
        const text = row.querySelector('input[type="text"]');
        text.name = 'answers[' + next + ']';
        text.placeholder = 'الإجابة ' + number;
        text.setAttribute('aria-label', 'الإجابة ' + number);
        row.querySelector('input[type="radio"]').value = next;
        list.appendChild(row);
        text.focus();
        updateAddButton();
    });

    type.addEventListener('change', updateType);
    updateType();
    updateAddButton();
})();
</script>
@endsection
