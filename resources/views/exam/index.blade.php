@extends('layouts.app')

@section('content')
<style>
.exam-management-table th, .exam-management-table td { text-align: right; }
@media (max-width: 767.98px) {
    .exam-management-table thead { display: none; }
    .exam-management-table,
    .exam-management-table tbody,
    .exam-management-table tr,
    .exam-management-table td { display: block; width: 100%; }
    .exam-management-table tr { padding: .75rem; border-bottom: 1px solid #dee2e6; }
    .exam-management-table td { border: 0; padding: .25rem 0; }
    .exam-management-table td[data-label]::before {
        content: attr(data-label);
        display: inline-block;
        min-width: 85px;
        color: #6c757d;
        font-weight: 600;
    }
    .exam-management-table td:last-child { padding-top: .75rem; }
}
</style>
<div class="container" dir="rtl" style="text-align: right;">
    <h2 class="mb-4">إدارة الامتحانات</h2>

    @include('exam.questions.partials.messages')

    <div class="table-responsive bg-white shadow-sm">
        <table class="table mb-0 exam-management-table">
            <thead class="thead-light">
                <tr>
                    <th>الرقم</th>
                    <th>الاسم</th>
                    <th>الأسئلة</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($exams as $exam)
                    <tr>
                        <td class="align-middle" data-label="الرقم">{{ $exam->id }}</td>
                        <td class="align-middle" data-label="الاسم"><span dir="auto">{{ $exam->name }}</span></td>
                        <td class="align-middle" data-label="الأسئلة">{{ $exam->questions_count }}</td>
                        <td class="align-middle" data-label="الحالة">
                            @if ($exam->active)
                                <span class="badge badge-success">مفعّل</span>
                            @else
                                <span class="badge badge-secondary">غير مفعّل</span>
                            @endif
                        </td>
                        <td class="align-middle">
                            <div class="d-flex flex-wrap align-items-center" style="gap: .5rem;">
                                <a class="btn btn-sm btn-primary" href="{{ route('exam.questions.index', $exam) }}">إدارة الأسئلة</a>
                                @include('exam.questions.partials.status')
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">لا توجد امتحانات.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
