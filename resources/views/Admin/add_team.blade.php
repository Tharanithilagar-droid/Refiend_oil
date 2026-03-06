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
                        <h4 class="mb-sm-0" style="color:brown !important">ADD TEAM MEETING</h4>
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
                                    <form action="save_team" name="frm-login" enctype="multipart/form-data" method="post" class="ltn__form-box contact-form-box"> 
                                        {{ csrf_field() }}
                                            <div class="row" style="padding: 15px;">
                                               
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Time :</label>
                                                        <input type="time" class="form-control" autocomplete="off"  name="time" required>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Date :</label>
                                                        <input type="date" class="form-control" autocomplete="off"  name="date" required>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <label for="platform" class="form-label">Platform :</label>

                                                    <select name="platform" id="platform" class="form-control"
                                                        style="width: 60%;color:black;" required>
                                                        <option value="" class="form-control">---Choose Platform ---
                                                        </option>

                                                        <option value="Zoom">Zoom</option>
                                                        <option value="Google Meet">Google Meet</option>
                                                    </select>
                                                </div>
</div>
                                                <div class="row" style="padding: 15px;">
                                                   
                                                
                                                   <br>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Meeting Link :</label>
                                                        <input type="link" class="form-control" autocomplete="off" name="meeting_link" placeholder="Enter Meeting Link" required>
                                                    </div>
                                                </div>
                                               
                                               <br>
                                              
                                                <div class="col-xxl-4 col-md-4">
                                                    <label for="user_type" class="form-label">Share Link :</label>

                                                    <select name="user_type" id="user_type" class="form-control"
                                                        style="width: 60%;color:black;" required>
                                                        <option value="" class="form-control">---Choose Share Link ---
                                                        </option>

                                                        <option value="SR">SR</option>
                                                        <option value="RSM">RSM</option>
                                                    </select>
                                                </div>
                                              <br>
                                              
                                            </div>
                                           
                                            <br><br>



                                            <div class="col-md-12" style="margin-left: 42%;">
                                                <button type="submit" class="btn btn-success btn-lg" style="padding: 10px 40px;">Save</button>
                                            </div>
                                            </br>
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
const timeControl = document.querySelector('input[type="time"]');
    timeControl.value = "15:30";

    </script>