@extends('Common.Frontheader')
@section('content')
    
    <!-- row -->
    <div class="container-fluid" >
        <div class="row">

            <div class="col-md-3">
                <a href="login_details" >
                    <div class="card Expense overflow-hidden"  style="background-image: linear-gradient(to top, #f77062 0%, #fe5196 100%);">
                        <div class="card-body p-4 p-lg-3 p-xl-4 " >
                            <div class="students1 one d-flex align-items-center justify-content-between ">
                                <div class="content">
                                    
                                    <!-- <span class="mb-2 fs-14">Expense</span> -->
                                    <h4>RSM & SR
                                    Employees</h4>
                                </div>
                                <div>
                                    <div class="d-inline-block position-relative donut-chart-sale mb-3">
                                        <i class="fa-solid fa-user"  style="font-size: 52px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>



            <div class="col-md-3">
                <a href="owner_details" >
                    <div class="card Expense overflow-hidden"  style="background-image: linear-gradient( 135deg, #FEB692 10%, #EA5455 100%);">
                        <div class="card-body p-4 p-lg-3 p-xl-4 " >
                            <div class="students1 one d-flex align-items-center justify-content-between ">
                                <div class="content">
                                    <h2 class="mb-0">{{$distributor_count}}</h2>
                                    <!-- <span class="mb-2 fs-14">Expense</span> -->
                                    <h4>Distributor</h4>
                                </div>
                                <div>
                                    <div class="d-inline-block position-relative donut-chart-sale mb-3">
                                        <i class="fa-solid fa-people-group" style="font-size: 52px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="outlet_detail" >
                    <div class="card Expense overflow-hidden"  style="background-image: linear-gradient(-225deg, #77FFD2 0%, #6297DB 48%, #1EECFF 100%);">
                        <div class="card-body p-4 p-lg-3 p-xl-4 " >
                            <div class="students1 one d-flex align-items-center justify-content-between ">
                                <div class="content">
                                    <h2 class="mb-0">{{$outlet_count}}</h2>
                                    <!-- <span class="mb-2 fs-14">Expense</span> -->
                                    <h4>Outlet Onboard</h4>
                                </div>
                                <div>
                                    <div class="d-inline-block position-relative donut-chart-sale mb-3">
                                        <i class="fa-solid fa-people-group" style="font-size: 52px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="product">
                    <div class="card Expense overflow-hidden"  style="background-image: linear-gradient(-60deg, #ff5858 0%, #f09819 100%);">
                        <div class="card-body p-4 p-lg-3 p-xl-4 ">
                            <div class="students1 one d-flex align-items-center justify-content-between ">
                                <div class="content">
                                    <h2 class="mb-0">{{$product_count}}</h2>
                                    <!-- <span class="mb-2 fs-14">Expense</span> -->
                                    <h4>Product</h4>
                                </div>
                                <div>
                                    <div class="d-inline-block position-relative donut-chart-sale mb-3">
                                        <i class="fa-solid fa-store" style="font-size: 52px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-3">
                <a href="orderlist">
                    <div class="card Expense overflow-hidden"  style="background-image: linear-gradient(-225deg, #5D9FFF 0%, #B8DCFF 48%, #6BBBFF 100%);">
                        <div class="card-body p-4 p-lg-3 p-xl-4 ">
                            <div class="students1 one d-flex align-items-center justify-content-between ">
                                <div class="content">
                                    <h2 class="mb-0">{{$distributore_order_count}}</h2>
                                    <!-- <span class="mb-2 fs-14">Expense</span> -->
                                    <h4>Distributor Order</h4>
                                </div>
                                <div>
                                    <div class="d-inline-block position-relative donut-chart-sale mb-3">
                                        <ii class="fa-solid fa-file-invoice" style="font-size: 52px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

           <div class="col-md-3">
                <a href="stock_detail">
                    <div class="card Expense overflow-hidden" style="background-image: linear-gradient(-225deg, #5271C4 0%, #B19FFF 48%, #ECA1FE 100%);">
                        <div class="card-body p-4 p-lg-3 p-xl-4 ">
                            <div class="students1 one d-flex align-items-center justify-content-between ">
                                <div class="content">
                                    <h2 class="mb-0">{{$distributor_stok}}</h2>
                                    <!-- <span class="mb-2 fs-14">Expense</span> -->
                                    <h4>Distributor Stock</h4>
                                </div>
                                <div>
                                    <div class="d-inline-block position-relative donut-chart-sale mb-3">
                                        <i class="fa-solid fa-file-invoice" style="font-size: 52px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
                <div class="col-md-3">
                <a href="outlet_orderlist" >
                    <div class="card Expense overflow-hidden"  style="background-image: linear-gradient(to top, #f77062 0%, #fe5196 100%);">
                        <div class="card-body p-4 p-lg-3 p-xl-4 " >
                            <div class="students1 one d-flex align-items-center justify-content-between ">
                                <div class="content">
                                    
                                     <h2 class="mb-0">{{$outlet_stok}}</h2>
                                    <h4>Outlet Stock</h4>
                                </div>
                                <div>
                                    <div class="d-inline-block position-relative donut-chart-sale mb-3">
                                        <i class="fa-solid fa-user"  style="font-size: 52px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="team_manage" >
                    <div class="card Expense overflow-hidden"  style="background-image: linear-gradient(-225deg, #A445B2 0%, #D41872 52%, #FF0066 100%);">
                        <div class="card-body p-4 p-lg-3 p-xl-4 " >
                            <div class="students1 one d-flex align-items-center justify-content-between ">
                                <div class="content">
                                    <h2 class="mb-0">{{$meeting_count}}</h2>
                                    <!-- <span class="mb-2 fs-14">Expense</span> -->
                                    <h4>Team Manage</h4>
                                </div>
                                <div>
                                    <div class="d-inline-block position-relative donut-chart-sale mb-3">
                                        <i class="fa-solid fa-people-group" style="font-size: 52px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

 
            <!--<div class="col-md-3">-->
            <!--    <a href="target_assign">-->
            <!--        <div class="card Expense overflow-hidden">-->
            <!--            <div class="card-body p-4 p-lg-3 p-xl-4 ">-->
            <!--                <div class="students1 one d-flex align-items-center justify-content-between ">-->
            <!--                    <div class="content">-->
            <!--                        <h2 class="mb-0">0</h2>-->
                                    <!-- <span class="mb-2 fs-14">Expense</span> -->
            <!--                        <h5>Target Assign</h5>-->
            <!--                    </div>-->
            <!--                    <div>-->
            <!--                        <div class="d-inline-block position-relative donut-chart-sale mb-3">-->
            <!--                            <i class="fa-solid fa-user-xmark" style="font-size: 52px;"></i>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </a>-->
            <!--</div> -->
            {{-- <div class="col-md-3">
                <a href="payment_paid">
                    <div class="card Expense overflow-hidden">
                        <div class="card-body p-4 p-lg-3 p-xl-4 ">
                            <div class="students1 one d-flex align-items-center justify-content-between ">
                                <div class="content">
                                    <h2 class="mb-0">{{$payment}}</h2>
                                    <!-- <span class="mb-2 fs-14">Expense</span> -->
                                    <h5>Withdraw Paid Payment</h5>
                                </div>
                                <div>
                                    <div class="d-inline-block position-relative donut-chart-sale mb-3">
                                        <i class="fa-solid fa-credit-card" style="font-size: 52px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div> --}}
          

        </div>
        <!--**********************************
        Footer start
       ***********************************-->

        <!--**********************************
        Footer end
       ***********************************-->

    </div>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Add Person</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <label for="PersonName1" class="form-label d-block">Enter Name</label>
                    <input type="text" id="PersonName1" class="form-control w-100 mb-3" placeholder="Username">
                    <label for="PersonPosition1" class="form-label d-block">Enter Position</label>
                    <input type="text" id="PersonPosition1" class="form-control w-100" placeholder="Position">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary btn-sm">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /Modal -->

    <!--**********************************
                Content body end
            ***********************************-->

    <!--**********************************
               Support ticket button start
            ***********************************-->

    <!--**********************************
               Support ticket button end
            ***********************************-->
@endsection
