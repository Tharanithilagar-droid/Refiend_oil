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
                                        <form action="save_leave" name="frm-login" enctype="multipart/form-data" method="post" class="ltn__form-box contact-form-box">
                                            {{ csrf_field() }}
                                            <div class="row" style="padding: 15px;">
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Date:</label>
                                                        <input type="date" class="form-control" autocomplete="off"
                                                            name="date">
                                                    </div>
                                                </div>
                                               
                                                <div class="col-xxl-4 col-md-4">
                                                    <label for="leave_type" class="form-label">Leave Type</label>

                                                    <select name="leave_type" id="leave_type" class="form-control"
                                                        style="width: 60%;color:black;" required>
                                                        <option value="" class="form-control">--- leave Type---
                                                        </option>

                                                        <option value="full day">Full Day</option>
                                                        <option value="half day">Half Day</option>
                                                    </select>
                                                </div>

                                                <div class="row" style="padding: 15px;">
                                                    <div class="col-xxl-4 col-md-4">
                                                        <div>
                                                            <label for="placeholderInput" class="form-label">Reason:
                                                                </label>
                                                            <input type="text" class="form-control" autocomplete="off"
                                                                name="reason">
                                                        </div>
                                                    </div>
                                                    <div class="col-xxl-4 col-md-4">
                                                        <div>
                                                            <label for="placeholderInput" class="form-label">Document:</label>
                                                            <input type="file" class="form-control" autocomplete="off"
                                                                name="document">
                                                        </div>
                                                        @if ($errors->has('document'))
                                                        <div class="error" style="color:red;">
                                                            {{ $errors->first('document') }}</div>
                                                    @endif
                                                    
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
