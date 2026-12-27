@extends('layouts.app')

@section('content')




<table class="table">
    <thead>
    <tr>
        <th>No</th>
        <th>name</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    @foreach($exams as $exam)
        <tr>
            <td>{{$exam->id}}</td>
            <td>{{$exam->name}}</td>
            <td>
                <a href="{{route('question.create' , ['type' => 'TOF' , 'exam_id' => $exam->id ] )  }}" >TOF</a>
                <a href="{{route('question.create' , ['type' => 'choose' , 'exam_id' => $exam->id ] )  }}" >Choose</a>

            </td>
        </tr>
        <tr>
            <td colspan="4">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Type</th>
                        <th>Course</th>
                        <th>Price</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>1</td>
                        <td>Pre-Processor</td>
                        <td>Yaml</td>
                        <td>$10</td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>CSS-Basics</td>
            <td>$25</td>
        </tr>
    @endforeach

    </tbody>
</table>


@endsection
