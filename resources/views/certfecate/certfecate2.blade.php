@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> رؤيه النتيجه</div>

                <div class="card-body">
                    <form action ='/certfecate' method ='POST' > 
                        {{ csrf_field() }}
                    <label title='' >ادخل الكود</label>
                    <input name="code" type="text    " class="form-control" />
                    <button class="btn btn-primary">عرض</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
