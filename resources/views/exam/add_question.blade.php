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
    <form action='{{route('question.store')}}' method='POST'>
        {{ csrf_field() }}

        <!--choose -->
            <div style="text-align:right">
                <div class="container">
                    <div class="form-group">
                        <label title=''>السؤال</label>
                        <input name="question" class="form-control"/>

                    </div>
                    <div class="form-group">
                        <label title=''>الاجابه الاولى</label>
                        <div class="answer-group">
                            <input name="answer[1][answer]" class="form-control"/>
                            <input type="checkbox" name="answer[1][is_right]" class="form-control"/>
                        </div>
                    </div>


                    <div class="form-group">
                        <label>الاجابه الثانيه</label>
                        <input name="answer[2][answer]" class="form-control" value=""/>
                        <input type="checkbox" name="answer[2][is_right]" class="form-control"/>

                    </div>

                    <div class="form-group">
                        <label> الاجابه الثالثه</label>
                        <input name="answer[3][answer]" class="form-control"/>
                        <input type="checkbox" name="answer[3][is_right]" class="form-control"/>

                    </div>

                    <div class="form-group">
                        <label> الاجابه الرابعه</label>
                        <input name="answer[4][answer]" class="form-control"/>
                        <input type="checkbox" name="answer[4][is_right]" class="form-control"/>

                    </div>


                    <input name='exam_id' type='hidden' value="{{request()->exam_id}}"/> <br>
                    <input name='question_type' type='hidden' value="{{request()->type}}"/> <br>


                    <!-- true$false-->


                    <div class="form-group">
                        <button type='submit' class='btn btn-primary'>إضافه</button>
                    </div>
                </div>
            </div>
    </form>
@endsection
