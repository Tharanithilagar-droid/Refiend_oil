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
                            <h4 class="mb-sm-0" style="color:brown !important">ADD BEAT</h4>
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
                                        <form action="save_attendace" name="frm-login" enctype="multipart/form-data"
                                            method="post" class="ltn__form-box contact-form-box">
                                            {{ csrf_field() }}
                                            <div class="row" style="padding: 55px;">
                                                <!--<div class="col-xxl-4 col-md-4">-->
                                                <!--    <div>-->
                                                <!--        <label for="placeholderInput" class="form-label">Beat:</label>-->
                                                <!--        <input type="text" class="form-control" autocomplete="off"-->
                                                <!--            name="beat">-->
                                                <!--    </div>-->
                                                <!--</div>-->
                                                 <!-- District Dropdown -->
<div class="col-xxl-4 col-md-4">
    <div>
        <label for="placeholderInput" class="form-label">District:</label>
        <select onchange="Category(this.value)" name="district_name" class="form-control" style="width: 60%;" required>
            <option value="">--- Select District---</option>
            @foreach ($district as $res)
                <option value="{{ $res->district_name }}">{{ $res->district_name }}</option>
            @endforeach
        </select>
    </div>
</div>

<!-- Area Dropdown -->
<div class="col-xxl-4 col-md-4">
    <div>
        <label for="secondDropdown" class="form-label">Area:</label>
        <select id="secondDropdown" name="area" class="form-control" style="width: 60%;" required>
            <option value="">--- Select Area ---</option>
        </select>
    </div>
</div>

                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Beat No:</label>
                                                        <input type="text" class="form-control" autocomplete="off"
                                                            name="beat_no" placeholder="Entar Beat No" required>
                                                    </div>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Include jQuery -->

<script>
    function Category(value) {
        var secondDropdown = document.getElementById("secondDropdown");
        secondDropdown.innerHTML = '<option value="">--- Select Area ---</option>'; // reset

        if (value === "") return; // Do nothing if no district selected

        $.ajax({
            type: 'POST',
            url: '{{ url("/get_sub_category") }}',
            data: {
                value: value,
                _token: '{{ csrf_token() }}'
            },
            success: function (data) {
                if (data.length > 0) {
                    data.forEach(function(item) {
                        var option = document.createElement('option');
                        option.value = item.area;
                        option.text = item.area;
                        secondDropdown.appendChild(option);
                    });
                } else {
                    secondDropdown.innerHTML = '<option value="">No areas available</option>';
                }
            },
            error: function () {
                alert('Something went wrong while loading areas.');
            }
        });
    }
</script>

