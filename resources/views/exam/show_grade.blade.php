@extends('layouts.app')

@section('content')


<div class="container">
<h1>
    لقد حصلت على {{$result }}% وهذه هى الاجابات الصحيحه
    نموذج الامتحان يرصد اجاباتكم كما تم تدوينها من قبلكم 

ولكن ربما تظهر في مكان مختلف
</h1>
@foreach($allQuestions as $question)
<div class="card"  style="text-align:right">

@if($question->question_type ==1)
  <h5 class="card-header">{{$question->question}}</h5>
  <div class="card-body" >
   
    <div dir="rtl">

    <div class="alert alert-success">      
        <input name="group{{$question}}" id="group1" type="radio" value="group1" <?php if($question->right_answer === $question->student_answer) echo "checked";  ?> />
        <label for="group1"> {{$question->right_answer}} </label> 
        </div>
        <div class="alert alert-danger">
        <input name="group{{$question}}" id="group2" type="radio" value="group2" <?php if($question->wrong_answer1 === $question->student_answer) echo "checked";  ?>/>
        <label for="group2">{{$question->wrong_answer1}}</label>
        </div>
        <div class="alert alert-danger">
        <input name="group{{$question}}" id="group3" type="radio" value="group3" <?php if($question->wrong_answer2 === $question->student_answer) echo "checked";  ?>/>
        <label for="group3">{{$question->wrong_answer2}}</label>
        </div>
        <div class="alert alert-danger">
        <input name="group{{$question}}" id="group4" type="radio" value="group4" <?php if($question->wrong_answer3 === $question->student_answer) echo "checked";  ?>/>
        <label for="group4">{{$question->wrong_answer3}}</label>
        </div>
    </div>
    </div>
@else
<h5 class="card-header">{{$question->question}}</h5>
  <div class="card-body" >
   
    <div dir="rtl">

    <div class="alert alert-<?php if($question->right_answer === "true") echo "success" ;else echo "danger" ;?>  " >      
        <input name="group{{$question}}" id="group1" type="radio" value="group1" <?php if("true" === $question->student_answer) echo "checked";  ?> />
        <label for="group1"> صح </label> 
        </div>
        <div class="alert alert-<?php if($question->right_answer === "false") echo "success"; else echo "danger" ;?>">
        <input name="group{{$question}}" id="group2" type="radio" value="group2" <?php if("false" === $question->student_answer) echo "checked";  ?>/>
        <label for="group2">خطأ</label>
        </div>
    
    </div>
    </div>

@endif
</div>
<br >
@endforeach

</div>


@endsection