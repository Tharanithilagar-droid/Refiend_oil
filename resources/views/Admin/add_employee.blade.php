@extends('Common.Frontheader')
@section('content')
<style>
    ::placeholder {
        color: #000000 !important;
        opacity: 1;
    }
</style>
    <div class="main-content">
        <!-- Start Page-content -->

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0" style="color:brown !important">ADD PRODUCT</h4>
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
                                        <form action="save_employee" name="frm-login" enctype="multipart/form-data"
                                            method="post" class="ltn__form-box contact-form-box">
                                            {{ csrf_field() }}
                                            <div class="row" style="margin-left: 5%;margin-top:5%">
                                               
                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Name:</label>
                                                        <input type="text" class="form-control" autocomplete="off"  placeholder="Enter Name"
                                                            name="name" required>
                                                    </div>
                                                </div>

                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Profile Photo:</label>
                                                        <input type="file" class="form-control" autocomplete="off"
                                                            name="image" required>
                                                            @if ($errors->has('image'))
                                                            <div class="error" style="color:red;">
                                                                {{ $errors->first('image') }}</div>
                                                        @endif

                                                    </div>
                                                </div>

                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Password:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="password" required>
                                                    </div>
                                                </div>

                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Email:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="email" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row" style="margin-left: 5%;margin-top:5%">


                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Phone:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="phone" required>
                                                    </div>
                                                </div>

                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Address:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="address" required>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Account Holder Name:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="account_holder_name" required>
                                                    </div>
                                                </div>

                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Account No:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="account_no" required>
                                                    </div>
                                                </div>

                                               
                                            </div>
                                            <div class="row" style="margin-left: 5%;margin-top:5%">
                                             <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">IFSC Code:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="ifsc_code" required>
                                                    </div>
                                                </div>
                                                
                                                 <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Branch:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="branch" required>
                                                    </div>
                                                </div>
                                                 <div class="col-xxl-4 col-md-4">
                                                    <label for="account_type" class="form-label">Account Type:</label>

                                                    <select name="account_type" id="account_type" class="form-control"
                                                        style="width: 60%;color:black;" required>
                                                        <option value="" class="form-control">--- Account Type---
                                                        </option>

                                                        <option value="Savings">Savings</option>
                                                        <option value="Current">Current</option>

                                                    </select>
                                                </div>
                                            </div>
                                            </br>
                                            <div class="row" style="margin-left: 5%;margin-top:5%">
                                               <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Bank Name:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="bank_name" required>
                                                    </div>
                                                </div>

                                               
                                                <div class="col-xxl-3 col-md-3">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Bank Book Image:</label>
                                                        <input type="file" class="form-control" autocomplete="off"
                                                            name="bank_book" required>
                                                            @if ($errors->has('bank_book'))
                                                            <div class="error" style="color:red;">
                                                                {{ $errors->first('bank_book') }}</div>
                                                        @endif

                                                    </div>
                                                </div>


                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Aadhar
                                                            Front:</label>
                                                        <input type="file" class="form-control" autocomplete="off"
                                                            name="aadhar_front" required>
                                                        @if ($errors->has('aadhar_front'))
                                                            <div class="error" style="color:red;">
                                                                {{ $errors->first('aadhar_front') }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>

                                            <div class="row" style="margin-left: 5%;margin-top:5%">
                                                   <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Aadhar
                                                            Back:</label>
                                                        <input type="file" class="form-control" autocomplete="off"
                                                            name="aadhar_back" required>
                                                        @if ($errors->has('aadhar_back'))
                                                            <div class="error" style="color:red;">
                                                                {{ $errors->first('aadhar_back') }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                        
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Pancard
                                                            Front:</label>
                                                        <input type="file" class="form-control" autocomplete="off"
                                                            name="pancard_front" required>
                                                        @if ($errors->has('pancard_front'))
                                                            <div class="error" style="color:red;">
                                                                {{ $errors->first('pancard_front') }}</div>
                                                        @endif
                                                    </div>
                                                </div>


                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Pancard
                                                            Back:</label>
                                                        <input type="file" class="form-control" autocomplete="off"
                                                            name="pancard_back" required>
                                                        @if ($errors->has('pancard_back'))
                                                            <div class="error" style="color:red;">
                                                                {{ $errors->first('pancard_back') }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            </br></br>
                                            <div class="col-md-12" style="margin-left: 25%;">
                                        <button type="submit" class="btn btn-success btn-lg"
                                            style="padding: 10px 40px;">Save</button>
                                    </div>
                                    </div>



                                    <div style="height:30px;"></div>

                                    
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
