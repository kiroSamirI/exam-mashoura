<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Mockery\Exception;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $view = "";
        switch($request->type){
            case 'TOF':
                $view = "exam.add_questionTOR";
                break;
            case 'choose':
                $view = "exam.add_question";
                break;
            case 'asay':
                $view = 'exam.add_question_asay';
                break;
        }
        return view($view , ['exam_id' => $request->exam_id ] );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $q = Question::create($request->only(  "question",
            "question_type",
            "exam_id"));
        if($q->question_type == "choose"){
            $q->answers()->insert($this->validateChooseAnswer($request->answer , $q->id));
        }elseif($q->question_type = "TOF"){
            $q->answers()->insert($this->validateTofAnswer($request->answer , $q->id));
        }
        return redirect()->back()->with("success" , "added successfully");
//        dd($this->validateAnswer($request->answer));
//        foreach ($request->question as $q )
    }

    private function validateTofAnswer($answer , $question_id){
        $formatAnswers = [];
        if($answer == "true"){
            $formatAnswers[] = ["answer" => "صح" , "is_right" => true , "question_id" =>$question_id  ];
            $formatAnswers[] = ["answer" => "خطأ" , "is_right" => false , "question_id" =>$question_id  ];
        }else{
            $formatAnswers[] = ["answer" => "صح" , "is_right" => false , "question_id" =>$question_id  ];
            $formatAnswers[] = ["answer" => "خطأ" , "is_right" => true , "question_id" =>$question_id  ];
        }
        return $formatAnswers;
    }

    private function validateChooseAnswer($answers , $question_id){
        
        $canAddRight = true;
        $formatAnswers = [];
        foreach ($answers as $answer){
            if(!$answer["answer"]){
                continue;
            }
            if(isset($answer["is_right"]) &&$answer["is_right"] && $canAddRight){
                $formatAnswers[] = ["answer" => $answer["answer"] , "is_right" => true , "question_id" =>$question_id  ];
                $canAddRight = false;
            }elseif (isset($answer["is_right"]) && $answer["is_right"] && !$canAddRight){
                throw new Exception("More than one right answer");
            }else{
                $formatAnswers[] = ["answer" => $answer["answer"] , "is_right" => false , "question_id" =>$question_id ];
            }
        }
        return $formatAnswers;
    }

    /**
     * Display the specified resource.
     */
    public function show(Question $question)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        //
    }
}
