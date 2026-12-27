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

<a href="{{route('exams.index')}}" >عرض الكل</ahre>
   <form action ='{{ route('exams.store') }}' method ='POST' >
   {{ csrf_field() }}

                 <!--choose -->
               <div style="text-align:right">
               <div class="container">
                    <div class="form-group">
                            <label title='' >اسم الأمتحان</label>
                            <input name="name" class="form-control" />

                        </div>
                        <div class="form-group">
                            <label title='' >مفعل؟</label>
                            <input name="status" type="checkbox" class="form-control" />

                        </div>
               <div class="form-group">
                    <button type='submit' class = 'btn btn-primary' >إضافه</button>
                    </div>
                    </div>
                    </div>
</form>
@endsection
