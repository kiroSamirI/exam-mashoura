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
    <a class="btn btn-primary" href="{{route('exams.create')}}">اضاقه امتحان</a>
    <table class="table">
        <thead>
            <tr>
                <td>
                    name
                </td>

                <td>
                    status
                </td>

                <td>

                </td>
            </tr>
        </thead>
        <tbody>
        @foreach($exams as $exam)
            <tr>
                <td>
                    {{$exam->name}}
                </td>

                <td>
                    {{$exam->status}}
                </td>

                <td>
                    <a href="{{route('createTOR' , [ "exam_id" => $exam->id])}}" class="btn btn-primary"> Add True or False </a>
                    <a href="{{route('createChoose' , [ "exam_id" => $exam->id] )}}" class="btn btn-primary"> Add Choose </a>
{{--                    <a href="{{route('createChoose')}}" class="btn btn-primary"> Edit </a>--}}
                </td>

            </tr>
        @endforeach


        </tbody>
    </table>
@endsection
