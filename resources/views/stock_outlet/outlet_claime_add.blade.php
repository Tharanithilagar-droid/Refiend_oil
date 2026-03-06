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
                            <h4 class="mb-sm-0" style="color:brown !important">ADD CLAIME</h4>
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
                                        <form action="save_outlet_claimes" name="frm-login" enctype="multipart/form-data"
                                            method="post" class="ltn__form-box contact-form-box">
                                            {{ csrf_field() }}
                                            <div class="row" style="padding: 15px;">
                                                  <div class="col-xxl-4 col-md-4">
                                                        <div>
                                                            <label for="placeholderInput" class="form-label">Distributor:</label>
                                                            <select name="distributor"  class="form-control" style="width: 60%;" required>
                                                              <option value="" class="form-control" >--- Select Distributor---</option>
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
                                                             <select onchange="Claims(this.value)" name="district" class="form-control" style="width: 60%;" required>
                                                                <option value="">--- Select District ---</option>
                                                            @foreach ($district as $res)
                                                                      <option value="{{ $res->district_name }}">{{ $res->district_name }}</option>
                                                             @endforeach
                                                        </select>
                                                           </div>
                                                       </div>


                                                         <div class="col-xxl-4 col-md-4">
                                                         <div>
                                                         <label class="form-label">Area:</label>
                                                         <select id="secondDropdown" onchange="Claims_beat(this.value)" class="form-control" name="area" style="width: 60%;" required>
                                                         <option value="">--- Select Area ---</option>
                                                           </select>
                                                           </div>
                                                           </div>
                                                           </div>

<!-- Beat Dropdown -->
<div class="row" style="padding: 15px;">
    <div class="col-xxl-4 col-md-4">
      <div>
                                                     <label class="form-label">Beat:</label>
                                                       <select id="secondDropdown2" class="form-control" name="beat_no" style="width: 60%;" required>
                                                       <option value="">--- Select Beat ---</option>
                                                          </select>
                                                       </div>
    </div>
             

                                                    
                                                    <br>
                                                       <br>
                                                   
                                                    
                                                
                                                
                                                <div class="col-xxl-4 col-md-4">
        
                                                    <div>
                                                        <label>Upload File:</label>
                                                <input type="file" class="form-control" name="document[]" id="document" multiple required>
                                                    </div>
                                                    @if ($errors->has('document'))
                                                    <div class="error" style="color:red;">{{ $errors->first('document') }}</div>
                                                    @endif
                                                </div>
                                                 <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label>Outlet Name:</label>
                                                     <input type="text" class="form-control" name="outlet_name" id="outlet_name" placeholder="Enter The Outlet Name" required>
                                                    </div>
                                                   
                                                </div> 
                                                <div class="row" style="padding: 15px;">
                                                <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label>Pending Bill Name:</label>
                                                     <input type="text" class="form-control" name="bill_name" id="bill_name" placeholder="Enter Pending Bill Name" required>
                                                    </div>
                                                   
                                                </div>
                                                 <div class="col-xxl-4 col-md-4">
                                                    <div>
                                                        <label>Date:</label>
                                                     <input type="date" class="form-control" name="date" id="date" placeholder="Enter Pending Bill Name" required>
                                                    </div>
                                                   
                                                </div>
                                                 <div class="col-xxl-4 col-md-4">
                                             <div>
                                         <label for="placeholderInput" class="form-label">Emp Type:</label>
                                    <select name="user_type" class="form-control" style="width: 60%;" required>
                                    <option value="">--- Select Emp Type ---</option>
                                   <option value="RSM">RSM</option>
                                   <option value="SR">SR</option>
                                      </select>
                                     </div>
                                     </div>
                                                
                                                  </div> 

                                                <div class="col-md-12" style="margin-left: 42%;margin-top:10%;">
                                                    <button type="submit" class="btn btn-success btn-lg"
                                                        style="padding: 10px 40px;">Save</button>
                                                </div>

                                        </form>
                                    </div>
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
<script>
 function Claims(value) {
        var secondDropdown = document.getElementById("secondDropdown");
        secondDropdown.innerHTML = '<option value="">--- Select Area---</option>'; // Reset dropdown

        if (!value) return; // Exit if no district is selected

        $.ajax({
            type: "POST",
            url: '{{url('/outlet_get_area')}}',
            data: {
                value: value,
                _token: "{{ csrf_token() }}" // CSRF token for security
            },
            success: function(response) {
                response.forEach(function(areas) {
                    var option = document.createElement("option");
                    option.value = areas.area; // Ensure correct field name
                    option.text = areas.area; // Display correct field
                    secondDropdown.appendChild(option);
                });
            },
            error: function() {
                alert("Error fetching areas. Please try again.");
            }
        });
    }
    
    function Claims_beat(value) {
        var secondDropdown2 = document.getElementById("secondDropdown2");
        secondDropdown2.innerHTML = '<option value="">--- Select Area---</option>'; // Reset dropdown

        if (!value) return; // Exit if no district is selected

        $.ajax({
            type: "POST",
            url: '{{url('/outlet_get_beat')}}',
            data: {
                value: value,
                _token: "{{ csrf_token() }}" // CSRF token for security
            },
            success: function(response) {
                response.forEach(function(beats) {
                    var option = document.createElement("option");
                    option.value = beats.beat_no; // Ensure correct field name
                    option.text = beats.beat_no; // Display correct field
                    secondDropdown2.appendChild(option);
                });
            },
            error: function() {
                alert("Error fetching beats. Please try again.");
            }
        });
    }
    </script>
