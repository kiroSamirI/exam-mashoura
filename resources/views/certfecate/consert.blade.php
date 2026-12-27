@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> تسجيل الامتحان </div>

                <div class="card-body">
                    <form action ='/examConsert' method ='POST' > 
                        {{ csrf_field() }}
                    <label title='' >ادخل الاسم كامل بالغة العربية </label>
                    <input name="name" type="text" class="form-control" />
                    <label title='' >اعد ادخال الاسم</label>
                    <input name="Cname" type="text" class="form-control" />
                    <button class="btn btn-primary"> ادخال</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
