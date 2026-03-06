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
                            <h4 class="mb-sm-0" style="color:brown !important">RSM LOGIN</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <!-- Popup Start -->
                @if (session()->has('working'))
                    <div class="alert alert-success alert-dismissible fade show" id="success" role="alert"
                        style="width:50%">
                        <strong>Admin Added Successfully</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <!-- Popup End -->

                <a href="add_employee"><button class="btn btn-success" style="float:right;margin-top:30px; background-color: #EE4726;
             border-color: #FD9B82;">ADD RSM</h4></button></a> 


                <br>
                <br>
               
                <div>
<!--<div class="card container" style="height:25%;">-->
            <div class="row">
                <form class="row " action="filter_employee" class="row " method="get" name="frm-login" style="color:black;"  enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="col-4">
                        <label for="input2" class="form-label">From</label>
                        <input type="date" class="form-control" style="color:black;border-color: black;"  name="from" id="from">
                    </div>
                    <div class="col-4 ">
                        <label for="input2" class="form-label">To</label>
                        <input type="date" class="form-control" style="color:black;border-color: black;"  name="to" id="to">
                    </div>
                    <div class="col-2"  >
                        <!-- {{date('m/d/y')}} -->
                    <button type="submit" style="color:black;margin-top:24%;width:60%" class="btn btn-primary" >Filter</button>
                        
                    <a href="employee" style="color:black;margin-left:70%;margin-top:-35px;width:60%" class="btn btn-primary">Reload</a></div>
                </form>
            </div>
             <br>
              
        <!--</div>-->
                <!--<form action="datefillter" method="post">-->
                <!--    <div class="col-xl-3 col-xxl-6 col-md-6 mb-3" style="background-color: white">-->
                <!--        {{ csrf_field() }}-->
                <!--        <input type="date" class="form-control" autocomplete="off"-->
                <!--                                            name="date" style="color: black;border-color:black">-->
                <!--    </div>-->
                <!--    <div class="col-xl-3 col-xxl-6 col-md-6 mb-3">-->

                <!--        <button type="submit" class="btn light btn-success">Result view</button>-->
                <!--    </div>-->

                <!--</form>-->
                <!-- Table Start -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card" style="overflow: scroll">
                            <div class="card-body">
                                <table id="example" class="display table table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <td class="text-center"><b>S.NO</b></td>
                                            <!--<th class="text-center">Date</th>-->
                                            <th class="text-center">Emp Id</th>
                                            <th class="text-center">Name</th>
                                            <th class="text-center">Profile Photo</th>
                                            <th class="text-center">Password</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Phone</th>
                                            <th class="text-center">Address</th>
                                            <th class="text-center">View Proof Details</th>
                                            <th class="text-center">Action</th>
                                        </tr> 
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sno = 0;
                                        $employee = session()->get('active_user_list');
                                        ?>
                                        @foreach ($employee as $data)
                                        <?php
                                        $sno += 1;
                                        ?>
                                        <tr>
                                        <td align="center">{{ $sno }}</td>                                   
                                        <!--<td align="center">{{ $data->date }}</td>-->
                                        <td align="center">{{ $data->emp_id }}</td>
                                        <td align="center">{{ $data->name }}</td>
                                        <td align="center"><img src="upload/{{$data->image}}" width="80" height="80"></td>
                                        <td align="center">{{ $data->password }}</td>
                                        <td align="center">{{ $data->email }}</td>
                                        <td align="center">{{ $data->phone }}</td>
                                        <td align="center">{{ $data->address }}</td>

                                        <td class="text-center">
                                            <div class="actions">
                                                <a href="employee_proof{{ $data->id}}" class="btn btn-sm bg-success-light me-2" style="background-color: orangered"><i class="fa fa-eye"></i></a>
                                            </div>
                                        </td>
                                           

                                            <td class="text-center">
                                                <div class="actions">
                                                    <a href="edit_employee{{ $data->id }}" class="btn btn-outline-primary"><i class="fa fa-edit" ></i></a>
                                                    <a href="delete_employee{{  $data->id }}" class="btn btn-outline-danger" onclick="return confirm('Are you Sure?')"> <i class="fa fa-trash"></i></a>
                                                </div>
                                            </td>
                                            
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div><!--end col-->
                </div>
                <!-- Table End -->

                    <div class="modal fade schedule-details design-modal" id="changeapprovedstatus" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document" style="max-width:500px;">
                            <div class="modal-content"><input type="hidden" id="plantid">
                                <div class="modal-header bdrnone">
                                    <!-- <img src="{{asset('assets/assets/images/conform.jpeg')}}" width="140" alt="" class="m-auto" /> -->
                                    <a href="product"> <button type="button" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button></a>
                                </div>
                                <div class="modal-body pb-2">
                                    <h5 style="text-align: center;">Are you sure to approve status</h5>
                                    <div class="form-group" style="text-align: center;">
                                        <button type="button" onClick="changeapprovedstatusyes();" class="btn btn-success">Yes</button>
                                        <a href="product"><button type="button" class="btn btn-danger">No</button></a>
                                    </div>
                    
                                </div>
                            </div>
                        </div>
                    </div>




                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                        aria-hidden="true">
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            id="NotificationModalbtn-close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mt-2 text-center">
                            <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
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
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"
        integrity="sha512-K1qjQ+NcF2TYO/eI3M6v8EiNYZfA95pQumfvcVrTHtwQVDG+aHRqLi/ETn2uB+1JqwYqVG3LIvdm9lj6imS/pQ=="
        crossorigin="anonymous"></script>
    <script>
 function changeapprovedstatus(id) {
        document.getElementById("plantid").value = id; //alert(id);
        $('#changeapprovedstatus').modal('show');

    }

        function opendelmodal(productcode) { //alert(productcode);
            document.getElementById("productcode").value = productcode;
            //  $("#vaModal").modal('show');
        }

        function delet() {
            var pid = document.getElementById("productcode").value; //alert(pid);
            $("#removeNotificationModal").modal('hide');
            $.ajax({
                type: 'post',
                url: '{{ url(' / deleteproduct ') }}',
                data: {

                    pid: pid,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) { //alert(data);

                    window.location.href = "{{ url('/product') }}"

                }
            });
        }

        function remove(id) {

            document.getElementById('interestedid').value = id;

            $("#exampleModal").modal('show');
        }




        function changeapprovedstatusyes() {
        var id = document.getElementById("plantid").value; //alert(id);
        $.ajax({
            type: 'post',
            url: '{{url(' / changeapproved ')}}',
            data: {
                plantid: id,
                '_token': '{{csrf_token()}}'
            },
            success: function(data) {
                $("#changeapprovedstatus").hide();
                window.location.href = "{{url('/zones')}}";
                $('#success').modal('show');
                setTimeout(function() {
                    $('#success').fadeOut();
                }, 20000);

            }
        });

    }

   
    </script>
