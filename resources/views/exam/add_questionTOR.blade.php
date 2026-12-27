@extends('layouts.app')

@section('content')

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session()->has('success'))
    <div class="alert alert-success">

                {{ session()->get('success') }}


    </div>
@endif
   <form action='{{route('question.store')}}' method ='POST' >
   {{ csrf_field() }}

                 <!--choose -->
               <div style="text-align:right">
               <div class="container">

                <div class="form-group">
                            <label title='' >السؤال</label>
                            <input name="question" class="form-control" />

                        </div>

                <div class="form-group">
                <label title='' >الاجابه</label><br/>
                صح <input id='watch-me' name='answer' type='radio' value='true'/> <br>
                خطأ <input id='see-me' name='answer' type='radio' value='wrong'/>  <br>

                </div>



               <!-- true$false-->
                   <input name='exam_id' type='hidden' value="{{request()->exam_id}}"/> <br>
                   <input name='question_type' type='hidden' value="{{request()->type}}"/> <br>

               <div class="form-group">
                    <button tybe='Submit' class = 'btn btn-primary' >إضافه</button>
                    </div>
                    </div>
                    </div>
</form>
@endsection
