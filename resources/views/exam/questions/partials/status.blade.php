<form method="POST" action="{{ route('exam.status', $exam) }}" class="d-inline-block m-0">
    @csrf
    @method('PATCH')
    @if (request()->routeIs('exam.questions.index'))
        <input type="hidden" name="return_to" value="questions">
    @endif
    <input type="hidden" name="active" value="{{ $exam->active ? 0 : 1 }}">
    <button type="submit" class="btn btn-sm {{ $exam->active ? 'btn-outline-danger' : 'btn-success' }}">
        {{ $exam->active ? 'إلغاء التفعيل' : 'تفعيل' }}
    </button>
</form>
