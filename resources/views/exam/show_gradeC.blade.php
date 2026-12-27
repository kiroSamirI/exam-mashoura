@extends('layouts.app')

@section('content')


<div class="container">
    <h1>
تم أداء الإمتحان بنجاح
    <div id="code">

</div>
      
    </h1>
</div>
<script type="text/javascript">
    function CopyToClipboard(containerid) {
  if (document.selection) {
    var range = document.body.createTextRange();
    range.moveToElementText(document.getElementById(containerid));
    range.select().createTextRange();
    document.execCommand("copy");
  } else if (window.getSelection) {
    var range = document.createRange();
    range.selectNode(document.getElementById(containerid));
    window.getSelection().addRange(range);
    document.execCommand("copy");
    alert("تم نسخ الكود")
  }
}


 function disableBack() { window.history.forward(); }
        setTimeout("disableBack()", 0);
        window.onunload = function () { null };
</script>

@endsection