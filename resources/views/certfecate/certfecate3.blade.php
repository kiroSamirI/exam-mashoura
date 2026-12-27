@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">  شهادة مشاركة السيمينار الأول لمركز البابا ديسقورس للدراسات اللاهوتية</div>

                <div class="card-body">
                    <form action ='/certfecate3' method ='POST' > 
                        {{ csrf_field() }}
                    <label title='' >ادخل الكود</label>
                    <input name="code"  class="form-control" />
                    <br >
                    <br >
                    <button class="btn btn-primary">عرض</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
