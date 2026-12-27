<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExamManagementController extends Controller
{
    public function status(Request $request, Exam $exam)
    {
        $data = $this->validateArabic($request, [
            'active' => ['required', 'boolean'],
        ]);

        $exam->active = (bool) $data['active'];
        $exam->save();

        $redirect = $request->input('return_to') === 'questions'
            ? redirect()->route('exam.questions.index', $exam)
            : redirect()->route('exam.index');

        return $redirect->with(
            'success',
            ($exam->active ? 'تم تفعيل الامتحان: ' : 'تم إلغاء تفعيل الامتحان: ') . $exam->name
        );
    }

    public function index(Request $request, Exam $exam)
    {
        $filters = $this->validateArabic($request, [
            'search' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', Rule::in(['TOF', 'choose', 'asay'])],
        ]);

        $questions = $exam->questions()
            ->with('answers')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('question', 'like', '%' . $search . '%');
            })
            ->when($filters['type'] ?? null, function ($query, $type) {
                $query->where('question_type', $type);
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('exam.questions.index', compact('exam', 'questions'));
    }

    public function create(Request $request, Exam $exam)
    {
        $question = new Question([
            'exam_id' => $exam->id,
            'question_type' => in_array($request->query('type'), ['TOF', 'choose', 'asay'], true)
                ? $request->query('type') : 'TOF',
        ]);
        $question->setRelation('answers', collect());

        return view('exam.questions.form', compact('exam', 'question'));
    }

    public function store(Request $request, Exam $exam)
    {
        [$data, $answers] = $this->validatedQuestion($request);

        DB::transaction(function () use ($exam, $data, $answers) {
            $question = $exam->questions()->create($data);
            $this->saveAnswers($question, $answers);
        });

        return redirect()->route('exam.questions.index', $exam)
            ->with('success', 'تمت إضافة السؤال بنجاح.');
    }

    public function edit(Exam $exam, Question $question)
    {
        $this->ensureBelongsToExam($exam, $question);
        $question->load('answers');

        return view('exam.questions.form', compact('exam', 'question'));
    }

    public function update(Request $request, Exam $exam, Question $question)
    {
        $this->ensureBelongsToExam($exam, $question);
        [$data, $answers] = $this->validatedQuestion($request);

        DB::transaction(function () use ($question, $data, $answers) {
            $keepEssayAnswers = $question->question_type === 'asay'
                && $data['question_type'] === 'asay';
            $question->update($data);

            if (!$keepEssayAnswers) {
                $this->saveAnswers($question, $answers);
            }
        });

        return redirect()->route('exam.questions.index', $exam)
            ->with('success', 'تم تعديل السؤال بنجاح.');
    }

    public function destroy(Exam $exam, Question $question)
    {
        $this->ensureBelongsToExam($exam, $question);

        DB::transaction(function () use ($question) {
            foreach ($question->answers as $answer) {
                $answer->delete();
            }
            $question->delete();
        });

        return redirect()->route('exam.questions.index', $exam)
            ->with('success', 'تم حذف السؤال بنجاح.');
    }

    private function validateArabic(Request $request, array $rules, array $messages = []): array
    {
        $defaults = [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'يجب أن يكون حقل :attribute نصًا.',
            'max.string' => 'يجب ألا يزيد حقل :attribute عن :max حرفًا.',
            'max.array' => 'يجب ألا يزيد عدد عناصر :attribute عن :max.',
            'min' => 'قيمة حقل :attribute غير صالحة.',
            'in' => 'القيمة المختارة لحقل :attribute غير صالحة.',
            'array' => 'حقل :attribute غير صالح.',
            'integer' => 'حقل :attribute غير صالح.',
            'boolean' => 'حقل :attribute غير صالح.',
        ];

        return $request->validate($rules, array_merge($defaults, $messages), [
            'question' => 'السؤال',
            'question_type' => 'نوع السؤال',
            'correct_tof' => 'الإجابة الصحيحة',
            'correct_answer' => 'الإجابة الصحيحة',
            'answers' => 'الإجابات',
            'answers.*' => 'الإجابة',
            'active' => 'حالة الامتحان',
            'search' => 'البحث',
            'type' => 'نوع السؤال',
        ]);
    }

    private function ensureBelongsToExam(Exam $exam, Question $question): void
    {
        abort_unless((int) $question->exam_id === (int) $exam->id, 404);
    }

    private function validatedQuestion(Request $request): array
    {
        $data = $this->validateArabic($request, [
            'question' => ['required', 'string', 'max:10000'],
            'question_type' => ['required', Rule::in(['TOF', 'choose', 'asay'])],
        ]);

        if (strlen($data['question']) > 65535) {
            throw ValidationException::withMessages([
                'question' => 'نص السؤال طويل جدًا.',
            ]);
        }

        $answers = [];

        if ($data['question_type'] === 'TOF') {
            $validated = $this->validateArabic($request, [
                'correct_tof' => ['required', Rule::in(['true', 'false'])],
            ]);
            $isTrue = $validated['correct_tof'] === 'true';
            $answers = [
                ['answer' => 'صح', 'is_right' => $isTrue],
                ['answer' => 'خطأ', 'is_right' => !$isTrue],
            ];
        } elseif ($data['question_type'] === 'choose') {
            $validated = $this->validateArabic($request, [
                'answers' => ['required', 'array', 'max:20'],
                'answers.*' => ['nullable', 'string', 'max:255'],
                'correct_answer' => ['required', 'integer', 'min:0'],
            ], [
                'correct_answer.required' => 'يرجى اختيار الإجابة الصحيحة.',
            ]);

            $correct = (int) $validated['correct_answer'];
            foreach ($validated['answers'] as $index => $answer) {
                if ($answer !== null && trim((string) $answer) !== '') {
                    $answers[] = [
                        'answer' => (string) $answer,
                        'is_right' => (string) $index === (string) $correct,
                    ];
                }
            }

            if (count($answers) < 2) {
                throw ValidationException::withMessages([
                    'answers' => 'يرجى إدخال إجابتين على الأقل.',
                ]);
            }
            if (!collect($answers)->contains('is_right', true)) {
                throw ValidationException::withMessages([
                    'correct_answer' => 'يرجى كتابة نص الإجابة الصحيحة.',
                ]);
            }
        }

        return [$data, $answers];
    }

    private function saveAnswers(Question $question, array $answers): void
    {
        $existing = $question->answers()->orderBy('id')->get()->values();

        foreach ($answers as $index => $data) {
            if (isset($existing[$index])) {
                $existing[$index]->update($data);
            } else {
                $question->answers()->create($data);
            }
        }

        foreach ($existing->slice(count($answers)) as $answer) {
            $answer->delete();
        }
    }
}
