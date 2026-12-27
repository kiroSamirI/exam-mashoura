@extends('layouts.app')

@section('content')
@if (session()->has('error'))
    <div class="alert alert-danger">
    {{session()->get('error')}}
    </div>
@endif
<div class="container">
    <div class="row justify-content-center" dir="rtl">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> 
                برجاء ادخال كود الإمتحان
</div>
                <div class="card-body">
                    <form method="POST" action="/enterExam">
                        @csrf

        
    <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">  الكود </label>

                            <div class="col-md-6">
                                <input id="password" type="text" class="form-control @error('password') is-invalid @enderror" name="code" required autocomplete="current-password">

                            
                            </div>
                            
                            
                        </div>

                        
                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                     دخول
                                </button>

                           
                            </div>
                        </div>
                       
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection