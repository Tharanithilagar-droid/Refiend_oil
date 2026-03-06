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
                                        <form action="save_product" name="frm-login" enctype="multipart/form-data"
                                            method="post" class="ltn__form-box contact-form-box">
                                            {{ csrf_field() }}
                                            <div class="row" style="padding: 15px;">
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Category Name:</label>
                                                        
                                                            <select name="category" id="category" class="form-control"
                                                        style="width: 60%;color:black;" required>
                                                        <option value="" class="form-control">--- Category Name ---</option>

                                                        <option value="Sunflower Oil">Sunflower Oil</option>
                                                        <option value="Groundnut Oil">Groundnut Oil</option>
                                                        <option value="Castor Oil">Castor Oil</option>
                                                        <option value="Gingelly Oil">Gingelly Oil</option>
                                                    </select>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Product Name:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="product_name" placeholder="Enter Product Name" required>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Product
                                                            Image:</label>
                                                        <input type="file" class="form-control" autocomplete="off"
                                                            name="product_image" required>
                                                        @if ($errors->has('product_image'))
                                                            <div class="error" style="color:red;">
                                                                {{ $errors->first('product_image') }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                               
                                                <div class="row" style="padding: 15px;">
                                                     <div class="col-xxl-4 col-md-4">
                                                         
                                                    <label for="packing" class="form-label">Packing Type</label>

                                                    <select name="packing" id="packing" class="form-control"
                                                        style="width: 60%;color:black;" required>
                                                        <option value="" class="form-control">--- Packing Name ---</option>

                                                        <option value="bottle">Bottle</option>
                                                        <option value="pouch">Pouch</option>
                                                        <option value="can">Can</option>
                                                        <option value="tin">Tin</option>
                                                    </select>
                                                </div>

                                                    <div class="col-xxl-4 col-md-4">
                                                        <div>
                                                            <label for="placeholderInput" class="form-label">Box
                                                                Count:</label>
                                                            <input type="text" class="form-control" autocomplete="off"
                                                                name="box" placeholder="Enter Box Count" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xxl-4 col-md-4">
                                                        <div>
                                                            <label for="placeholderInput" class="form-label">Price:</label>
                                                            <input type="text" class="form-control" autocomplete="off"
                                                                name="price" placeholder="Enter Price" required>
                                                        </div>
                                                    </div>
                                                    <!--{{-- <div class="col-xxl-4 col-md-4">-->
                                                    <!--    <div>-->
                                                    <!--        <label for="placeholderInput" class="form-label">Remark:</label>-->
                                                    <!--        <input type="text" class="form-control" autocomplete="off"-->
                                                    <!--            name="remark">-->
                                                    <!--    </div>-->
                                                    <!--</div> --}}-->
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
