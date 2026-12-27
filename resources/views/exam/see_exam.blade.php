@extends('layouts.app')

@section('content')
    <div class="container">

        <h1 style="text-align:center">
            <br />
            اهلاً : {{ auth()->user()->name }}
        </h1>
    </div>
    @include('timer')
    <?php
    $x = 0;
    
    $x_id = 0;
    ?>



    <form id="exam-form" action='{{ route('exam.update', $exam->id) }}' , method='POST'>
        @method('PUT')
        {{ csrf_field() }}
        <input type="hidden" value="{{ $exam->id }}" name="exam_id">
        <div class="container">
            @php
                $questions = $exam
                    ->questions()
                    ->where(['question_type' =>'TOF'])
                    ->inRandomOrder()
                    ->take(20)
                    ->get();
                //dd( $questions);
            @endphp
            @foreach ($questions as $question)

                <div class="card" style="text-align:right;">
                    <h5 class="card-header"> {{ ++$x }} {{ $question->question }}</h5>
                    <div class="card-body">

                        <div dir="rtl">
                            @foreach ($question->answers as $answer)
                                <div>
                                    <input name='answers[{{ $question->id }}]' type='radio'
                                        value='{{$answer->answer ."concat-str" . $answer->is_right }}' />
                                    <label for="group1">{{ $answer->answer }}</label>
                                </div>
                            @endforeach
                            <div class="form-group">

                            <div class="answer-group">

                            <input required name='explanation[{{ $question->id }}]' type='text' class="form-control" />
                            </div>
                            </div>

                        </div>
                    </div>

                </div>
            @endforeach
            @php
                $questions = $exam
                    ->questions()
                    ->where(['question_type'=>'choose'])
                    ->inRandomOrder()
                    ->take(15)
                    ->get();
            @endphp
            @foreach ($questions as $question)
                <div class="card" style="text-align:right;">
                    <h5 class="card-header"> {{ ++$x }} {{ $question->question }}</h5>
                    <div class="card-body">

                        <div dir="rtl">
                            @foreach ($question->answers as $answer)
                                <div>
                                    <input name='answers[{{ $question->id }}]' type='radio'
                                        value='{{ $answer->is_right }}' />
                                    <label for="group1">{{ $answer->answer }}</label>
                                </div>
                            @endforeach
                            <input name='explanation[{{ $question->id }}]' type='hidden' value="choose" class="form-control" />

                        </div>
                    </div>

                </div>
            @endforeach
            @php
                $questions = $exam
                    ->questions()
                    ->where(['question_type'=> 'asay'])
                    ->inRandomOrder()
                    ->take(3)
                    ->get();
                //dd( $questions);
            @endphp
            @foreach ($questions as $question)

                <div class="card" style="text-align:right;">
                    <h5 class="card-header"> {{ ++$x }} {{ $question->question }}</h5>
                    <div class="card-body">

                        <div dir="rtl">
                            <div class="form-group">

                                <div class="answer-group">
                                <input name='answers[{{ $question->id }}]' type='hidden' class="form-control" />

                                <input required name='explanation[{{ $question->id }}]' type='text' class="form-control" />
                                </div>
                                </div>
                      
                        </div>
                    </div>

                </div>
            @endforeach

        </div>
        <br>
        <?php
        $x = 0;
        ?>
        <div class="form-group">
            <button tybe='Submit' class='btn btn-primary'>ارسال الامتحان</button>
        </div>
        </br>
        </div>
    </form>



    <div id="count_down"></div>
    <script src="../../assets/js/jquery.js"></script>

    <script src="../../unit/unit.js"></script>
@endsection
