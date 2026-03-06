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
                            <h4 class="mb-sm-0" style="color:brown !important">ADD SALARY SLIP</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show" id="success" role="alert">
                        <strong>Saved Successfully!!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
                            fdprocessedid="a756uk"></button>
                    </div>
                @endif
                <br>
                <div class="row">
                    <div class="col">

                        <div class="h-100">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <form action="save_salary_slip" name="frm-login" enctype="multipart/form-data"
                                            method="post" class="ltn__form-box contact-form-box">
                                            {{ csrf_field() }}
                                            <div class="row" style="padding: 15px;">
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Month:</label>
                                                        <input type="month" class="form-control" autocomplete="off"
                                                            name="month" placeholder="Enter Month" required>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Name:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="name" placeholder="Enter Name" required>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Salary Slip:</label>
                                                         <input type="file" class="form-control" name="salary_slip" id="salary_slip" required>
                                                    </div>
                                                    @if ($errors->has('salary_slip'))
                                                    <div class="error" style="color:red;">{{ $errors->first('salary_slip') }}</div>
                                                    @endif
                                                    
                                                    </div>
                                                </div>
                                               

                                                <div class="row" style="padding: 15px;">
                                                    <div class="col-xxl-4 col-md-4">
                                                        <div>
                                                            <label for="placeholderInput" class="form-label">EmpId:</label>
                                                            <input type="text" class="form-control" autocomplete="off" 
                                                                name="emp_id" placeholder="Enter EmpID" required>
                                                        </div>
                                                    </div>
                                                     <div class="col-xxl-4 col-md-4">
                                                        <div>
                                                            <label for="placeholderInput" class="form-label">Title:</label>
                                                            <input type="text" class="form-control" autocomplete="off"
                                                                name="title" placeholder="Enter Title" required>
                                                        </div>
                                                    </div>
                                                   <div class="col-xxl-4 col-md-4">
                                                    <label for="user_type" class="form-label">User Type:</label>

                                                    <select name="user_type" id="user_type" class="form-control"
                                                        style="width: 60%;color:black;" required>
                                                        <option value="" class="form-control">---Choose User Type---
                                                        </option>

                                                        <option value="RSM">RSM</option>
                                                        <option value="SR">SR</option>
                                                    </select>
                                                </div>
                                                   
                                                </div>

                                                <br><br>



                                                <div class="col-md-12" style="margin-left: 42%;">
                                                    <button type="submit" class="btn btn-success btn-lg"
                                                        style="padding: 10px 40px;">Save</button>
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
