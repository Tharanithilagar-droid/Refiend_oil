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
                            <h4 class="mb-sm-0" style="color:brown !important">OWNER DETAILS</h4>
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

                <!--
                                        <a href="add_festivelimages"><button class="btn btn-success" style="float:right;    background-color: dimgray;
    border-color: dimgray;">ADD Festivel IMAGE</h4></button></a> -->
                <br>
                <br>
                <br>


                <!-- Table Start -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">


                                <?php
                                $sno = 0;
                                ?>
                                @foreach ($owner_detail as $data)
                                    <?php
                                    $sno += 1;
                                    ?>

                                     <div class="row" style="color: white; margin-left: 4%;">
                                         
    <div class="col-6">
        <table style="width: 100%; border-collapse: separate; border-spacing: 10px;">
            <h4>* Outlet Details</h2>
            <tr>
                <th style="text-align: left;">1. Outlet Name</th>
                <td> {{ $data->owner_name }}</td>
            </tr>
            <tr>
                <th style="text-align: left;">2. Owner Name</th>
                <td>{{ $data->owner_phone }}</td>
            </tr>
            <tr>
                <th style="text-align: left;">3. Phone No</th>
                <td>{{ $data->owner_whatsapp }}</td>
            </tr>
            <tr>
                <th style="text-align: left;">4. Alternative Phone No</th>
                <td>{{ $data->owner_email }}</td>
            </tr>
            <tr>
                <th style="text-align: left;">5. Email ID</th>
                <td>{{ $data->owner_door }}</td>
            </tr>
            
            </table>
            </div>
            <div class="col-6">
             <table style="width: 100%; border-collapse: separate; border-spacing: 10px;">
             <h4>* Outlet Address Details</h2>
             <tr>
                <th style="text-align: left;">1. Door No</th>
                <td>{{ $data->owner_street }}</td>
            </tr>
             <tr>
                <th style="text-align: left;">2. Street</th>
                <td>{{ $data->owner_village }}</td>
            </tr>
            <tr>
                <th style="text-align: left;">3. Village/Town</th>
                <td>{{ $data->owner_district }}</td>
            </tr>
             <tr>
                <th style="text-align: left;">4. District</th>
                <td>{{ $data->owner_state }}</td>
            </tr>
            <tr>
                <th style="text-align: left;">5. Distributor</th>
                <td>{{ $data->owner_state }}</td>
            </tr>
             <tr>
                <th style="text-align: left;">5. Location</th>
                <td>{{ $data->owner_state }}</td>
            </tr>
            <br>
            <!--<h4>* Outlet Address Details</h2>-->
            
            <!--<tr>-->
            <!--    <th style="text-align: left;">10. Aadhar Front Image</th>-->
            <!--    <td>-->
            <!--        <a href="upload/{{ $data->owner_aadhar_front_img }}">-->
            <!--            <img src="upload/{{ $data->owner_aadhar_front_img }}" alt="" width="200" height="200">-->
            <!--        </a>-->
            <!--    </td>-->
            <!--</tr>-->
            <!--<tr>-->
            <!--    <th style="text-align: left;">11. Aadhar Back Image</th>-->
            <!--    <td>-->
            <!--        <a href="upload/{{ $data->owner_aadhar_back_img }}">-->
            <!--            <img src="upload/{{ $data->owner_aadhar_back_img }}" alt="" width="200" height="200">-->
            <!--        </a>-->
            <!--    </td>-->
            <!--</tr>-->
            <!--<tr>-->
            <!--    <th style="text-align: left;">12. Pancard Front Image</th>-->
            <!--    <td>-->
            <!--        <a href="upload/{{ $data->owner_pancard_front_img }}">-->
            <!--            <img src="upload/{{ $data->owner_pancard_front_img }}" alt="" width="200" height="200">-->
            <!--        </a>-->
            <!--    </td>-->
            <!--</tr>-->
            <!--<tr>-->
            <!--    <th style="text-align: left;">13. Pancard Back Image</th>-->
            <!--    <td>-->
            <!--        <a href="upload/{{ $data->owner_pancard_back_img }}">-->
            <!--            <img src="upload/{{ $data->owner_pancard_back_img }}" alt="" width="200" height="200">-->
            <!--        </a>-->
            <!--    </td>-->
            <!--</tr>-->
           
        </table>
    </div>
</div>
                                    
                                    
                            </div>
                        </div>
                        @endforeach
                        </tbody>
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
</script>
