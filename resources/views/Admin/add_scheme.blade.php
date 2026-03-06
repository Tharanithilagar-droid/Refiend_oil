@extends('Common.Frontheader')
@section('content')
<div class="main-content">
    <!-- Start Page-content -->

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0" style="color:brown !important">ADD RSM and SR SCHEME</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            @if(session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" id="success" role="alert">
                <strong>Saved Successfully!!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" fdprocessedid="a756uk"></button>
            </div>
            @endif
            <br>
            <div class="row">
                <div class="col">

                    <div class="h-100">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <form action="save_scheme" name="frm-login" enctype="multipart/form-data" method="post" class="ltn__form-box contact-form-box"> 
                                        @csrf

                                             <div class="row" style="padding: 15px;">
                                                <div class="col-xxl-4 col-md-4">
                                                <label  for="placeholderInput" class="form-label">Title</label>
                                                <input type="text" class="form-control" name="title" id="title" placeholder="Enter Title Name" required>
                                            </div>
                                                
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Upload Scheme File :</label>
                                                         <input type="file" class="form-control" name="file" id="file" value="" required>
                                                    </div>
                                                    @if ($errors->has('file'))
                                                    <div class="error" style="color:red;">{{ $errors->first('file') }}</div>
                                                    @endif
                                                    
                                                    </div>
                                                </div>
                                                
                                            <div class="col-lg-6" style="margin-top:40px;margin-left:40%;">
                                                <button type="submit" class="btn btn-success">Submit</button>
                                            </div>
                                            </br>
                                            </br>
                                </div>
                            </form>
                                </div>
                            </div>

                            <!--end col-->
                        </div>


                    </div> <!-- end .h-100-->

                </div> <!-- end col -->


            </div>

        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->


</div>
@endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.1/jquery.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#success').delay(2000).fadeOut();
    });
</script>

<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.ckeditor').ckeditor();
    });
</script>

<script>
    function Scheme(value){
      var secondDropdown =    document.getElementById("secondDropdown");
      secondDropdown.innerHTML = "";
    $.ajax({
        type: 'post',
        url: '{{url('/get_scheme')}}',
        data: {
            value     : value,
            '_token': '{{csrf_token()}}'
        },
        success: function (data) {//alert(data);
for(var i = 0 ; i <data.length  ; i++){
var option = document.createElement('option');
option.value = data[i].area;
option.text = data[i].area;
secondDropdown.appendChild(option);
}

        }
    });
    }
    </script>