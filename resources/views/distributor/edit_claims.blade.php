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
                        <h4 class="mb-sm-0" style="color:brown !important">EDIT CLAIMS</h4>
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
                                    <form action="{{ url('update_claims') }}" name="frm-login" enctype="multipart/form-data" method="post" class="ltn__form-box contact-form-box" style="padding: 15px;">
                                        {{ csrf_field() }}
                                        <input type="hidden" name="id" value="{{$admin->id}}">

                                           <div class="row" style="padding: 15px;">
                                                 <div class="col-xxl-4 col-md-4">
                                                        <div>
                                                            <label for="placeholderInput" class="form-label">Distributor:</label>
                                                            <select name="distributor"  class="form-control" style="width: 60%;" >
                                                              <option value="{{ $admin->owner_name }}" class="form-control" >--- Select Distributor---</option>
                                                            @foreach ($data1 as $res)
                                                            <option value="{{ $res->owner_name }}" class="form-control">
                                                                   {{ $res->owner_name }}</option>
                                                               @endforeach
                                                          </select>
                                                        </div>
                                                 </div>

                                                
                                                
                                                        <div class="col-xxl-4 col-md-4">
                                                        <div>
                                                         <label class="form-label">District:</label>
                                                             <select onchange="Claims(this.value)" name="district" class="form-control" style="width: 60%;">
                                                                <option value="">--- Select District ---</option>
                                                            @foreach ($claims as $res)
                                                                      <option value="{{ $res->district_name }}">{{ $res->district_name }}</option>
                                                             @endforeach
                                                        </select>
                                                           </div>
                                                    </div>
                                                       <div class="col-xxl-4 col-md-4">
                                                         <div>
                                                         <label class="form-label">Area:</label>
                                                         <select id="secondDropdown" onchange="Claims_beat(this.value)" class="form-control" name="area" style="width: 60%;">
                                                         <option value="">--- Select Area ---</option>
                                                           </select>
                                                           </div>
                                                           </div>
                                                   
                                                   
                                               
                                                     <div class="row" style="padding: 15px;">
                                                      <div class="col-xxl-4 col-md-4">
        <div>
            <label class="form-label">Beat:</label>
            <select id="secondDropdown2" class="form-control" name="beat_no" style="width: 60%;">
                <option value="">--- Select Beat ---</option>
            </select>
        </div>
    </div>
                                                    
                                                    <br>
                                                       <br>
                                            
                                              <div class="col-xxl-4 col-md-4">
                                                <label  for="placeholderInput" class="form-label">Upload File:</label>
                                                <input type="file" class="form-control" name="document" id="document" value="{{$admin->document}}" >
                                            </div>
                                            @if ($errors->has('document'))
                                        <div class="error" style="color:red;">{{ $errors->first('document') }}</div>
                                        @endif
                                  <div class="col-xxl-4 col-md-4">
                                             <div>
                                         <label for="placeholderInput" class="form-label">Emp Type:</label>
                                    <select name="user_type" class="form-control" style="width: 60%;">
                                    <option value="">--- Select Emp Type ---</option>
                                   <option value="RSM">RSM</option>
                                   <option value="SR">SR</option>
                                      </select>
                                     </div>
                                     </div>
                                          <br>
                                       <br>
                                             <div class="col-xxl-4 col-md-4" style="margin-left: 42%;margin-top:10%;">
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

<script>
function Claims(value) {
    var areaDropdown = document.getElementById("secondDropdown");
    var beatDropdown = document.getElementById("secondDropdown2");

    // Reset both dropdowns
    areaDropdown.innerHTML = '<option value="">--- Select Area---</option>';
    beatDropdown.innerHTML = '<option value="">--- Select Beat---</option>';

    if (value) {
        $.ajax({
            type: 'POST',
            url: '{{ url("/get_claims") }}',
            data: {
                value: value,
                '_token': '{{ csrf_token() }}'
            },
            success: function (data) {
                if (data.length > 0) {
                    let options = '<option value="">--- Select Area ---</option>';
                    data.forEach(function (item) {
                        options += `<option value="${item.area}">${item.area}</option>`;
                    });
                    areaDropdown.innerHTML = options;
                } else {
                    areaDropdown.innerHTML = '<option value="">No Areas Found</option>';
                }
            }
        });
    }
}

function Claims_beat(value) {
    var beatDropdown = document.getElementById("secondDropdown2");

    // Reset Beat dropdown
    beatDropdown.innerHTML = '<option value="">--- Select Beat---</option>';

    if (value) {
        $.ajax({
            type: 'POST',
            url: '{{ url("/get_beat") }}',
            data: {
                value: value,
                '_token': '{{ csrf_token() }}'
            },
            success: function (data) {
                if (data.length > 0) {
                    let options = '<option value="">--- Select Beat ---</option>';
                    data.forEach(function (item) {
                        options += `<option value="${item.beat_no}">${item.beat_no}</option>`;
                    });
                    beatDropdown.innerHTML = options;
                } else {
                    beatDropdown.innerHTML = '<option value="">No Beats Found</option>';
                }
            }
        });
    }
}
</script>
