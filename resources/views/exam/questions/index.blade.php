@extends('layouts.app')

@section('content')
@php
    $types = ['TOF' => 'صح أو خطأ', 'choose' => 'اختيار من متعدد', 'asay' => 'مقالي'];
@endphp
<div class="container" dir="rtl" style="text-align: right;">
    <a href="{{ route('exam.index') }}" class="d-inline-block mb-3">&rarr; العودة إلى الامتحانات</a>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 1rem;">
        <div>
            <h2 class="mb-1">أسئلة الامتحان: <span dir="auto">{{ $exam->name }}</span></h2>
            <span class="badge {{ $exam->active ? 'badge-success' : 'badge-secondary' }}">
                {{ $exam->active ? 'مفعّل' : 'غير مفعّل' }}
            </span>
            @include('exam.questions.partials.status')
        </div>
        <a href="{{ route('exam.questions.create', $exam) }}" class="btn btn-primary">إضافة سؤال</a>
    </div>

    @include('exam.questions.partials.messages')

    <form method="GET" action="{{ route('exam.questions.index', $exam) }}" class="form-row mb-4">
        <div class="col-md-6 mb-2">
            <input type="search" name="search" class="form-control" placeholder="البحث في الأسئلة" aria-label="البحث في الأسئلة" value="{{ request('search') }}">
        </div>
        <div class="col-md-3 mb-2">
            <select name="type" class="form-control" aria-label="نوع السؤال">
                <option value="">جميع الأنواع</option>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" {{ request('type') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 mb-2">
            <button type="submit" class="btn btn-primary">تصفية</button>
            <a href="{{ route('exam.questions.index', $exam) }}" class="btn btn-link">إعادة تعيين</a>
        </div>
    </form>

    <p class="text-muted">عدد الأسئلة: {{ $questions->total() }}</p>

    @forelse ($questions as $question)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start mb-2" style="gap: .75rem;">
                    <span class="badge badge-light border">
                        #{{ $question->id }} · {{ $types[$question->question_type] ?? $question->question_type }}
                    </span>
                    <div class="d-flex" style="gap: .5rem;">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('exam.questions.edit', [$exam, $question]) }}">تعديل</a>
                        <form method="POST" action="{{ route('exam.questions.destroy', [$exam, $question]) }}" class="m-0"
                              onsubmit="return confirm('هل تريد حذف هذا السؤال؟ سيتم الاحتفاظ بإجابات الطلاب السابقة ودرجاتهم.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">حذف</button>
                        </form>
                    </div>
                </div>
                <h5 class="card-title" dir="auto" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $question->question }}</h5>
                @if ($question->question_type !== 'asay')
                    <ul class="list-unstyled mb-0 mt-3">
                        @foreach ($question->answers as $answer)
                            <li dir="auto" class="mb-1" style="overflow-wrap: anywhere;">
                                {{ $answer->answer }}
                                @if ($answer->is_right)
                                    <span class="badge badge-success mr-1">الإجابة الصحيحة</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-light border text-center">لا توجد أسئلة.</div>
    @endforelse

    @if ($questions->hasPages())
        <nav class="d-flex justify-content-between align-items-center my-4" aria-label="صفحات الأسئلة">
            @if ($questions->onFirstPage())
                <span class="btn btn-outline-secondary disabled">السابق</span>
            @else
                <a class="btn btn-outline-secondary" href="{{ $questions->previousPageUrl() }}">السابق</a>
            @endif
            <span>الصفحة {{ $questions->currentPage() }} من {{ $questions->lastPage() }}</span>
            @if ($questions->hasMorePages())
                <a class="btn btn-outline-secondary" href="{{ $questions->nextPageUrl() }}">التالي</a>
            @else
                <span class="btn btn-outline-secondary disabled">التالي</span>
            @endif
        </nav>
    @endif
</div>
@endsection
