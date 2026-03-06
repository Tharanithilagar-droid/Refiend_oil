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
                        <h4 class="mb-sm-0" style="color:brown !important">EDIT TEAM MEETING</h4>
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
                                    <form action="{{ url('profile_update') }}" name="frm-login" enctype="multipart/form-data" method="post" class="ltn__form-box contact-form-box" style="padding: 15px;">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="id" value="{{$admin->id}}">

                                        <div class="row" style="padding: 15px;">
                                           
                                            <div class="col-xxl-4 col-md-4">
                                                <div>
                                                    <label for="placeholderInput" class="form-label">Admin Name:</label>
                                                    <input type="text" class="form-control" autocomplete="off" value="{{$admin->username}}"  name="username" >
                                                </div>
                                            </div>
                                            <div class="col-xxl-4 col-md-4">
                                                <div>
                                                    <label for="placeholderInput" class="form-label">Password:</label>
                                                    <input type="text" class="form-control" autocomplete="off"  value="{{$admin->password}}" name="password" >
                                                </div>
                                            </div>
                                           <div class="col-xxl-4 col-md-4">
                                                <div>
                                                    <label for="placeholderInput" class="form-label">Profile Image:</label>
                                                    <input type="file" class="form-control" autocomplete="off" value="{{$admin->profile_image}}"  name="profile_image" >
                                                    <br>
                                                    <img  src="upload/{{$admin->profile_image}}" alt="" width="100" height="100">
                                                    @if ($errors->has('profile_image'))
                                                    <div class="error" style="color:red;">{{ $errors->first('profile_image') }}</div>
                                                @endif
                                                </div>
                                            </div>
                                            
                                            <!--<br><br>-->



                                            <div class="col-md-12" >
                                                <br>
                                                <button type="submit" class="btn btn-success btn-lg" style="padding: 10px 40px;">Save</button>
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