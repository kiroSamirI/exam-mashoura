<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;
use App\Models\ExamUser;
use App\Models\QuestionAnswers;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $exams = Exam::withCount("questions")->orderBy("id")->get();
        return view("exam.index" , [ "exams" => $exams]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $exam = Exam::with([
            "questions",
            "questions.answers",
        ])->findOrFail($id);

        if(ExamUser::where(['user_id' => auth()->id() , "exam_id" => $id ])->first() ){
            return redirect()->back()->with("error" , "لقد قمت باداء الامتحان من قبل");
}
        //if((!$exam || !$exam->active) && !auth()->user()->is_admin ){
         //   return redirect()->back()->with("error" , "الامتحان غير متاح الان");
            
        //}
    //   if(ExamUser::where(['user_id' => auth()->id() , "exam_id" => $exam->id ])->first() && !auth()->user()->is_admin ){
    //         return redirect()->back()->with("error" , "لقد قمت باداء الامتحان");
    //     }
        return view('exam.see_exam', ["exam" => $exam] );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Exam $exam)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Exam $exam)
    {
        //if(ExamUser::where(['user_id' => auth()->id() , "exam_id" => $exam->id ])->first() ){
        //            return view("exam.show_gradeC")->with("error" , "لقد قمت باداء الامتحان من قبل");
        //}
        $grade = 0;
        foreach ($request->answers as $questionId => $answer){
$output = explode("concat-str",$answer);
$isRight = count($output) > 1?  $output[1] : $answer;
            QuestionAnswers::create([
                "user_id" => auth()->id(),
                "question_id" => $questionId,
                'answer' =>(isset($output[1]) ? $output[0] . "  -> and explanation is " : "") . 
(isset($request->explanation[$questionId]) ? $request->explanation[$questionId] : null)

            ]);
            if($isRight) {
                $grade++;
            }
        }
        $exam->userExam()->attach([
            auth()->id() => ['grade' => $grade],
        ] );

        return view("exam.show_gradeC");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exam $exam)
    {
        //
    }
}

