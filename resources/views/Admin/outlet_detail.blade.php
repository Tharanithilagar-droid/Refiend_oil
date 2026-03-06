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
                        <h4 class="mb-sm-0" style="color:brown !important">OUTLET-DISTRIBUTOR</h4>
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
                <div class="col-lg-12">
                    <div class="card" style="overflow: scroll">
                        <div class="card-body">
                            <table id="example" class="display table table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <td class="text-center"><b>S.NO</b>
                                        <th class="text-center">Outlet Name</th>
                                        <th class="text-center">Owner Name</th>
                                        <th class="text-center">Phone No</th>
                                        <th class="text-center">Alternative Phone No</th>
                                        <th class="text-center">Email Id</th>
                                        <th class="text-center">Door</th>
                                        <th class="text-center">Street</th>
                                        <th class="text-center">Village/Town</th>
                                        <th class="text-center">District</th>
                                        <th class="text-center">Distributor</th>
                                        <th class="text-center">Location</th>
                                        <th class="text-center">Outlet Type</th>
                                        <th class="text-center">Targeted Shop</th>
                                        <th class="text-center">Distributor District</th>
                                        <th class="text-center">Area</th>
                                        <th class="text-center">Beet No</th>
                                        <th class="text-center">GST Board 1</th>
                                        <th class="text-center">GST Board 2</th>
                                        <th class="text-center">Outlet Photos 1</th>
                                        <th class="text-center">Outlet Photos 2</th>
                                        <th class="text-center">Outlet Photos 3</th>
                                         <th class="text-center">Outlet Photos 4</th>
                                        <!--<th class="text-center">Check Full Details</th>-->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sno = 0;
                                    ?>
                                    @foreach ($outlet_detail as $data)
                                    <?php
                                    $sno += 1;
                                    ?>
                                    <tr>
                                        <td align="center">{{$sno}}</td>
                                        <td align="center">{{ $data->outlet_name }}</td>
                                        <td align="center">{{ $data->owner_name }}</td>
                                        <td align="center">{{ $data->phone_no }}</td>
                                        <td align="center">{{ $data->alternative_phone_no }}</td>
                                        <td align="center">{{ $data->email_id }}</td>
                                        <td align="center">{{ $data->door_no }}</td>
                                        
                                        <td align="center">{{ $data->street }}</td>
                                        <td align="center">{{ $data->village }}</td>
                                        <td align="center">{{ $data->district }}</td>
                                        <td align="center">{{ $data->distributor }}</td>
                                        <td align="center">{{ $data->location }}</td>
                                        <td align="center">{{ $data->outlet_type }}</td>
                                        
                                        <td align="center">{{ $data->taegetedshop }}</td>
                                        <td align="center">{{ $data->district }}</td>
                                        <td align="center">{{ $data->area }}</td>
                                        <td align="center">{{ $data->beat_no }}</td>
                                            <td align="center"><img src="upload/{{$data->gst_board}}" width="80" height="80"></td>
                                            <td align="center"><img src="upload/{{$data->gst_board1}}" width="80" height="80"></td>
                                            <td align="center"><img src="upload/{{$data->outlet_photos1}}" width="80" height="80"></td>
                                            <td align="center"><img src="upload/{{$data->outlet_photos2}}" width="80" height="80"></td>
                                            <td align="center"><img src="upload/{{$data->outlet_photos3}}" width="80" height="80"></td>
                                            <td align="center"><img src="upload/{{$data->outlet_photos4}}" width="80" height="80"></td>

                                        


                                        <!--<td class="text-center">-->
                                        <!--    <div class="actions">-->
                                                
                                        <!--        <a href="outlet_distributor{{ $data->id}}" class="btn btn-sm bg-success-light me-2" style="background-color: orangered"><i class="fa fa-eye"></i></a>-->
                                        <!--    </div>-->
                                        <!--</td>-->



                                        @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!--end col-->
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