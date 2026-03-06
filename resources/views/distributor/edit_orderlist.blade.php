@extends('Common.Frontheader')
@section('content')

<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />


<!--Pop Message End-->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-8">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0" style="color:brown !important">EDIT STOCK DISTRIBUTOR DETAILS</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Popup Start -->
            @if(session()->has('working'))
            <div class="alert alert-success alert-dismissible fade show" id="success" role="alert" style="width:50%">
                <strong>Admin Added Successfully</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <!-- Popup End -->

<!-- 
            <a href="add_festivelimages"><button class="btn btn-success" style="float:right;    background-color: dimgray;
    border-color: dimgray;">ADD Festivel IMAGE</h4></button></a> -->
            <br>
            <br>
            <br>


            <!-- Table Start -->
            <div class="row">
                <div class="col">

                    <div class="h-100">

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <form action="{{ url('update_orderlist') }}" name="frm-login" enctype="multipart/form-data" method="post" class="ltn__form-box contact-form-box" style="padding: 15px;">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="id" value="{{$admin->id}}">

                                            <div class="row" style="padding: 15px;">
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Name:</label>                                                       
                                                        <select name="owner_name" id="owner_name" class="form-control"  style="width: 80%;">
                                                        <option value="{{$admin->owner_name}}" class="form-control" >{{$admin->owner_name}}</option>
                                                       @for ($i = 0; $i < count($admin1); $i++)
                                                        <option value="{{$admin1[$i]->owner_name}}" class="form-control" style="background-color:#3869E6">{{$admin1[$i]->owner_name}}</option>
                                                      @endfor  
                                                      </select>
                                                        
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Area:</label>
                                                        <input type="text" class="form-control" autocomplete="off" value="{{$admin->area}}" name="area" >
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">Beat:</label>
                                                        <input type="text" class="form-control" autocomplete="off" value="{{$admin->beat}}" name="beat" >
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label for="placeholderInput" class="form-label">District:</label>
                                                        <input type="text" class="form-control" autocomplete="off" value="{{$admin->district}}" name="district" >
                                                    </div>
                                                </div>
                                                <div class="col-xxl-4 col-md-4">
                                                    <label>Upload File</label>
                                                    <input type="file" class="form-control" name="file" id="file" value="" >
                                                </div>
                                            </div>
                                            <br><br>



                                            <div class="col-md-12" style="margin-left: 42%;">
                                                <button type="submit" class="btn btn-success btn-lg" style="padding: 10px 40px;" >Save</button>
                                            </div>
                                    </form>
                                </div>
                            </div>

                            <!--end col-->
                        </div>


                    </div> <!-- end .h-100-->

                </div> <!-- end col -->


            </div>

            <!-- Table End -->


            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <form name="hi" method="post" action="delete_customer" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" id="interestedid">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-body" style="text-align: center;"><b>
                                    Are you sure want to delete</b>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">NO</button>
                                <button type="submit" class="btn btn-primary">YES</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- model -->


        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

</div>
<div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="NotificationModalbtn-close"></button>
            </div>
            <div class="modal-body">
                <div class="mt-2 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                    <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                        <h4>Are you sure ?</h4>
                        <p class="text-muted mx-4 mb-0">Are you sure you want to remove?</p>
                    </div>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn w-sm btn-danger" onclick="delet()">Yes, Delete
                        It!</button>
                </div>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<input type="hidden" id="productcode">
@endsection
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js" integrity="sha512-K1qjQ+NcF2TYO/eI3M6v8EiNYZfA95pQumfvcVrTHtwQVDG+aHRqLi/ETn2uB+1JqwYqVG3LIvdm9lj6imS/pQ==" crossorigin="anonymous"></script>
<script>
    function opendelmodal(productcode) { //alert(productcode);
        document.getElementById("productcode").value = productcode;
        //  $("#vaModal").modal('show');
    }

    function delet() {
        var pid = document.getElementById("productcode").value; //alert(pid);
        $("#removeNotificationModal").modal('hide');
        $.ajax({
            type: 'post',
            url: '{{url(' / deleteproduct ')}}',
            data: {

                pid: pid,
                '_token': '{{csrf_token()}}'
            },
            success: function(data) { //alert(data);

                window.location.href = "{{url('/product')}}"

            }
        });
    }

    function remove(id) {

        document.getElementById('interestedid').value = id;

        $("#exampleModal").modal('show');
    }
</script>