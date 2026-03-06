<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

use App\Models\Employees;
use App\Admin;
use App\Models\Forgot_otp;
use App\Models\Owners;
use App\Models\Salary_slips;
use App\Models\Partners;
use App\Models\Goodowns;
use App\Models\distributor_stock_repots;
use App\Models\Banks;
use App\Models\disributor_stockorder_pdfs;
use App\Models\Documents;
use App\Models\Currents;
use App\Models\product_order_values;
use App\Models\Esignaturs;
use App\Models\Photos;
use App\Models\Team_meetings;
use App\Models\Claims;
use App\Models\disributor_order_pdfs;
use App\Models\Oulet_claimes;
use App\Models\Infrastructures;
use App\Models\Beat_lists;
use App\Models\d_stockupdates;
use App\Models\outlet_product_stock_saves;
use App\Models\outlet_distributor_stock_photos;
use App\Models\outlet_distributor_stock_signatures;
use App\Models\rsm_notifications;
use App\Models\Sr_punchs;
use App\Models\So_employees;
use App\Models\Punchins;
use App\Models\Owner_details;
use App\Models\Outlet_details;
use App\Models\Districts;
use App\Models\Areas;
use App\Models\Outlet_banks;
use App\Models\Outlet_documents;
use App\Models\Outlet_esignatures;
use App\Models\Outlet_photos;
use App\Models\Assign_srtasks;
use App\Models\Leaves;
use App\Models\Products;
use App\Models\So_outlet_onboards;
use App\Models\Outlet_onbordmodels;
use App\Models\Outlet_onboard_photos;
use App\Models\Attandances;
use App\Models\product_order_saves;
use App\Models\stock_signatures;
use App\Models\product_order_photos;
use App\Models\product_stock_saves;
use App\Models\distributor_stock_photos;
use App\Models\distributor_stock_signatures;
use App\Models\Schemes;
use App\Models\Sr_meetings;
use App\Register;
use App\Models\rsm_targets;
use App\Models\Raise_issues;
use Carbon\Carbon;

// use App\Forgot_otp;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\customers_details;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use App\Communication as AppCommunication;
use PhpOffice\PhpSpreadsheet\Worksheet\AutoFit;
use App\Guarantee_detail as AppGuarantee_detail;

use function PHPUnit\Framework\returnSelf;

class ApiController extends Controller
{

 //Employees login 
 public function login(Request $request)
 {
    $get_id  = Str_split($request->emp_id);
    $merge_id = $get_id['0'].$get_id['1'];
    
    if($merge_id == "RS")
    {
         
        $login=Employees::where('emp_id',$request->emp_id)->where('password',$request->password)->first();
    }
    else
    {
      
        $login=So_employees::where('emp_id',$request->emp_id)->where('password',$request->password)->first();
    }

     if ($login != null) {
    $login = Employees::where('emp_id', $request->emp_id)
        ->where('password', $request->password)
        ->where('status', 0)
        ->first();

    if (!$login) {
        $login = So_employees::where('emp_id', $request->emp_id)
            ->where('password', $request->password)
            ->first();
    }

    if ($login) {
        $login->fcm_token = $request->fcm_token;
        $login->save();

        return response()->json(['status' => 200, 'data' => $login, 'message' => 'Login Successfully']);
    }
}

       return response()->json(['status' => 400, 'message' => 'Login failure']);

 
 }




//Forgot OTP...
public function forgot_otp(Request $request)
{
    $request->validate([
        'phone' => 'required',

    ]);
    $mobileno = $request->phone;
    $check_retail = Employees::where('phone', $mobileno)->first();
    if ($check_retail != null) {
        $check_otp = Forgot_otp::where('mobile', $request->mobileno)->first();
        if ($check_otp != null) {
            $check_otp = Forgot_otp::where('mobile', $request->mobileno)->delete();

            //Random Number...
            $otp = rand(1000, 9999);

            // return $otp;

            $add_otp = new Forgot_otp();
            $add_otp->mobile = $mobileno;
            $add_otp->otp = $otp;
            $add_otp->status = 0;
            $add_otp->save();
            // return "mhnn";

            $url = "https://login.ratsms.com/api/smsapi?key=6c341c7b2cd976aa7728be08a2f6bf6d&route=7&sender=MSIFHH&number=$mobileno&sms=Hi+HELPING+HUB%2C+Welcome+Food+delivery.+Use+code+$otp+To+Verify+your+Account.+Never+Share+This+code+with+any+one.+FOOD+DELIVERY&templateid=1707171215154226537";


            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);

            return response()->json(['success' => 200, 'data' => $otp, 'message' => 'Send Successfully']);
        } else {
            //Random Number...
            $otp = rand(1000, 9999);

            // return "kk";

            $add_otp = new Forgot_otp();
            $add_otp->mobile = $mobileno;
            $add_otp->otp = $otp;
            $add_otp->status = 0;
            $add_otp->save();


            $url = "https://login.ratsms.com/api/smsapi?key=6c341c7b2cd976aa7728be08a2f6bf6d&route=7&sender=MSIFHH&number=$mobileno&sms=Hi+HELPING+HUB%2C+Welcome+To+Mission+serve+international+foundation.+Use+code+$otp+To+Verify+your+Account.+Never+Share+This+code+with+any+one.+MSIFHH&templateid=1707171215154226537";

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);

            return response()->json(['success' => 200, 'data' => $otp, 'message' => 'Send Successfully']);
        }
    } else {
        return response()->json(['success' => 404, 'message' => 'Mobile number does not exist']);
    }
}

//Employee Change Password
public function customer_password_change(Request $request)
{
    $request->validate([
        'phone' => 'required',
        'password' => 'required',
    ]);
    $mobileno = $request->phone;
    $password = $request->password;
    $check_retail = Employees::where('phone', $mobileno)->first();
    if ($check_retail != null) {
        $check_retail = Employees::where('phone', $mobileno)->first();
        $check_retail->password = $password;
        $check_retail->save();
        return response()->json(['success' => 200, 'message' => 'Password changed Successfully']);
    } else {
        return response()->json(['success' => 404, 'message' => 'Mobile number does not exist']);
    }
}

//show employee_id the single id...
public function employee_id($id)
{
    $employees = Employees::find($id);
    if($employees)
    {
        return response()->json(['message'=>$employees],200);
    }
    else{
    return response()->json(['message'=>'No Register Found'],404);
    }
}


//update employee id... 
public function update(Request $request, $id)
{
    $request->validate([
        'name' =>'required',
        'email' =>'required',
        'phone' =>'required|numeric',
        'password' =>'required'
     
    ]);
    $employees= Employees::find($id);
    if($employees)
    {
    $employees->name = $request->name;
    $employees->email = $request->email;
    $employees->phone = $request->phone;
    $employees->password = $request->password;
    $employees->update();
    return response()->json(['success'=>200,'data'=>$employees,'massage'=>'updated successfully']);
}
else{
    return response()->json(['success'=>404,'data'=>$employees,'massage'=>'updated not found ']);
}

}


//distributor api


// owner details...............
public function register_distributor(Request $request)
{


    $file = rand(1000, 100000) . "-" . $_FILES['owner_aadhar_front_img']['name'];
    $file_loc = $_FILES['owner_aadhar_front_img']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);
 
   $file1 = rand(1000, 100000) . "-" . $_FILES['owner_aadhar_back_img']['name'];
   $file_loc1 = $_FILES['owner_aadhar_back_img']['tmp_name'];
   $folder1 = "upload/";
   $new_file_name1 = strtolower($file1);
   $final_file1 = str_replace(' ', '-', $new_file_name1);
 
   $file2 = rand(1000, 100000) . "-" . $_FILES['owner_pancard_front_img']['name'];
   $file_loc2 = $_FILES['owner_pancard_front_img']['tmp_name'];
   $folder2 = "upload/";
   $new_file_name2 = strtolower($file2);
   $final_file2 = str_replace(' ', '-', $new_file_name2);
 
   $file3 = rand(1000, 100000) . "-" . $_FILES['owner_pancard_back_img']['name'];
   $file_loc3 = $_FILES['owner_pancard_back_img']['tmp_name'];
   $folder3 = "upload/";
   $new_file_name3 = strtolower($file3);
   $final_file3 = str_replace(' ', '-', $new_file_name3);
   $owners = Owners::orderBy('id','desc')->first();
   if(isset($owners)){
    $id =  $owners['id'] + 1;
   }else{
    $id = 1;
   }
             
     $owners = new Owners();
     $owners->distributor_id = $id;
     $owners->emp_id = $request->emp_id;
     $owners->owner_name = $request->owner_name;
     $owners->owner_phone = $request->owner_phone;
     $owners->owner_whatsapp = $request->owner_whatsapp;
     $owners->owner_email = $request->owner_email;
     $owners->owner_door = $request->owner_door;
     $owners->owner_street = $request->owner_street;
     $owners->owner_village = $request->owner_village;
     $owners->owner_district = $request->owner_district;
     $owners->owner_state = $request->owner_state;
     $owners->owner_aadhar_front_img = $final_file;
     $owners->owner_aadhar_back_img = $final_file1;
     $owners->owner_pancard_front_img = $final_file2;
     $owners->owner_pancard_back_img = $final_file3;
     $owners->status = 0;
     move_uploaded_file($file_loc, $folder . $final_file);
     move_uploaded_file($file_loc1, $folder1 . $final_file1);
     move_uploaded_file($file_loc2, $folder2 . $final_file2);
     move_uploaded_file($file_loc3, $folder3 . $final_file3);
     $owners->save();


///partners details.......

$file = rand(1000, 100000) . "-" . $_FILES['partner_aadhar_front_img']['name'];
$file_loc = $_FILES['partner_aadhar_front_img']['tmp_name'];
$folder = "upload/";
$new_file_name = strtolower($file);
$final_file = str_replace(' ', '-', $new_file_name);

$file1 = rand(1000, 100000) . "-" . $_FILES['partner_aadhar_back_img']['name'];
$file_loc1 = $_FILES['partner_aadhar_back_img']['tmp_name'];
$folder1 = "upload/";
$new_file_name1 = strtolower($file1);
$final_file1 = str_replace(' ', '-', $new_file_name1);

$file2 = rand(1000, 100000) . "-" . $_FILES['partner_pancard_front_img']['name'];
$file_loc2 = $_FILES['partner_pancard_front_img']['tmp_name'];
$folder2 = "upload/";
$new_file_name2 = strtolower($file2);
$final_file2 = str_replace(' ', '-', $new_file_name2);

$file3 = rand(1000, 100000) . "-" . $_FILES['partner_pancard_back_img']['name'];
$file_loc3 = $_FILES['partner_pancard_back_img']['tmp_name'];
$folder3 = "upload/";
$new_file_name3 = strtolower($file3);
$final_file3 = str_replace(' ', '-', $new_file_name3);


 $partners = new Partners();
 $partners->distributor_id = $owners->id;
 $partners->emp_id = $request->emp_id;
 $partners->partner_name = $request->partner_name;
 $partners->partner_phone = $request->partner_phone;
 $partners->partner_whatsapp = $request->partner_whatsapp;
 $partners->partner_email = $request->partner_email;
 $partners->partner_door = $request->partner_door;
 $partners->partner_street = $request->partner_street;
 $partners->partner_village = $request->partner_village;
 $partners->partner_district = $request->partner_district;
 $partners->partner_state = $request->partner_state;
 $partners->partner_aadhar_front_img = $final_file;
 $partners->partner_aadhar_back_img = $final_file1;
 $partners->partner_pancard_front_img = $final_file2;
 $partners->partner_pancard_back_img = $final_file3;
 $partners->status = 0;
 move_uploaded_file($file_loc, $folder . $final_file);
 move_uploaded_file($file_loc1, $folder1 . $final_file1);
 move_uploaded_file($file_loc2, $folder2 . $final_file2);
 move_uploaded_file($file_loc3, $folder3 . $final_file3);
 $partners->save();



///goodowns details.......

$goodowns = new Goodowns();
$goodowns->distributor_id = $owners->id;
$goodowns->emp_id = $request->emp_id;
$goodowns->goodowns_name = $request->goodowns_name;
$goodowns->goodowns_phone = $request->goodowns_phone;
$goodowns->goodowns_building = $request->goodowns_building;
$goodowns->goodowns_door = $request->goodowns_door;
$goodowns->goodowns_street = $request->goodowns_street;
$goodowns->goodowns_village = $request->goodowns_village;
$goodowns->goodowns_district = $request->goodowns_district;
$goodowns->goodowns_state = $request->goodowns_state;
$goodowns->goodowns_location = $request->goodowns_location;
$goodowns->status = 0;
$goodowns->save();

///bank details.......

$banks = new Banks();
$banks->distributor_id = $owners->id;
$banks->emp_id = $request->emp_id;
$banks->banks_accountno = $request->banks_accountno;
$banks->account_type = $request->account_type;
$banks->banks_ifsccode = $request->banks_ifsccode;
$banks->bank_name = $request->bank_name;
$banks->branch_name = $request->branch_name;
$banks->status = 0;
$banks->save();

///Infrastructures details.......

     $infrastructures = new Infrastructures();
     $infrastructures->distributor_id = $owners->id;
     $infrastructures->emp_id = $request->emp_id;
     $infrastructures->district_name = $request->district_name;
     $infrastructures->area = $request->area;
     $infrastructures->beat =  $request->beat;
     $infrastructures->infrastructures_wheelers = $request->infrastructures_wheelers;
     $infrastructures->infrastructures_tricycle = $request->infrastructures_tricycle;
     $infrastructures->infrastructures_officeworker = $request->infrastructures_officeworker;
     $infrastructures->infrastructures_salesman = $request->infrastructures_salesman;
     $infrastructures->infrastructures_routes = $request->infrastructures_routes;
     $infrastructures->infrastructures_serviced = $request->infrastructures_serviced;
     $infrastructures->infrastructures_modern = $request->infrastructures_modern;
     $infrastructures->status = 0;
     $infrastructures->save();
    //  return response()->json(['success'=>200,'massage'=>'The following beats are already assigned to another distributor']);


///Documents details.......

$file = rand(1000, 100000) . "-" . $_FILES['documents_gst_image']['name'];
$file_loc = $_FILES['documents_gst_image']['tmp_name'];
$folder = "upload/";
$new_file_name = strtolower($file);
$final_file = str_replace(' ', '-', $new_file_name);

$file1 = rand(1000, 100000) . "-" . $_FILES['documents_name_image']['name'];
$file_loc1 = $_FILES['documents_name_image']['tmp_name'];
$folder1 = "upload/";
$new_file_name1 = strtolower($file1);
$final_file1 = str_replace(' ', '-', $new_file_name1);

$documents = new Documents();
$documents->distributor_id = $owners->id;
$documents->emp_id = $request->emp_id;
$documents->documents_date = $request->documents_date;
$documents->documents_gst = $request->documents_gst;
$documents->documents_gst_image = $final_file;
$documents->documents_name = $request->documents_name;
$documents->documents_name_image= $final_file1;
$documents->status = 0;
move_uploaded_file($file_loc, $folder . $final_file);
move_uploaded_file($file_loc1, $folder1 . $final_file1);
$documents->save();



///Currents details.......

$currents = new Currents();
$currents->distributor_id = $owners->id;
$currents->emp_id = $request->emp_id;
$currents->currents_company = $request->currents_company;
$currents->currents_product = $request->currents_product;
$currents->currents_market = $request->currents_market;
$currents->currents_rds_market = $request->currents_rds_market;
$currents->currents_turnover = $request->currents_turnover;
$currents->status = 0;
$currents->save();

///Esignaturs details....... 


$file = rand(1000, 100000) . "-" . $_FILES['esignatures_1']['name'];
$file_loc = $_FILES['esignatures_1']['tmp_name'];
$folder = "upload/";
$new_file_name = strtolower($file);
$final_file = str_replace(' ', '-', $new_file_name);



$esignaturs = new Esignaturs();
$esignaturs->emp_id = $request->emp_id;
$esignaturs->distributor_id = $owners->id;
$esignaturs->esignatures_1 = $final_file;
$esignaturs->person_1 = $request->person_1;

$esignaturs->status = 0;
move_uploaded_file($file_loc, $folder . $final_file);

$esignaturs->save();
///Photos details.......


$file = rand(1000, 100000) . "-" . $_FILES['photos_gst_board1']['name'];
$file_loc = $_FILES['photos_gst_board1']['tmp_name'];
$folder = "upload/";
$new_file_name = strtolower($file);
$final_file = str_replace(' ', '-', $new_file_name);

$file1 = rand(1000, 100000) . "-" . $_FILES['photos_gst_board2']['name'];
$file_loc1 = $_FILES['photos_gst_board2']['tmp_name'];
$folder1 = "upload/";
$new_file_name1 = strtolower($file1);
$final_file1 = str_replace(' ', '-', $new_file_name1);

$file3 = rand(1000, 100000) . "-" . $_FILES['photos_outlet_photos1']['name'];
$file_loc3 = $_FILES['photos_outlet_photos1']['tmp_name'];
$folder3 = "upload/";
$new_file_name3 = strtolower($file3);
$final_file3 = str_replace(' ', '-', $new_file_name3);

$file4 = rand(1000, 100000) . "-" . $_FILES['photos_outlet_photos2']['name'];
$file_loc4 = $_FILES['photos_outlet_photos2']['tmp_name'];
$folder4 = "upload/";
$new_file_name4 = strtolower($file4);
$final_file4 = str_replace(' ', '-', $new_file_name4);

$file5 = rand(1000, 100000) . "-" . $_FILES['photos_outlet_photos3']['name'];
$file_loc5 = $_FILES['photos_outlet_photos3']['tmp_name'];
$folder5 = "upload/";
$new_file_name5 = strtolower($file3);
$final_file5 = str_replace(' ', '-', $new_file_name5);

$file6 = rand(1000, 100000) . "-" . $_FILES['photos_outlet_photos4']['name'];
$file_loc6 = $_FILES['photos_outlet_photos4']['tmp_name'];
$folder6 = "upload/";
$new_file_name6 = strtolower($file6);
$final_file6 = str_replace(' ', '-', $new_file_name6);


$photos = new Photos();
$photos->distributor_id = $owners->id;
$photos->emp_id = $request->emp_id;
$photos->photos_gst_board1 = $final_file;
$photos->photos_gst_board2 = $final_file;
$photos->photos_outlet_photos1 = $final_file3;
$photos->photos_outlet_photos2 = $final_file4;
$photos->photos_outlet_photos3 = $final_file5;
$photos->photos_outlet_photos4 = $final_file6;
$photos->status = 0;
move_uploaded_file($file_loc, $folder . $final_file);
move_uploaded_file($file_loc1, $folder1 . $final_file1);
move_uploaded_file($file_loc2, $folder2 . $final_file2);
move_uploaded_file($file_loc3, $folder3 . $final_file3);
move_uploaded_file($file_loc4, $folder4 . $final_file4);
move_uploaded_file($file_loc5, $folder5 . $final_file5);
move_uploaded_file($file_loc6, $folder6 . $final_file6);
$photos->save();

return response()->json(['success'=>200,'data'=>$owners,$partners,$goodowns,$banks,$infrastructures,$documents,$currents,$esignaturs,$photos,'massage'=>'register successfully']);

}


// public function product(Request $request)
//       {
                      
//               $products = new Products();

//               $file = rand(1000, 100000) . "-" . $_FILES['photos_gst_board']['name'];
//               $file_loc = $_FILES['photos_gst_board']['tmp_name'];
//               $folder = "upload/";
//               $new_file_name = strtolower($file);
//               $final_file = str_replace(' ', '-', $new_file_name);
//               $products->product_name = $request->product_name;
//             //   $products->product_image = $request->product_image;
//               $products->packing = $request->packing;
//               $products->box = $request->box;
//               $products->price = $request->price;   
//               $products->remark = $request->remark;    
//               $products->product_image = $final_file;      
//               $products->status = 0;
//               move_uploaded_file($file_loc, $folder . $final_file);
//               $products->save();
//               return response()->json(['success'=>200,'data'=>$products,'massage'=>'register successfully']);
            
//       }


 public  function view_distibuterlist(Request $request)
        {
           $data = DB::table('owners')
    ->leftJoin('partners', 'owners.distributor_id', '=', 'partners.distributor_id')
    ->leftJoin('goodowns', 'owners.distributor_id', '=', 'goodowns.distributor_id')
    ->leftJoin('banks', 'owners.distributor_id', '=', 'banks.distributor_id')
    ->leftJoin('infrastructures', 'owners.distributor_id', '=', 'infrastructures.distributor_id')
    ->leftJoin('documents', 'owners.distributor_id', '=', 'documents.distributor_id')
    ->leftJoin('currents', 'owners.distributor_id', '=', 'currents.distributor_id')
    ->leftJoin('esignaturs', 'owners.distributor_id', '=', 'esignaturs.distributor_id')
    ->leftJoin('photos', 'owners.distributor_id', '=', 'photos.distributor_id')
    ->where('owners.status', 0)
    ->where('owners.distributor_id', $request->distributor_id)
    ->select(
        'owners.*', 
        'partners.*', 
        'goodowns.*', 
        'banks.*', 
        'infrastructures.*', 
        'documents.*', 
        'currents.*', 
        'esignaturs.*', 
        'photos.*'
    )
    ->first();
  return response()->json(['success' => 200,'data'=>$data,'message' => 'View owner']);
 }




public  function distributor_detail(Request $request)
{

    $d_stockupdates = new d_stockupdates();
    $d_stockupdates->owner_name = $request->owner_name;
    $d_stockupdates->area = $request->area;
    $d_stockupdates->beat = $request->beat;
    $d_stockupdates->district = $request->district;
    $d_stockupdates->status = 0;
    $d_stockupdates->save();
    return response()->json(['success' => 200,'data'=>$d_stockupdates, 'message' => 'add Success']);

}

//outlet-distributor api

public function register_outlet_distributor(Request $request)
{


   $file = rand(1000, 100000) . "-" . $_FILES['aadhar_front_img']['name'];
   $file_loc = $_FILES['aadhar_front_img']['tmp_name'];
   $folder = "upload/";
   $new_file_name = strtolower($file);
   $final_file = str_replace(' ', '-', $new_file_name);
 
   $file1 = rand(1000, 100000) . "-" . $_FILES['aadhar_back_img']['name'];
   $file_loc1 = $_FILES['aadhar_back_img']['tmp_name'];
   $folder1 = "upload/";
   $new_file_name1 = strtolower($file1);
   $final_file1 = str_replace(' ', '-', $new_file_name1);
 
   $file2 = rand(1000, 100000) . "-" . $_FILES['pancard_front_img']['name'];
   $file_loc2 = $_FILES['pancard_front_img']['tmp_name'];
   $folder2 = "upload/";
   $new_file_name2 = strtolower($file2);
   $final_file2 = str_replace(' ', '-', $new_file_name2);
 
   $file3 = rand(1000, 100000) . "-" . $_FILES['pancard_back_img']['name'];
   $file_loc3 = $_FILES['pancard_back_img']['tmp_name'];
   $folder3 = "upload/";
   $new_file_name3 = strtolower($file3);
   $final_file3 = str_replace(' ', '-', $new_file_name3);
   $owner_details_data = Owner_details::orderBy('id','desc')->first();
   if(isset($owner_details_data)){
    $id =  $owner_details_data['id'] + 1;
   }else{
    $id = 1;
   }
     $owner_details = new Owner_details();
     $owner_details->outlet_id = $id;
     $owner_details->name = $request->name;
     $owner_details->phone = $request->phone;
     $owner_details->whatsapp_no = $request->whatsapp_no;
     $owner_details->email = $request->email;
     $owner_details->door_no = $request->door_no;
     $owner_details->street = $request->street;
     $owner_details->village = $request->village;
     $owner_details->district = $request->district;
     $owner_details->state = $request->state;
     $owner_details->aadhar_front_img = $final_file;
     $owner_details->aadhar_back_img = $final_file1;
     $owner_details->pancard_front_img = $final_file2;
     $owner_details->pancard_back_img = $final_file3;
     $owner_details->status = 0;
     move_uploaded_file($file_loc, $folder . $final_file);
     move_uploaded_file($file_loc1, $folder1 . $final_file1);
     move_uploaded_file($file_loc2, $folder2 . $final_file2);
     move_uploaded_file($file_loc3, $folder3 . $final_file3);
     $owner_details->save();

///outlet details.......

$outlet_details = new  Outlet_details();
$outlet_details->outlet_id = $owner_details->id;
$outlet_details->outlet_shop_type = $request->outlet_shop_type;
$outlet_details->targeted_shop = $request->targeted_shop;
$outlet_details->outlet_name = $request->outlet_name;
$outlet_details->outlet_phone = $request->outlet_phone;
$outlet_details->outlet_building = $request->outlet_building;
$outlet_details->outlet_door_no = $request->outlet_door_no;
$outlet_details->outlet_street = $request->outlet_street;
$outlet_details->outlet_village = $request->outlet_village;
$outlet_details->outlet_district = $request->outlet_district;
$outlet_details->outlet_state = $request->outlet_state;
$outlet_details->outlet_location = $request->outlet_location;
$outlet_details->status = 0;
$outlet_details->save();

///bank details.......

$outlet_banks = new Outlet_banks();
$outlet_banks->outlet_id = $owner_details->id;
$outlet_banks->outlet_accound_no = $request->outlet_accound_no;
$outlet_banks->outlet_ifsc = $request->outlet_ifsc;
$outlet_banks->type = $request->type;
$outlet_banks->branch = $request->branch;
$outlet_banks->status = 0;
$outlet_banks->save();

///Documents details.......

$file = rand(1000, 100000) . "-" . $_FILES['image']['name'];
$file_loc = $_FILES['image']['tmp_name'];
$folder = "upload/";
$new_file_name = strtolower($file);
$final_file = str_replace(' ', '-', $new_file_name);

$file1 = rand(1000, 100000) . "-" . $_FILES['image_1']['name'];
$file_loc1 = $_FILES['image_1']['tmp_name'];
$folder1 = "upload/";
$new_file_name1 = strtolower($file1);
$final_file1 = str_replace(' ', '-', $new_file_name1);

$outlet_documents = new  Outlet_documents();
$outlet_documents->outlet_id = $owner_details->id;
$outlet_documents->date = $request->date;
$outlet_documents->gst_no = $request->gst_no;
$outlet_documents->image = $final_file;
$outlet_documents->document_name = $request->document_name;
$outlet_documents->image_1= $final_file1;
$outlet_documents->status = 0;
move_uploaded_file($file_loc, $folder . $final_file);
move_uploaded_file($file_loc1, $folder1 . $final_file1);
$outlet_documents->save();

///Esignaturs details.......

$file = rand(1000, 100000) . "-" . $_FILES['signature']['name'];
$file_loc = $_FILES['signature']['tmp_name'];
$folder = "upload/";
$new_file_name = strtolower($file);
$final_file = str_replace(' ', '-', $new_file_name);

$outlet_esignatures = new Outlet_esignatures();
$outlet_esignatures->outlet_id = $owner_details->id;
$outlet_esignatures->outlet_person = $request->outlet_person;
$outlet_esignatures->signature = $final_file1;

$outlet_esignatures->status = 0;
move_uploaded_file($file_loc, $folder . $final_file);
$outlet_esignatures->save();


///Photos details.......


$file = rand(1000, 100000) . "-" . $_FILES['gst_board']['name'];
$file_loc = $_FILES['gst_board']['tmp_name'];
$folder = "upload/";
$new_file_name = strtolower($file);
$final_file = str_replace(' ', '-', $new_file_name);

$file1 = rand(1000, 100000) . "-" . $_FILES['outlet_photos']['name'];
$file_loc1 = $_FILES['outlet_photos']['tmp_name'];
$folder1 = "upload/";
$new_file_name1 = strtolower($file1);
$final_file1 = str_replace(' ', '-', $new_file_name1);


$outlet_photos = new Outlet_photos();
$outlet_photos->outlet_id = $owner_details->id;
$outlet_photos->gst_board = $final_file;
$outlet_photos->outlet_photos = $final_file1;
$outlet_photos->status = 0;
move_uploaded_file($file_loc, $folder . $final_file);
move_uploaded_file($file_loc1, $folder1 . $final_file1);
$outlet_photos->save();

return response()->json(['success'=>200,'data'=>$owner_details,$outlet_banks,$outlet_documents,$outlet_esignatures,$outlet_photos,'massage'=>'register successfully']);

}

public  function beat_list(Request $request)
{
    $beat_lists = Beat_lists::where('district_name',$request->district_name)->where('area',$request->area)->where('status', 0)->get();
    return response()->json(['success' => 200,'data'=>$beat_lists, 'message' => 'View Beat']);

}

public  function punchin(Request $request)
{
    $get_id  = Str_split($request->emp_id);
    $merge_id = $get_id['0'].$get_id['1'];
    
    if($merge_id == "RS")
    {
        $punchins = new Punchins();
          $userType = "RSM";
    }
    else
    {
        $punchins = new Sr_punchs();
           $userType = "SR";
    }

    
    $file = rand(1000, 100000) . "-" . $_FILES['photo']['name'];
    $file_loc = $_FILES['photo']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

    $punchins->punch_in_time = $request->punch_in_time;
    $punchins->emp_id = $request->emp_id;
    $punchins->district_name = $request->district_name;
    $punchins->area = $request->area;
    $punchins->location = $request->location;
    $punchins->beat = $request->beat;
    $punchins->photo = $final_file;
    $punchins->user_type = $userType;
    $punchins->status = 0;
    move_uploaded_file($file_loc, $folder . $final_file);
    $punchins->save();

    return response()->json(['success' => 200,'data'=>$punchins, 'message' => 'Punch-in successful']);

}

public function punch_out(Request $request)
{
    $get_id = str_split($request->emp_id);
    $merge_id = $get_id[0] . $get_id[1];

    if ($merge_id == "RS") {
        $punchins = Punchins::where('emp_id', $request->emp_id)
            ->whereNull('punch_out_time') // Ensure it's an active punch-in
            ->orderBy('id', 'desc') // Get the latest entry
            ->first();
        $userType = "RSM";
    } else {
        $punchins = Sr_punchs::where('emp_id', $request->emp_id)
            ->whereNull('punch_out_time')
            ->orderBy('id', 'desc')
            ->first();
        $userType = "SR";
    }

    // If no active punch-in is found, return an error
    if (!$punchins) {
        return response()->json([
            'success' => false,
            'message' => 'No active punch-in found for this employee.'
        ]);
    }

    // Update punch-out time
    $punchins->punch_out_time = $request->punch_out_time ?? now(); // Use current time if not provided
    $punchins->user_type = $userType;
    $punchins->status = 0; // Mark as completed
    $punchins->save();

    return response()->json([
        'success' => 200,
        'data' => $punchins,
        'message' => 'Punch-out successful'
    ]);
}


public  function active_distributor(Request $request)
{
    
    $owners = Owners::where('status', 0)->get();
    $distributor_count=Owners::where('status',0)->count();
    $owners_data = [];
    foreach ($owners as $owner) {
        $owners_data[] = [
            'distributor_id'=> $owner->distributor_id,
            'owner_name'    => $owner->owner_name,
            'owner_door'    => $owner->owner_door,
            'owner_street'  => $owner->owner_street,
            'owner_village' => $owner->owner_village,
            'owner_district'=> $owner->owner_district,
            'owner_state'   => $owner->owner_state,
        ];
    }

    return response()->json(['success' => 200,'total' => $distributor_count,'data'=>$owners_data,'message' => 'View Distributor']);

}





//SR task assign 

public function assign_sr_task(Request $request)
{
    $assign_srtasks = new Assign_srtasks();
    $assign_srtasks->distributor_id = $request->distributor_id;
    $assign_srtasks->emp_id = $request->emp_id;
    $assign_srtasks->date = $request->date;
    $assign_srtasks->district = $request->district;
    $assign_srtasks->area = $request->area;
    $assign_srtasks->beat_no = $request->beat_no;
    $assign_srtasks->distributor = $request->distributor;
    $assign_srtasks->target_outlet = $request->target_outlet;
    $assign_srtasks->status = 0;
    $assign_srtasks->save();

    $assign_srtask = So_employees::where('emp_id', $request->emp_id)->first();

    if ($assign_srtask) { 
        $assign_srtask->assign_task = "Assigned";
        $assign_srtask->status = 0;
        $assign_srtask->save();
    }

    return response()->json([
        'success' => 200,
        'data' => $assign_srtasks,
        'message' => 'Add SR Task Successfully'
    ]);
}


public  function beat_no_list(Request $request)
{
    $assigns = Attandances::where('status', 0)->get();
    return response()->json(['success' => 200,'data'=>$assigns,'message' => 'View Beat List']);
}

//assign sr distributor

public function distributor_list(Request $request)
{
    // Fetch owners with status 0
    $owners = Owners::where('status', 0)->get();
    
    // Fetch infrastructures and create an associative array [distributor_id => [beat, area]]
    $beats = Infrastructures::where('status', 0)
                ->select('distributor_id', 'beat', 'area','district_name') // Select multiple fields
                ->get()
                ->keyBy('distributor_id'); // Convert to an associative array

    $distributor_data = [];

    foreach ($owners as $owner) {
        $distributor_data[] = [
            'distributor_id' => $owner->distributor_id,
            'owner_name'     => $owner->owner_name,
            'beat'           => $beats[$owner->distributor_id]->beat ?? null, // Fetch beat properly
            'area'           => $beats[$owner->distributor_id]->area ?? null, // Fetch area properly
            'district_name'  => $beats[$owner->distributor_id]->area ?? null, // Fetch area properly

        ];
    }

    return response()->json([
        'success' => 200,
        'data'    => $distributor_data,
        'message' => 'View Distributor List'
    ]);
}




//edit Sr task assign

public function sr_employees_idget(Request $request)
{
    

    $sr_employee_idget = Assign_srtasks::where('emp_id', $request->emp_id)->where('date', $request->date)->where('status', 0)->first();

    if (!$sr_employee_idget) {
        return response()->json([
            'success' => 200,
            'data' => [],
            'message' => 'No SR IDget'
        ], 200);
    }

    return response()->json([
        'success' => 200,
        'data' => $sr_employee_idget,
        'message' => 'SR Task IDget successfully'
    ]);
}


public function update_sr_employee_task(Request $request)
    {
     

        $edit_sr_employee_task = Assign_srtasks::where('emp_id', $request->emp_id)->where('date', $request->date)->first();
        $edit_sr_employee_task->emp_id = $request->emp_id;
        $edit_sr_employee_task->district = $request->district;
        $edit_sr_employee_task->area = $request->area;
        $edit_sr_employee_task->beat_no = $request->beat_no;
        $edit_sr_employee_task->distributor = $request->distributor;
        $edit_sr_employee_task->target_outlet = $request->target_outlet;
        $edit_sr_employee_task->status = 0;
        $edit_sr_employee_task->save();
        return response()->json(['success' => 200,'data'=>$edit_sr_employee_task,'message' => 'SR Task Updated Successfully ']);
         
    }
    
    //delete sr assign 
    
public function delete_sr_employee_task(Request $request){
      $delete_sr_employee =  Assign_srtasks::where('emp_id', $request->emp_id)->where('date', $request->date)->first();
       $delete_sr_employee->status = 1;
        $delete_sr_employee->save();
        
        $assign_srtask = So_employees::where('emp_id', $request->emp_id)->first();
    if ($assign_srtask) { 
        $assign_srtask->assign_task = "Not_assigned";
        $assign_srtask->status = 0;
        $assign_srtask->save();
    }
      return response()->json(['success' => 200,'message' => 'SR Task Delete Successfully ']);
  
}

//product list api
public function product_list(Request $request)
{
// return $request->category;
    // Fetch products based on category and status
    $products = Products::where('category', $request->category)
                        ->where('status', 0)
                        ->get();

    // Prepare the response data
    $final = [
        "id"            => 1, // Static ID - adjust as needed
        "category_name" => $request->category,
        "status"        => 0,
        "products"      => [] // Initialize empty product array
    ];

    // Loop through products and add to the 'products' array
    foreach ($products as $res) {
        $final["products"][] = [
            'id'           => $res->id,
            'product_name' => $res->product_name,
            'product_id'   => $res->product_id,
            'product_image' => $res->product_image,
            'packing'   => $res->packing,
            'box' => $res->box,
            'price'   => $res->price,
        ];
    }


    return response()->json([
        'success' => 200,
        'data'    => $final,
        'message' => 'View Product List'
    ]);
}

public function distributor_conform_pdf_idget(Request $request)
{
    if($request->user_type == "RSM"){
        $distributor_conform_pdf_idget = disributor_order_pdfs::where('id', $request->id)->where('distributor_id', $request->distributor_id)->where('status', 0)->first();

    }else{
       $distributor_conform_pdf_idget = disributor_order_pdfs::where('id', $request->id)->where('outletdistributor_id', $request->outletdistributor_id)->where('status', 0)->first();

    }


    if (!$distributor_conform_pdf_idget) {
        return response()->json([
            'success' => 200,
            'data' => [],
            'message' => 'No SR IDget'
        ], 200);
    }

    return response()->json([
        'success' => 200,
        'data' => $distributor_conform_pdf_idget,
        'message' => 'Confirmation'
    ]);
}
public function distributor_order_signature_idget(Request $request)
{
    

    $distributor_order_signature_idget = distributor_stock_signatures::where('id', $request->id)->where('distributor_id', $request->distributor_id)->where('status', 0)->first();

    if (!$distributor_order_signature_idget) {
        return response()->json([
            'success' => 200,
            'data' => [],
            'message' => 'No SR IDget'
        ], 200);
    }

    return response()->json([
        'success' => 200,
        'data' => $distributor_order_signature_idget,
        'message' => 'SR Task IDget successfully'
    ]);
}
public function distributor_conform_order_idget(Request $request)
{
    
if($rwquest->user_type =="RSM"){
        $distributor_conform_order_idget = product_order_values::where('id', $request->id)->where('distributor_id', $request->distributor_id)->where('status', 0)->first();

}else{
        $distributor_conform_order_idget = product_order_values::where('outletdistributor_id', $request->outletdistributor_id)->where('distributor_id', $request->distributor_id)->where('status', 0)->first();

}

    if (!$distributor_conform_order_idget) {
        return response()->json([
            'success' => 200,
            'data' => [],
            'message' => 'No SR IDget'
        ], 200);
    }

    return response()->json([
        'success' => 200,
        'data' => $distributor_conform_order_idget,
        'message' => 'SR Task IDget successfully'
    ]);
}

public function distributor_order_updating_idget(Request $request)
{
    

    $distributor_order_updating_idget = product_order_saves::where('id', $request->id)->where('distributor_id', $request->distributor_id)->where('status', 0)->first();

    if (!$distributor_order_updating_idget) {
        return response()->json([
            'success' => 200,
            'data' => [],
            'message' => 'No SR IDget'
        ], 200);
    }

    return response()->json([
        'success' => 200,
        'data' => $distributor_order_updating_idget,
        'message' => 'SR Task IDget successfully'
    ]);
}

public function distributor_order_updating(Request $request)
{
    try {
        // Validate request data
        $request->validate([
            'distributor_id' => 'required|integer',
            'emp_id' => 'required|string',
            'data' => 'required|array|min:1',
            'data.*.id' => 'required|integer', // Ensure product_id is a string
            'data.*.ptd' => 'required|integer',
            'data.*.qty_box' => 'required|integer',
            'data.*.qty_piece' => 'required|integer'
        ]);

        $orderData = collect($request->data);

        $orderData->each(function ($data) use ($request) {
            // Fetch product details from 'products' table
            $product = DB::table('products')
                ->where('id', $data['id']) // Ensure 'product_id' matches your DB column
                ->select('product_name', 'packing')
                ->first();

            // Prepare data for update/insert
            $orderDetails = [
                'ptd_box' => $data['ptd'],
                'qty_box' => $data['qty_box'],
                'qty_pieces' => $data['qty_piece'],
                'distributor_id' => $request->distributor_id,
                'total_value' => $data['ptd'] * $data['qty_box'], // Ensure correct calculation
                'emp_id' => $request->emp_id,
                'product_name' => optional($product)->product_name ?? $data['product_name'],
                'packing' => optional($product)->packing ?? $data['packing'],
                'status' => 0,
                'updated_at' => now()
            ];

            // Update or insert the record
            product_order_saves::updateOrCreate(
                [
                    'distributor_id' => $request->distributor_id,
                    'id' => $data['id'], // Ensure correct product identifier
                    'emp_id' => $request->emp_id
                ],
                $orderDetails
            );
        });

        return response()->json([
            'success' => 200,
            'data' => $orderData,
            'message' => 'Orders updated successfully'
        ]);
    } catch (\Exception $e) {
        Log::error('Error in distributor_order_updating: ' . $e->getMessage());

        return response()->json([
            'success' => 500,
            'message' => 'Something went wrong: ' . $e->getMessage()
        ], 500);
    }
}


public function distributor_conform_pdf(Request $request)
{
  if($request->user_type = "RSM"){
        $file = rand(1000, 100000) . "-" . $_FILES['product_pdf']['name'];
    $file_loc = $_FILES['product_pdf']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

        $conform_order = new disributor_order_pdfs();
         $conform_order->order_id = $request->order_id;
        $conform_order->distributor_id = $request->distributor_id;
        $conform_order->emp_id = $request->emp_id;
        $conform_order->user_type = $request->user_type;
        $conform_order->product_pdf = $final_file;
        $conform_order->status = 0;
        move_uploaded_file($file_loc, $folder . $final_file);
        $conform_order->save();
 
        return response()->json([
            'success' => 200,
            'data' => $conform_order,
            'message' => 'Distributor Confirm Order successfully'
        ]);
  }else{
        $file = rand(1000, 100000) . "-" . $_FILES['product_pdf']['name'];
    $file_loc = $_FILES['product_pdf']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

        $conform_order = new disributor_order_pdfs();
        $conform_order->order_id = $request->order_id;
        $conform_order->distributor_id = $request->distributor_id;
        $conform_order->emp_id = $request->emp_id;
        $conform_order->user_type = $request->user_type;
        $conform_order->product_pdf = $final_file;
        $conform_order->status = 0;
        move_uploaded_file($file_loc, $folder . $final_file);
        $conform_order->save();
 
        return response()->json([
            'success' => 200,
            'data' => $conform_order,
            'message' => 'Distributor Confirm Order successfully'
        ]);
  }

  
}

public function distributor_stockorder_pdf(Request $request)
{
    $file = rand(1000, 100000) . "-" . $_FILES['product_pdf']['name'];
    $file_loc = $_FILES['product_pdf']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

        $conform_order = new disributor_stockorder_pdfs();
        $conform_order->order_id = $request->order_id;
        $conform_order->distributor_id = $request->distributor_id;
        $conform_order->emp_id = $request->emp_id;
        $conform_order->product_pdf = $final_file;
        $conform_order->status = 0;
        move_uploaded_file($file_loc, $folder . $final_file);
        $conform_order->save();
 
        return response()->json([
            'success' => 200,
            'data' => $conform_order,
            'message' => 'Distributor Confirm Stock Order successfully'
        ]);

  
}
public function distributor_conform_order(Request $request)
{
   

        $conform_order = new product_order_values();
        $conform_order->distributor_id = $request->distributor_id;
        $conform_order->order_id = $request->order_id;
        $conform_order->emp_id = $request->emp_id;
        $conform_order->total_product_amount = $request->total_product_amount;
        $conform_order->user_type = $request->user_type;
        $conform_order->status = 0;
        $conform_order->save();
 
        return response()->json([
            'success' => 200,
            'data' => $conform_order,
            'message' => 'Distributor Confirm Order successfully'
        ]);

  
}

public function distributor_stockconform_order(Request $request)
{
   

        $conform_order = new product_order_values();
        $conform_order->distributor_id = $request->distributor_id;
        $conform_order->order_id = $request->order_id;
        $conform_order->emp_id = $request->emp_id;
        $conform_order->total_product_amount = $request->total_product_amount;
        $conform_order->user_type = $request->user_type;
        $conform_order->status = 0;
        $conform_order->save();
 
        return response()->json([
            'success' => 200,
            'data' => $conform_order,
            'message' => 'Distributor Confirm Order successfully'
        ]);

  
}
public function distributor_order_signature(Request $request)
{
    $file = rand(1000, 100000) . "-" . $_FILES['signature_img']['name'];
    $file_loc = $_FILES['signature_img']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

        $signature = new distributor_stock_signatures();
        $signature->signature_img = $final_file;
        $signature->order_id = $request->order_id;
        $signature->distributor_id = $request->distributor_id;
        $signature->emp_id = $request->emp_id;
        $signature->person = $request->person;
        $signature->status = 0;
        $signature->save();
        move_uploaded_file($file_loc, $folder . $final_file);
        return response()->json([
            'success' => 200,
            'data' => $signature,
            'message' => 'Signature added successfully'
        ]);

  
}

public function distributor_stockorder_signature(Request $request)
{
    $file = rand(1000, 100000) . "-" . $_FILES['signature_img']['name'];
    $file_loc = $_FILES['signature_img']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

        $signature = new distributor_stock_signatures();
        $signature->signature_img = $final_file;
        $signature->order_id = $request->order_id;
        $signature->distributor_id = $request->distributor_id;
        $signature->emp_id = $request->emp_id;
        $signature->person = $request->person;
        $signature->user_type = $request->user_type;
        $signature->status = 0;
        $signature->save();
        move_uploaded_file($file_loc, $folder . $final_file);
        return response()->json([
            'success' => 200,
            'data' => $signature,
            'message' => 'Signature added successfully'
        ]);

  
}

public function distributor_stockorder_taking_list(Request $request)
{
  
  
  
        $orders = distributor_stock_repots::where('distributor_id', $request->distributor_id)
        ->where('emp_id', $request->emp_id)
        ->where('order_id', $request->order_id)
        ->where('status', 0)
        ->get();

         $owners = Owners::where('distributor_id', $request->distributor_id)->where('status', 0)->get();
    
    // Fetch infrastructures and create an associative array [distributor_id => [beat, area]]
    $beats = Infrastructures::where('distributor_id', $request->distributor_id)->where('status', 0)
                ->select('distributor_id', 'beat', 'area','district_name') // Select multiple fields
                ->get()
                ->keyBy('distributor_id'); // Convert to an associative array

    $distributor_data = [];

    foreach ($owners as $owner) {
        $distributor_data[] = [
            'distributor_id' => $owner->distributor_id,
            'owner_name'     => $owner->owner_name,
            'beat'           => $beats[$owner->distributor_id]->beat ?? null, // Fetch beat properly
            'area'           => $beats[$owner->distributor_id]->area ?? null, // Fetch area properly
            'district_name'  => $beats[$owner->distributor_id]->area ?? null, // Fetch area properly

        ];
    }
         
    return response()->json(['success' => 200,'data' => $orders,'distributor_details' => $distributor_data,'message' => 'Order list retrieved successfully']);
   
}

public function distributor_stockorder_taking(Request $request)
{
    try {
        // Validate request data
        $request->validate([
            'distributor_id' => 'required|integer',
            'emp_id' => 'required|string',
            'data' => 'required|array|min:1', 
            'data.*.id' => 'required|string',
            'data.*.ptd' => 'required|integer',
            'data.*.qty_box' => 'required|integer',
            'data.*.qty_piece' => 'required|integer',
            
        ]);

        // Generate order ID
        $order_id = $this->getStockOrderId();

        // Convert data into a collection
        $orderData = collect($request->data);

        // Map data to the format required for insertion
        $insertData = $orderData->map(function ($data) use ($request, $order_id) {
            return [
                'product_id' => $data['id'],
                'ptd_box' => $data['ptd'],
                'qty_box' =>  $data['qty_box'],
                'qty_pieces' =>  $data['qty_piece'],
                'distributor_id' => $request->distributor_id,
                'emp_id' => $request->emp_id,
                'order_id' => $order_id, // Pass generated order_id
                'product_name' => $data['product_name'],
                'packing' => $data['packing'],
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ];
        })->toArray();

        // Debugging: Log insertData before inserting
        Log::info('Insert Data:', $insertData);

        // Ensure insertData is not empty before inserting
        if (empty($insertData)) {
            return response()->json([
                'success' => 400,
                'message' => 'No valid products found'
            ]);
        }

        // Insert data into the database
        distributor_stock_repots::insert($insertData);

        return response()->json([
            'success' => 200,
            'data' => $insertData,
            'message' => 'Products added successfully'
        ]);

    } catch (\Exception $e) {
        Log::error('Error in distributor_order_taking: ' . $e->getMessage());

        return response()->json([
            'success' => 500,
            'message' => 'Something went wrong: ' . $e->getMessage()
        ], 500);
    }
}
public function getStockOrderId()
{
    // Get the latest order by created_at
    $latestOrder = distributor_stock_repots::orderBy('created_at', 'DESC')->first();

    if ($latestOrder == null || empty($latestOrder->order_id)) {
        // Start with ORD0001 if no orders exist
        $orderId = 'ORD' . str_pad(1, 4, "0", STR_PAD_LEFT);
    } else {
        // Extract the numeric part and increment
        $lastNumber = (int) substr($latestOrder->order_id, 3);
        $orderId = 'ORD' . str_pad($lastNumber + 1, 4, "0", STR_PAD_LEFT);
    }

    return $orderId;
}
public function getOrderId()
{
    // Get the latest order by created_at
    $latestOrder = product_order_saves::orderBy('created_at', 'DESC')->first();

    if ($latestOrder == null || empty($latestOrder->order_id)) {
        // Start with ORD0001 if no orders exist
        $orderId = 'ORD' . str_pad(1, 4, "0", STR_PAD_LEFT);
    } else {
        // Extract the numeric part and increment
        $lastNumber = (int) substr($latestOrder->order_id, 3);
        $orderId = 'ORD' . str_pad($lastNumber + 1, 4, "0", STR_PAD_LEFT);
    }

    return $orderId;
}
public function getoutlet_OrderId()
{
    // Get the latest order by created_at
    $latestOrder = outlet_product_stock_saves::orderBy('created_at', 'DESC')->first();

    if ($latestOrder == null || empty($latestOrder->order_id)) {
        // Start with ORD0001 if no orders exist
        $orderId = 'ORD' . str_pad(1, 4, "0", STR_PAD_LEFT);
    } else {
        // Extract the numeric part and increment
        $lastNumber = (int) substr($latestOrder->order_id, 3);
        $orderId = 'ORD' . str_pad($lastNumber + 1, 4, "0", STR_PAD_LEFT);
    }

    return $orderId;
}
public function distributor_order_taking(Request $request)
{
    try {
        // Validate request data
        $request->validate([
            'distributor_id' => 'required|integer',
            'emp_id' => 'required|string',
            'data' => 'required|array|min:1', 
            'data.*.id' => 'required|string',
            'data.*.ptd' => 'required|integer',
            'data.*.qty_box' => 'required|integer',
            'data.*.qty_piece' => 'required|integer',
            
        ]);

        // Generate order ID
        $order_id = $this->getOrderId();

        // Convert data into a collection
        $orderData = collect($request->data);

        // Map data to the format required for insertion
        $insertData = $orderData->map(function ($data) use ($request, $order_id) {
            return [
                'product_id' => $data['id'],
                'ptd_box' =>  $data['ptd'],
                'qty_box' =>  $data['qty_box'],
                'qty_pieces' =>  $data['qty_piece'],
                'distributor_id' => $request->distributor_id,
                'emp_id' => $request->emp_id,
                'order_id' => $order_id, // Pass generated order_id
                'product_name' => $data['product_name'],
                'packing' => $data['packing'],
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ];
        })->toArray();

        // Debugging: Log insertData before inserting
        Log::info('Insert Data:', $insertData);

        // Ensure insertData is not empty before inserting
        if (empty($insertData)) {
            return response()->json([
                'success' => 400,
                'message' => 'No valid products found'
            ]);
        }

        // Insert data into the database
        product_order_saves::insert($insertData);

        return response()->json([
            'success' => 200,
            'data' => $insertData,
            'message' => 'Products added successfully'
        ]);

    } catch (\Exception $e) {
        Log::error('Error in distributor_order_taking: ' . $e->getMessage());

        return response()->json([
            'success' => 500,
            'message' => 'Something went wrong: ' . $e->getMessage()
        ], 500);
    }
}






public function distributor_order_taking_list(Request $request)
{
  
  
  
        $orders = product_order_saves::where('distributor_id', $request->distributor_id)
        ->where('emp_id', $request->emp_id)
        ->where('order_id', $request->order_id)
        ->where('status', 0)
        ->get();

         $owners = Owners::where('distributor_id', $request->distributor_id)->where('status', 0)->get();
    
    // Fetch infrastructures and create an associative array [distributor_id => [beat, area]]
    $beats = Infrastructures::where('distributor_id', $request->distributor_id)->where('status', 0)
                ->select('distributor_id', 'beat', 'area','district_name') // Select multiple fields
                ->get()
                ->keyBy('distributor_id'); // Convert to an associative array

    $distributor_data = [];

    foreach ($owners as $owner) {
        $distributor_data[] = [
            'distributor_id' => $owner->distributor_id,
            'owner_name'     => $owner->owner_name,
            'beat'           => $beats[$owner->distributor_id]->beat ?? null, // Fetch beat properly
            'area'           => $beats[$owner->distributor_id]->area ?? null, // Fetch area properly
            'district_name'  => $beats[$owner->distributor_id]->area ?? null, // Fetch area properly

        ];
    }
         
    return response()->json(['success' => 200,'data' => $orders,'distributor_details' => $distributor_data,'message' => 'Order list retrieved successfully']);
   
}

//outlet order
public function outlet_order_taking(Request $request)
{

 try {
        // Validate request data
        $request->validate([
            'outletdistributor_id' => 'required|integer',
            'emp_id' => 'required|string',
            'data' => 'required|array|min:1', 
            'data.*.id' => 'required|string',
            'data.*.ptd' => 'required|integer',
            'data.*.qty_box' => 'required|integer',
            'data.*.qty_piece' => 'required|integer',
            
        ]);

        // Generate order ID
        $order_id = $this->getoutlet_OrderId();

        // Convert data into a collection
        $orderData = collect($request->data);

        // Map data to the format required for insertion
        $insertData = $orderData->map(function ($data) use ($request, $order_id) {
            return [
                'product_id' => $data['id'],
                'ptd_box' => $data['ptd'],
                'qty_box' =>  $data['qty_box'],
                'qty_pieces' =>  $data['qty_piece'],
                'outletdistributor_id' => $request->outletdistributor_id,
                'emp_id' => $request->emp_id,
                'order_id' => $order_id, // Pass generated order_id
                'product_name' => $data['product_name'],
                'packing' => $data['packing'],
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ];
        })->toArray();

        // Debugging: Log insertData before inserting
        Log::info('Insert Data:', $insertData);

        // Ensure insertData is not empty before inserting
        if (empty($insertData)) {
            return response()->json([
                'success' => 400,
                'message' => 'No valid products found'
            ]);
        }

        // Insert data into the database
        outlet_product_stock_saves::insert($insertData);

        return response()->json([
            'success' => 200,
            'data' => $insertData,
            'message' => 'Products added successfully'
        ]);

    } catch (\Exception $e) {
        Log::error('Error in distributor_order_taking: ' . $e->getMessage());

        return response()->json([
            'success' => 500,
            'message' => 'Something went wrong: ' . $e->getMessage()
        ], 500);
    }




}

public function outlet_order_taking_list(Request $request)
{
  
  
  
         $orders = outlet_product_stock_saves::where('outletdistributor_id', $request->outletdistributor_id)
          ->where('order_id', $request->order_id)
        ->where('emp_id', $request->emp_id)
        ->where('status', 0)
        ->get();

         $owners = So_outlet_onboards::where('outletdistributor_id', $request->outletdistributor_id)->where('status', 0)->get();
    
    $beats = Outlet_onbordmodels::where('outletdistributor_id', $request->outletdistributor_id)->where('status', 0)
                ->select('outletdistributor_id', 'beat_no', 'area','district') 
                ->get()
                ->keyBy('outletdistributor_id'); 

    $distributor_data = [];

    foreach ($owners as $owner) {
        $distributor_data[] = [
            'outletdistributor_id' => $owner->outletdistributor_id,
            'outlet_name'     => $owner->outlet_name,
            'owner_name'     => $owner->owner_name,
            'beat_no'           => $beats[$owner->outletdistributor_id]->beat_no ?? null, 
            'area'           => $beats[$owner->outletdistributor_id]->area ?? null, 
            'district'  => $beats[$owner->outletdistributor_id]->area ?? null,

        ];
    }
         
    return response()->json(['success' => 200,'data' => $orders,'distributor_details' => $distributor_data,'message' => 'Order list retrieved successfully']);
   
}

public function outlet_order_taking_signatures(Request $request)
{
    $file = rand(1000, 100000) . "-" . $_FILES['signature_img']['name'];
    $file_loc = $_FILES['signature_img']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

        $signature = new outlet_distributor_stock_signatures();
        $signature->signature_img = $final_file;
        $signature->outletdistributor_id = $request->outletdistributor_id;
         $signature->person = $request->person;
        $signature->emp_id = $request->emp_id;
        $signature->status = 0;
        $signature->save();
        move_uploaded_file($file_loc, $folder . $final_file);
        return response()->json([
            'success' => 200,
            'data' => $signature,
            'message' => 'Signature added successfully'
        ]);

  
}
public function distributor_stockorder_image(Request $request)
{
     $file = rand(1000, 100000) . "-" . $_FILES['photo_1']['name'];
    $file_loc = $_FILES['photo_1']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

    // Other files
    $file1 = rand(1000, 100000) . "-" . $_FILES['photo_2']['name'];
    $file_loc1 = $_FILES['photo_2']['tmp_name'];
    $folder1 = "upload/";
    $new_file_name1 = strtolower($file1);
    $final_file1 = str_replace(' ', '-', $new_file_name1);

    $file2 = rand(1000, 100000) . "-" . $_FILES['photo_3']['name'];
    $file_loc2 = $_FILES['photo_3']['tmp_name'];
    $folder2 = "upload/";
    $new_file_name2 = strtolower($file2);
    $final_file2 = str_replace(' ', '-', $new_file_name2);

    $file3 = rand(1000, 100000) . "-" . $_FILES['photo_4']['name'];
    $file_loc3 = $_FILES['photo_4']['tmp_name'];
    $folder3 = "upload/";
    $new_file_name3 = strtolower($file3);
    $final_file3 = str_replace(' ', '-', $new_file_name3);
    
    
        $signature = new distributor_stock_photos();
        $signature->photo_1 = $final_file;
        $signature->photo_2 = $final_file1;
        $signature->photo_3 = $final_file2;
        $signature->photo_4 = $final_file3;
        $signature->distributor_id = $request->distributor_id;
        $signature->order_id = $request->order_id;
        $signature->user_type = $request->user_type;
        $signature->emp_id = $request->emp_id;
        $signature->status = 0;
        $signature->save();
        move_uploaded_file($file_loc, $folder . $final_file);
        move_uploaded_file($file_loc1, $folder1 . $final_file1);
        move_uploaded_file($file_loc2, $folder2 . $final_file2);
        move_uploaded_file($file_loc3, $folder3 . $final_file3);
        return response()->json([
            'success' => 200,
            'data' => $signature,
            'message' => 'Signature added successfully'
        ]);

  
}

public function outlet_conform_order(Request $request)
{

        $conform_order = new product_order_values();
        $conform_order->outletdistributor_id = $request->outletdistributor_id;
        $conform_order->order_id = $request->order_id;
        $conform_order->emp_id = $request->emp_id;
        $conform_order->total_product_amount = $request->total_product_amount;
        $conform_order->user_type = $request->user_type;
        $conform_order->status = 0;
        $conform_order->save();
 
        return response()->json([
            'success' => 200,
            'data' => $conform_order,
            'message' => 'Distributor Confirm Order successfully'
        ]);

}

public function outlet_conform_pdf(Request $request)
{
    $file = rand(1000, 100000) . "-" . $_FILES['product_pdf']['name'];
    $file_loc = $_FILES['product_pdf']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

        $conform_order = new disributor_order_pdfs();
        $conform_order->outletdistributor_id = $request->outletdistributor_id;
        $conform_order->emp_id = $request->emp_id;
        $conform_order->user_type = $request->user_type;
        $conform_order->product_pdf = $final_file;
        $conform_order->status = 0;
        move_uploaded_file($file_loc, $folder . $final_file);
        $conform_order->save();
 
        return response()->json([
            'success' => 200,
            'data' => $conform_order,
            'message' => 'Distributor Confirm Order successfully'
        ]);

  
}

public function outlet_order_taking_updating(Request $request)
{
    try {
        // Validate request data
        $request->validate([
            'outletdistributor_id' => 'required|integer',
            'emp_id' => 'required|string',
            'data' => 'required|array|min:1',
            'data.*.id' => 'required|integer', // Ensure product_id is a string
            'data.*.ptd' => 'required|integer',
            'data.*.qty_box' => 'required|integer',
            'data.*.qty_piece' => 'required|integer'
        ]);

        $orderData = collect($request->data);

        $orderData->each(function ($data) use ($request) {
            // Fetch product details from 'products' table
            $product = DB::table('products')
                ->where('id', $data['id']) // Ensure 'product_id' matches your DB column
                ->select('product_name', 'packing')
                ->first();

            // Prepare data for update/insert
            $orderDetails = [
                'ptd_box' => $data['ptd'],
                'qty_box' => $data['qty_box'],
                'qty_pieces' => $data['qty_piece'],
                'outletdistributor_id' => $request->outletdistributor_id,
                'total_value' => $data['ptd'] * $data['qty_box'], // Ensure correct calculation
                'emp_id' => $request->emp_id,
                'product_name' => optional($product)->product_name ?? $data['product_name'],
                'packing' => optional($product)->packing ?? $data['packing'],
                'status' => 0,
                'updated_at' => now()
            ];

            // Update or insert the record
            outlet_product_stock_saves::updateOrCreate(
                [
                    'outletdistributor_id' => $request->outletdistributor_id,
                    'id' => $data['id'], // Ensure correct product identifier
                    'emp_id' => $request->emp_id
                ],
                $orderDetails
            );
        });

        return response()->json([
            'success' => 200,
            'data' => $orderData,
            'message' => 'Orders updated successfully'
        ]);
    } catch (\Exception $e) {
        Log::error('Error in distributor_order_updating: ' . $e->getMessage());

        return response()->json([
            'success' => 500,
            'message' => 'Something went wrong: ' . $e->getMessage()
        ], 500);
    }
}

///distributor scheme api
public function scheme(Request $request)
{
    $schemes = Schemes::where('status', 0)->get();
    return response()->json(['success' => 200,'data'=>$schemes, 'message' => 'Scheme List Successfully']);
}

///Outlet Onboard
public function sr_outlet_onboard(Request $request)
{

    /// Outlet details
     $outlet_onboared = So_outlet_onboards::orderBy('id','desc')->first();
     if(isset($outlet_onboared)){
    $id =  $outlet_onboared['id'] + 1;
   }else{
    $id = 1;
   }
    
    $outlet_onboared = new So_outlet_onboards();
    $outlet_onboared->outletdistributor_id = $id;
    $outlet_onboared->emp_id = $request->emp_id;
    $outlet_onboared->outlet_name = $request->outlet_name;
    $outlet_onboared->owner_name = $request->owner_name;
    $outlet_onboared->phone_no = $request->phone_no;
    $outlet_onboared->alternative_phone_no = $request->alternative_phone_no;
    $outlet_onboared->email_id = $request->email_id;
    $outlet_onboared->door_no = $request->door_no;
    $outlet_onboared->street = $request->street;
    $outlet_onboared->village = $request->village;
    $outlet_onboared->district = $request->district;
    $outlet_onboared->state = $request->state;
    $outlet_onboared->location = $request->location;
    $outlet_onboared->status = 0;
    $outlet_onboared->save();

    /// Outlet model details
    $outlet_onbordmodels = new Outlet_onbordmodels();
    $outlet_onbordmodels->emp_id = $request->emp_id;
    $outlet_onbordmodels->outletdistributor_id = $outlet_onboared->id;
    $outlet_onbordmodels->outlet_type = $request->outlet_type;
    $outlet_onbordmodels->taegetedshop = $request->taegetedshop;
    $outlet_onbordmodels->area = $request->area;
    $outlet_onbordmodels->beat_no = $request->beat_no;
    $outlet_onbordmodels->district = $request->district;
    $outlet_onbordmodels->distributor = $request->distributor;
    $outlet_onbordmodels->status = 0;
    $outlet_onbordmodels->save();

    /// Outlet onboard Photos details
    $file = rand(1000, 100000) . "-" . $_FILES['gst_board']['name'];
    $file_loc = $_FILES['gst_board']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

    // Other files
    $file1 = rand(1000, 100000) . "-" . $_FILES['gst_board1']['name'];
    $file_loc1 = $_FILES['gst_board1']['tmp_name'];
    $new_file_name1 = strtolower($file1);
    $final_file1 = str_replace(' ', '-', $new_file_name1);

    $file2 = rand(1000, 100000) . "-" . $_FILES['outlet_photos1']['name'];
    $file_loc2 = $_FILES['outlet_photos1']['tmp_name'];
    $new_file_name2 = strtolower($file2);
    $final_file2 = str_replace(' ', '-', $new_file_name2);

    $file3 = rand(1000, 100000) . "-" . $_FILES['outlet_photos2']['name'];
    $file_loc3 = $_FILES['outlet_photos2']['tmp_name'];
    $new_file_name3 = strtolower($file3);
    $final_file3 = str_replace(' ', '-', $new_file_name3);

    $file4 = rand(1000, 100000) . "-" . $_FILES['outlet_photos3']['name'];
    $file_loc4 = $_FILES['outlet_photos3']['tmp_name'];
    $new_file_name4 = strtolower($file4);
    $final_file4 = str_replace(' ', '-', $new_file_name4);

    $file5 = rand(1000, 100000) . "-" . $_FILES['outlet_photos4']['name'];
    $file_loc5 = $_FILES['outlet_photos4']['tmp_name'];
    $new_file_name5 = strtolower($file5);
    $final_file5 = str_replace(' ', '-', $new_file_name5);

    $outlet_onboard_photos = new Outlet_onboard_photos();
    $outlet_onboard_photos->emp_id = $request->emp_id;
    $outlet_onboard_photos->outletdistributor_id = $outlet_onboared->id;
    $outlet_onboard_photos->gst_board = $final_file;
    $outlet_onboard_photos->gst_board1 = $final_file1;
    $outlet_onboard_photos->outlet_photos1 = $final_file2;
    $outlet_onboard_photos->outlet_photos2 = $final_file3;
    $outlet_onboard_photos->outlet_photos3 = $final_file4;
    $outlet_onboard_photos->outlet_photos4 = $final_file5;
    $outlet_onboard_photos->status = 0;

    // Move uploaded files
    move_uploaded_file($file_loc, $folder . $final_file);
    move_uploaded_file($file_loc1, $folder . $final_file1);
    move_uploaded_file($file_loc2, $folder . $final_file2);
    move_uploaded_file($file_loc3, $folder . $final_file3);
    move_uploaded_file($file_loc4, $folder . $final_file4);
    move_uploaded_file($file_loc5, $folder . $final_file5);

    $outlet_onboard_photos->save();

    return response()->json(['success' => 200, 'data' => $outlet_onboared, $outlet_onbordmodels, $outlet_onboard_photos]);
}

public function sr_outlet_onboard_idget(Request $request)
{  


    $data = DB::table('so_outlet_onboards')
    ->leftJoin('outlet_onbordmodels', 'so_outlet_onboards.outletdistributor_id', '=', 'outlet_onbordmodels.outletdistributor_id')
    ->leftJoin('outlet_onboard_photos', 'so_outlet_onboards.outletdistributor_id', '=', 'outlet_onboard_photos.outletdistributor_id')
    ->where('so_outlet_onboards.status', 0)
    ->where('so_outlet_onboards.outletdistributor_id', $request->outletdistributor_id)
    ->select(
        'so_outlet_onboards.*', 
        'outlet_onbordmodels.*', 
        'outlet_onboard_photos.*'
       
    )
    ->first();
    
    
    return response()->json(['success' => 200,'data' => [$data],'message' => 'Outlet Onboard Idget']);

}


  public function sr_outlet_onboard_edit(Request $request)
  {
     
        $sr_outlet_onboard_edit = So_outlet_onboards::where('outletdistributor_id', $request->outletdistributor_id)->first();
        $sr_outlet_onboard_edit->emp_id = $request->emp_id;
        $sr_outlet_onboard_edit->outlet_name = $request->outlet_name;
        $sr_outlet_onboard_edit->owner_name = $request->owner_name;
        $sr_outlet_onboard_edit->phone_no = $request->phone_no;
        $sr_outlet_onboard_edit->alternative_phone_no = $request->alternative_phone_no;
        $sr_outlet_onboard_edit->email_id = $request->email_id;
        $sr_outlet_onboard_edit->door_no = $request->door_no;
        $sr_outlet_onboard_edit->street = $request->street;
        $sr_outlet_onboard_edit->village = $request->village;
        $sr_outlet_onboard_edit->district = $request->district;
        $sr_outlet_onboard_edit->state = $request->state;
        $sr_outlet_onboard_edit->location = $request->location;
        $sr_outlet_onboard_edit->status = 0;
        $sr_outlet_onboard_edit->save();
        
        
        $sr_outlet_onboard_edit = Outlet_onbordmodels::where('outletdistributor_id', $request->outletdistributor_id)->first();
        $sr_outlet_onboard_edit->emp_id = $request->emp_id;
        $sr_outlet_onboard_edit->taegetedshop = $request->taegetedshop;
        $sr_outlet_onboard_edit->outlet_type = $request->outlet_type;
        $sr_outlet_onboard_edit->area = $request->area;
        $sr_outlet_onboard_edit->beat_no = $request->beat_no;
        $sr_outlet_onboard_edit->district = $request->district;
        $sr_outlet_onboard_edit->distributor = $request->distributor;
        $sr_outlet_onboard_edit->status = 0;
        $sr_outlet_onboard_edit->save();
         
        
    if ($request->gst_board != null && $request->gst_board1 != null && $request->outlet_photos1 != null && $request->outlet_photos2 != null && $request->outlet_photos3 != null && $request->outlet_photos4 != null) 
  {

    $file = rand(1000, 100000) . "-" . $_FILES['gst_board']['name'];
    $file_loc = $_FILES['gst_board']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);  

    $file1 = rand(1000, 100000) . "-" . $_FILES['gst_board1']['name'];
    $file_loc1 = $_FILES['gst_board1']['tmp_name'];
    $folder1 = "upload/";
    $new_file_name1 = strtolower($file1);
    $final_file1 = str_replace(' ', '-', $new_file_name1);

    $file2 = rand(1000, 100000) . "-" . $_FILES['outlet_photos1']['name'];
    $file_loc2 = $_FILES['outlet_photos1']['tmp_name'];
    $folder2 = "upload/";
    $new_file_name2 = strtolower($file2);
    $final_file2 = str_replace(' ', '-', $new_file_name2);

    $file3 = rand(1000, 100000) . "-" . $_FILES['outlet_photos2']['name'];
    $file_loc3 = $_FILES['outlet_photos2']['tmp_name'];
    $folder3 = "upload/";
    $new_file_name3 = strtolower($file3);
    $final_file3 = str_replace(' ', '-', $new_file_name3);

    $file4 = rand(1000, 100000) . "-" . $_FILES['outlet_photos3']['name'];
    $file_loc4 = $_FILES['outlet_photos3']['tmp_name'];
    $folder4 = "upload/";
    $new_file_name4 = strtolower($file4);
    $final_file4 = str_replace(' ', '-', $new_file_name4);
    
    $file5 = rand(1000, 100000) . "-" . $_FILES['outlet_photos4']['name'];
    $file_loc5 = $_FILES['outlet_photos4']['tmp_name'];
    $folder5 = "upload/";
    $new_file_name5 = strtolower($file5);
    $final_file5 = str_replace(' ', '-', $new_file_name5);
    
    $sr_outlet_onboard_edit = Outlet_onboard_photos::where('outletdistributor_id', $request-> outletdistributor_id)->first();
     
    $sr_outlet_onboard_edit->gst_board = $final_file;
    $sr_outlet_onboard_edit->gst_board1 = $final_file1;
    $sr_outlet_onboard_edit->outlet_photos1 = $final_file2;
    $sr_outlet_onboard_edit->outlet_photos2 = $final_file3;
    $sr_outlet_onboard_edit->outlet_photos3 = $final_file4;
    $sr_outlet_onboard_edit->outlet_photos4 = $final_file5;
    $sr_outlet_onboard_edit->status = 0;
    move_uploaded_file($file_loc, $folder . $final_file);
    move_uploaded_file($file_loc1, $folder . $final_file1);
    move_uploaded_file($file_loc2, $folder . $final_file2);
    move_uploaded_file($file_loc3, $folder . $final_file3);
    move_uploaded_file($file_loc4, $folder . $final_file4);
    move_uploaded_file($file_loc5, $folder . $final_file5);
    $sr_outlet_onboard_edit->save();

      } else {
     $sr_outlet_onboard_edit = Photos::where('distributor_id', $request-> distributor_id)->first();

    }
        
     return response()->json(['success' => 200, 'data' => $sr_outlet_onboard_edit, 'message' =>'Outlet Onboard updated successfully']);

    }



//rsm leave detaild 
public function leave_apply(Request $request)
{
  $file=[];
       
      if($request->user_type == "RSM")
    {
         
     $admin = Employees::where('user_type',$request->user_type)->where('status', 0)->get();
     foreach($admin as $res){
     $adminid = Employees::where('id',$res->id)->where('status', 0)->first();
     if (!$adminid) {
    die('Error: Admin not found');
}

$title = "Refined Oil";
$message = "RSM Leave Apply Scheduled!";
 $fcm_token = "$adminid->fcm_token";
$bearerToken = $this->getAccessToken();

// Save Notification to Database
$notification = new rsm_notifications();
$notification->emp_id = $adminid->id;
$notification->title = $title;
$notification->message = $message;
$notification->status = 0;
$notification->save();

   $file = rand(1000, 100000) . "-" . $_FILES['file']['name'];
    $file_loc = $_FILES['file']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

    $leave_apply = new Leaves();
    $leave_apply->lid = $adminid->id;
    $leave_apply->emp_id = $request->emp_id;
    $leave_apply->leave_type = $request->leave_type;
    $leave_apply->half_day = $request->half_day;
    $leave_apply->date = $request->date;
    $leave_apply->reason = $request->reason;
    $leave_apply->user_type = $request->user_type;
    $leave_apply->msg  = $message;
    $leave_apply->file = $final_file;
    $leave_apply->leave_status = "Pending";
    $leave_apply->status = 0;
    move_uploaded_file($file_loc, $folder . $final_file);
    $leave_apply->save();

// Firebase Cloud Messaging URL
$path_to_fcm = 'https://fcm.googleapis.com/v1/projects/refined-oil/messages:send';

$fields = [
    'message' => [
        'token' => $fcm_token,
        'notification' => [
            'title' => $title,
            'body' => $message, // Removed duplicate 'title'
        ],
        'data' => [
            'title' => $title,
            'body' => $message,
            'sound' => 'default',
            'icon' => '',
            'screen' => 'notification',
        ]
    ]
];

$headers = [
    'Authorization: Bearer ' . $bearerToken,
    'Content-Type: application/json'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $path_to_fcm);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

$result = curl_exec($ch);

if ($result === FALSE) {
    die('FCM Send Error: ' . curl_error($ch));
}

curl_close($ch);
    }
    }else
    {
      
     $admin = So_employees::where('user_type',$request->user_type)->where('status', 0)->get();
     foreach($admin as $res){
     $adminid = So_employees::where('id',$res->id)->where('status', 0)->first();  
     
         if (!$adminid) {
    die('Error: Admin not found');
}

$title = "Refined Oil";
$message = "SR Leave Apply Scheduled!";
 $fcm_token = "$adminid->fcm_token";
$bearerToken = $this->getAccessToken();

// Save Notification to Database
$notification = new rsm_notifications();
$notification->emp_id = $adminid->id;
$notification->title = $title;
$notification->message = $message;
$notification->status = 0;
$notification->save();

    $file = rand(1000, 100000) . "-" . $_FILES['file']['name'];
    $file_loc = $_FILES['file']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);

    $leave_apply = new Leaves();
    $leave_apply->lid = $adminid->id;
    $leave_apply->emp_id = $request->emp_id;
    $leave_apply->leave_type = $request->leave_type;
    $leave_apply->half_day = $request->half_day;
    $leave_apply->date = $request->date;
    $leave_apply->reason = $request->reason;
    $leave_apply->user_type = $request->user_type;
    $leave_apply->msg  = $message;
    $leave_apply->file = $final_file;
    $leave_apply->leave_status = "Pending";
    $leave_apply->status = 0;
    move_uploaded_file($file_loc, $folder . $final_file);
    $leave_apply->save();

// Firebase Cloud Messaging URL
$path_to_fcm = 'https://fcm.googleapis.com/v1/projects/refined-oil/messages:send';

$fields = [
    'message' => [
        'token' => $fcm_token,
        'notification' => [
            'title' => $title,
            'body' => $message, // Removed duplicate 'title'
        ],
        'data' => [
            'title' => $title,
            'body' => $message,
            'sound' => 'default',
            'icon' => '',
            'screen' => 'notification',
        ]
    ]
];

$headers = [
    'Authorization: Bearer ' . $bearerToken,
    'Content-Type: application/json'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $path_to_fcm);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

$result = curl_exec($ch);

if ($result === FALSE) {
    die('FCM Send Error: ' . curl_error($ch));
}

curl_close($ch);
     }
    }


     $file=[];
    

    return response()->json([
        'success' => 200,
        'data' => $leave_apply,
        'message' => 'Apply leave successfully'
    ]);
}
public function edit_profile_idget(Request $request)
{ 

    if ($request->user_type === 'RSM') {
        $edit_profile_idget = Employees::where('user_type', $request->user_type)
            ->where('emp_id', $request->emp_id)
            ->where('status', 0)
            ->get();
    } else {
        $edit_profile_idget = So_employees::where('user_type', $request->user_type)
            ->where('emp_id', $request->emp_id)
            ->where('status', 0)
            ->get();
    }

    return response()->json([
        'success' => 200,
        'data' => $edit_profile_idget,
        'message' => 'Profile IDget'
    ]);
}

public function edit_bank_idget(Request $request)
{ 
    if ($request->user_type === 'RSM') {
        $edit_bank_idget = Employees::where('user_type', $request->user_type)
            ->where('emp_id', $request->emp_id)
            ->where('status', 0)
            ->get();
    } else {
        $edit_bank_idget = So_employees::where('user_type', $request->user_type)
            ->where('emp_id', $request->emp_id)
            ->where('status', 0)
            ->get();
    }

    return response()->json([
        'success' => 200,
        'data' => $edit_bank_idget,
        'message' => 'Profile IDget'
    ]);
}



public function edit_profile(Request $request )
{
    
    $get_id  = Str_split($request->emp_id);
    $merge_id = $get_id['0'].$get_id['1'];
    
    if($merge_id == "RS")
    {
        $rsm_edit_profile = Employees::where('emp_id', $request-> emp_id)->where('user_type', $request->user_type)->first();
    }
    else
    {
        $rsm_edit_profile = So_employees::where('emp_id', $request-> emp_id)->where('user_type', $request->user_type)->first();
    }


  if ($request->aadhar_front != null && $request->aadhar_back != null ) {

    $file = rand(1000, 100000) . "-" . $_FILES['aadhar_front']['name'];
    $file_loc = $_FILES['aadhar_front']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);  

    $file1 = rand(1000, 100000) . "-" . $_FILES['aadhar_back']['name'];
    $file_loc1 = $_FILES['aadhar_back']['tmp_name'];
    $folder1 = "upload/";
    $new_file_name1 = strtolower($file1);
    $final_file1 = str_replace(' ', '-', $new_file_name1);

   
    // $rsm_edit_profile = Employees::where('distributor_id', $request-> distributor_id)->first();

        $rsm_edit_profile->name = $request->name;
        $rsm_edit_profile->phone = $request->phone;
        $rsm_edit_profile->email = $request->email;
        $rsm_edit_profile->address = $request->address;
        $rsm_edit_profile->aadhar_front = $final_file;
        $rsm_edit_profile->aadhar_back = $final_file1;
        
       
        move_uploaded_file($file_loc, $folder . $final_file);
        move_uploaded_file($file_loc1, $folder1 . $final_file1);

      } else {
        // $rsm_edit_profile = Employees::where('distributor_id', $request->distributor_id)->first();

      $rsm_edit_profile->name = $request->name;
        $rsm_edit_profile->phone = $request->phone;
        $rsm_edit_profile->email = $request->email;
         $rsm_edit_profile->address = $request->address;
    }
        $rsm_edit_profile->save();
        
    $rsm_edit_profile->user_type = "RSM";
    $rsm_edit_profile->user_type = "SR";        
    return response()->json(['success' => 200, 'data' => $rsm_edit_profile, 'mesage' => 'Profile updated successfully']);
}

public function edit_bank(Request $request)
{
 
   if($request->user_type =="RSM")
   {
       $edit_bank = Employees::where('emp_id', $request->emp_id)->where('user_type', $request->user_type)->first();
        $edit_bank->account_holder_name = $request->account_holder_name;
        $edit_bank->bank_name = $request->bank_name;
        $edit_bank->account_no = $request->account_no;
        $edit_bank->ifsc_code = $request->ifsc_code;
        $edit_bank->branch = $request->branch;
        $edit_bank->user_type = "RSM";
        $edit_bank->save();
        return response()->json(['success' => 200, 'data' => $edit_bank, 'message' =>'RSN Bank details updated successfully']);

   }else{
        $edit_bank = So_employees::where('emp_id', $request->emp_id)->where('user_type', $request->user_type)->first();
        $edit_bank->account_holder_name = $request->account_holder_name;
        $edit_bank->bank_name = $request->bank_name;
        $edit_bank->account_no = $request->account_no;
        $edit_bank->ifsc_code = $request->ifsc_code;
        $edit_bank->branch = $request->branch;
        $edit_bank->user_type = "SR";
        $edit_bank->save();
        return response()->json(['success' => 200, 'data' => $edit_bank, 'message' =>'SR Bank details updated successfully']);

   }
 

       

}


public  function district(Request $request)
{
    $district = Districts::where('status', 0)->get();
    return response()->json(['success' => 200,'data'=>$district,'message' => 'View District List']);

}

public  function area(Request $request)
{
    $area = Areas::where('district_name',$request->district_name)->where('status', 0)->get();
    return response()->json(['success' => 200,'data'=>$area,'message' => 'View Area List']);

}


public  function view_bills(Request $request)
{
    $view_bills = Claims::where('bills_id',$request->bills_id)->where('user_type',$request->user_type)->where('status', 0)->get();
     $outlet_bills = Oulet_claimes::where('bills_id',$request->bills_id)->where('user_type',$request->user_type)->where('status', 0)->get();
     
    $view_bills_data = [];
    foreach ($view_bills as $claime) {
        $view_bills_data[] = [
            'distributor_name'=> $claime->distributor,
            'document'    => $claime->document,
            'bill_name'    => $claime->bill_name,
            'date'    => $claime->date,
             
        ];

    }
    
     $outlet_bills_data = [];
    foreach ($outlet_bills as $claime) {
        $outlet_bills_data[] = [
            'distributor_name'=> $claime->distributor,
            'document'    => $claime->document,
            'bill_name'    => $claime->bill_name,
            'date'    => $claime->date,
             
        ];

    }
  
    return response()->json(['success' => 200,'distributor'=>$view_bills_data,'outlet'=>$outlet_bills_data,'message' => 'View Bills List']);

}


public  function claime_search(Request $request)
{
    $claime_search1 = Oulet_claimes::where('user_type',$request->user_type)->where('district',$request->district)->where('emp_id',$request->emp_id)->where('area',$request->area)->where('beat_no',$request->beat_no)->where('status', 0)->get();
    $outlet_count = Oulet_claimes::where('user_type',$request->user_type)->where('emp_id',$request->emp_id)->where('district',$request->district)->where('area',$request->area)->where('beat_no',$request->beat_no)->where('status', 0)->count();
    $claime_search = Claims::where('user_type',$request->user_type)->where('emp_id',$request->emp_id)->where('district',$request->district)->where('area',$request->area)->where('beat_no',$request->beat_no)->where('status', 0)->get();
    $distributor_count = Claims::where('user_type',$request->user_type)->where('emp_id', $request->emp_id)->where('district',$request->district)->where('area',$request->area)->where('beat_no',$request->beat_no)->where('status', 0)->count();
  
    $claime_data = [];
    foreach ($claime_search as $claime) {
         $documents = json_decode($claime->document, true);
        $document_count = is_array($documents) ? count($documents) : 0;
        $claime_data[] = [
            'id'=> $claime->id,
            'distributor_name'=> $claime->distributor,
            'bills_id'=> $claime->bills_id,
            'user_type'=> $claime->user_type,
            'beat_no'    => $claime->beat_no,
            'area'    => $claime->area,
            'district'    => $claime->district,
            'pending_bills' => $document_count, 
            'distributor_count' => $distributor_count,
              

        ];
    }

  $services_view_data1 = [];
     foreach ($claime_search1 as $claimes) {
          $documents = json_decode($claimes->document, true);
        $document_count = is_array($documents) ? count($documents) : 0;
         $services_view_data1[] = [
            'id'=> $claimes->id,
             'bills_id'=> $claimes->bills_id,
            'user_type'=> $claimes->user_type,
            'outlet_name'=> $claimes->outlet_name,
            'distributor_name'=> $claimes->distributor,
            'beat_no'    => $claimes->beat_no,
            'area'    => $claimes->area,
            'district'    => $claimes->district,
            'pending_bills' => $document_count,
            'distributor_count' => $outlet_count, 
         ];
    }
    return response()->json(['success' => 200,'data'=>$claime_data,'outlet' =>$services_view_data1, 'message' => 'View Distributor List']);

}

// public  function  outlet_order_taking(Request $request)
// {
//     $data1 = explode(",",$request->product);
    
//     $product1 = new outlet_product_stock_saves();
//     $product1->emp_id = $request->emp_id;
//     $product1->outletdistributor_id = $data1[0];
//     $product1->product_id = $data1[1];
//     $product1->ptd_box = $data1[2];
//     $product1->qty_box = $data1[3];
//     $product1->qty_pieces = $data1[4];
//     $product1->status = "SR";
//     $product1->status = 0;
//     $product1->save();
//     $product2 = new outlet_distributor_stock_photos();
//     $product2->emp_id = $request->emp_id;
//     $product2->outletdistributor_id = $product1->outletdistributor_id;
//     $product2->photo_1 = $request->stock_imsge[0];
//     $product2->photo_2 = $request->stock_imsge[1];
//     $product2->photo_3 = $request->stock_imsge[2];
//     $product2->photo_4 = $request->stock_imsge[3];
//     $product2->status = "SR";
//     $product2->status = 0;
//     $product2->save();
    
//     for ($i = 0; $i < count($request->signature_image); $i++) {
//     $data = explode(",",$request->signature_image[$i]);
//     $product3 = new outlet_distributor_stock_signatures();
//     $product3->emp_id = $request->emp_id;
//     $product3->outletdistributor_id = $product1->outletdistributor_id;
//     $product3->signature_img = $data[0];
//     $product3->person = $data[1];
//     $product3->status = "SR";
//     $product3->status = 0;
//     $product3->save(); 
//     }

//     return response()->json(['success' => 200,'data'=>$product1,$product2,$product3, 'message' => 'Add outlet Product Successfully']);

// }

public  function sr_employees_list(Request $request)
{
    
//  $today = Carbon::today()->toDateString();
//  $task = Assign_srtasks::whereDate('created_at', $today)->where('status', 0)->get();
    $sr_employees = So_employees::where('status', 0)->get();
    $sr_employee_count = So_employees::where('status', 0)->count();
    
      $sr_employees_data = [];
     foreach ($sr_employees as $employee) {
         $sr_employees_data[] = [
            'image'=> $employee->image,
            'name'=> $employee->name,
            'emp_id'=> $employee->emp_id,
            'assign_task'=> $employee->assign_task,
            'phone'=> $employee->phone,
            'assign_task'=> $employee->assign_task,
           
            
         ];
    }
    return response()->json(['success' => 200,'data'=>$sr_employees_data,'employee_count'=>$sr_employee_count,'message' => 'View Sr Employees List']);
}

public  function rsm_notification_list(Request $request)
{
    $rsm_notification = rsm_notifications::where('employee_id',$request->employee_id)->where('status', 0)->get();
    return response()->json(['success' => 200,'data'=>$rsm_notification,'message' => 'Notifications List']);

}


public function owner_edit(Request $request)
{
    $owner_edit = Owners::where('distributor_id', $request->distributor_id)->first();

    if (!$owner_edit) {
        return response()->json(['success' => 404, 'message' => 'Owner not found']);
    }

    $folder = "upload/";

    // Handle file uploads only if files are provided
    if ($request->hasFile('owner_aadhar_front_img')) {
        $file = $request->file('owner_aadhar_front_img');
        $final_file = time() . "-" . uniqid() . "." . $file->getClientOriginalExtension();
        $file->move($folder, $final_file);
        $owner_edit->owner_aadhar_front_img = $final_file;
    }

    if ($request->hasFile('owner_aadhar_back_img')) {
        $file1 = $request->file('owner_aadhar_back_img');
        $final_file1 = time() . "-" . uniqid() . "." . $file1->getClientOriginalExtension();
        $file1->move($folder, $final_file1);
        $owner_edit->owner_aadhar_back_img = $final_file1;
    }

    if ($request->hasFile('owner_pancard_front_img')) {
        $file2 = $request->file('owner_pancard_front_img');
        $final_file2 = time() . "-" . uniqid() . "." . $file2->getClientOriginalExtension();
        $file2->move($folder, $final_file2);
        $owner_edit->owner_pancard_front_img = $final_file2;
    }

    if ($request->hasFile('owner_pancard_back_img')) {
        $file3 = $request->file('owner_pancard_back_img');
        $final_file3 = time() . "-" . uniqid() . "." . $file3->getClientOriginalExtension();
        $file3->move($folder, $final_file3);
        $owner_edit->owner_pancard_back_img = $final_file3;
    }

    // Update other owner details
    $owner_edit->emp_id = $request->emp_id;
    $owner_edit->owner_name = $request->owner_name;
    $owner_edit->owner_phone = $request->owner_phone;
    $owner_edit->owner_whatsapp = $request->owner_whatsapp;
    $owner_edit->owner_email = $request->owner_email;
    $owner_edit->owner_door = $request->owner_door;
    $owner_edit->owner_street = $request->owner_street;
    $owner_edit->owner_village = $request->owner_village;
    $owner_edit->owner_district = $request->owner_district;
    $owner_edit->owner_state = $request->owner_state;
    
    $owner_edit->save();

    return response()->json([
        'success' => 200,
        'data' => $owner_edit,
        'message' => 'Owner details updated successfully'
    ]);
}


// public function partner_edit(Request $request)
//     {
     

//   if ($request->partner_aadhar_front_img != null && $request->owner_aadhar_back_img != null && $request->owner_pancard_front_img != null && $request->owner_pancard_back_img != null && $request->image != null && $request->bank_book != null) {

//     $file = rand(1000, 100000) . "-" . $_FILES['partner_aadhar_front_img']['name'];
//     $file_loc = $_FILES['partner_aadhar_front_img']['tmp_name'];
//     $folder = "upload/";
//     $new_file_name = strtolower($file);
//     $final_file = str_replace(' ', '-', $new_file_name);  

//     $file1 = rand(1000, 100000) . "-" . $_FILES['partner_aadhar_back_img']['name'];
//     $file_loc1 = $_FILES['partner_aadhar_back_img']['tmp_name'];
//     $folder1 = "upload/";
//     $new_file_name1 = strtolower($file1);
//     $final_file1 = str_replace(' ', '-', $new_file_name1);

//     $file2 = rand(1000, 100000) . "-" . $_FILES['partner_pancard_front_img']['name'];
//     $file_loc2 = $_FILES['partner_pancard_front_img']['tmp_name'];
//     $folder2 = "upload/";
//     $new_file_name2 = strtolower($file2);
//     $final_file2 = str_replace(' ', '-', $new_file_name2);

//     $file3 = rand(1000, 100000) . "-" . $_FILES['partner_pancard_back_img']['name'];
//     $file_loc3 = $_FILES['partner_pancard_back_img']['tmp_name'];
//     $folder3 = "upload/";
//     $new_file_name3 = strtolower($file3);
//     $final_file3 = str_replace(' ', '-', $new_file_name3);
 

//  $partner_edit = Partners::where('distributor_id', $request-> distributor_id)->first();
//  $partner_edit->emp_id = $request->emp_id;
//  $partner_edit->partner_name = $request->partner_name;
//  $partner_edit->partner_phone = $request->partner_phone;
//  $partner_edit->partner_whatsapp = $request->partner_whatsapp;
//  $partner_edit->partner_email = $request->partner_email;
//  $partner_edit->partner_door = $request->partner_door;
//  $partner_edit->partner_street = $request->partner_street;
//  $partner_edit->partner_village = $request->partner_village;
//  $partner_edit->partner_district = $request->partner_district;
//  $partner_edit->partner_state = $request->partner_state;
//  $partner_edit->partner_aadhar_front_img = $final_file;
//  $partner_edit->partner_aadhar_back_img = $final_file1;
//  $partner_edit->partner_pancard_front_img = $final_file2;
//  $partner_edit->partner_pancard_back_img = $final_file3;

//  move_uploaded_file($file_loc, $folder . $final_file);
//  move_uploaded_file($file_loc1, $folder1 . $final_file1);
//  move_uploaded_file($file_loc2, $folder2 . $final_file2);
//  move_uploaded_file($file_loc3, $folder3 . $final_file3);
//  $partner_edit->save();

//       } else {
//  $partner_edit = Partners::where('distributor_id', $request->distributor_id)->first();
//  $partner_edit->emp_id = $request->emp_id;
//  $partner_edit->partner_name = $request->partner_name;
//  $partner_edit->partner_phone = $request->partner_phone;
//  $partner_edit->partner_whatsapp = $request->partner_whatsapp;
//  $partner_edit->partner_email = $request->partner_email;
//  $partner_edit->partner_door = $request->partner_door;
//  $partner_edit->partner_street = $request->partner_street;
//  $partner_edit->partner_village = $request->partner_village;
//  $partner_edit->partner_district = $request->partner_district;
//  $partner_edit->partner_state = $request->partner_state;
//  $partner_edit->save();
//     }
 
//      return response()->json(['success' => 200, 'data' => $partner_edit, 'message' =>  'Partner details updated successfully']);

//     }
    
    public function partner_edit(Request $request)
{
    if ($request->hasFile('partner_aadhar_front_img') &&
        $request->hasFile('partner_aadhar_back_img') &&
        $request->hasFile('partner_pancard_front_img') &&
        $request->hasFile('partner_pancard_back_img')) {

        $folder = "upload/";

        // Handle file uploads
        $final_file = null;
        if ($request->hasFile('partner_aadhar_front_img')) {
            $file = $request->file('partner_aadhar_front_img');
            $final_file = time() . "-" . uniqid() . "." . $file->getClientOriginalExtension();
            $file->move($folder, $final_file);
        }

        $final_file1 = null;
        if ($request->hasFile('partner_aadhar_back_img')) {
            $file1 = $request->file('partner_aadhar_back_img');
            $final_file1 = time() . "-" . uniqid() . "." . $file1->getClientOriginalExtension();
            $file1->move($folder, $final_file1);
        }

        $final_file2 = null;
        if ($request->hasFile('partner_pancard_front_img')) {
            $file2 = $request->file('partner_pancard_front_img');
            $final_file2 = time() . "-" . uniqid() . "." . $file2->getClientOriginalExtension();
            $file2->move($folder, $final_file2);
        }

        $final_file3 = null;
        if ($request->hasFile('partner_pancard_back_img')) {
            $file3 = $request->file('partner_pancard_back_img');
            $final_file3 = time() . "-" . uniqid() . "." . $file3->getClientOriginalExtension();
            $file3->move($folder, $final_file3);
        }

        // Update partner record
        $partner_edit = Partners::where('distributor_id', $request->distributor_id)->first();
        if ($partner_edit) {
            $partner_edit->emp_id = $request->emp_id;
            $partner_edit->partner_name = $request->partner_name;
            $partner_edit->partner_phone = $request->partner_phone;
            $partner_edit->partner_whatsapp = $request->partner_whatsapp;
            $partner_edit->partner_email = $request->partner_email;
            $partner_edit->partner_door = $request->partner_door;
            $partner_edit->partner_street = $request->partner_street;
            $partner_edit->partner_village = $request->partner_village;
            $partner_edit->partner_district = $request->partner_district;
            $partner_edit->partner_state = $request->partner_state;

            // Assign new file names only if a file was uploaded
            if ($final_file) $partner_edit->partner_aadhar_front_img = $final_file;
            if ($final_file1) $partner_edit->partner_aadhar_back_img = $final_file1;
            if ($final_file2) $partner_edit->partner_pancard_front_img = $final_file2;
            if ($final_file3) $partner_edit->partner_pancard_back_img = $final_file3;

            $partner_edit->save();
        }

     return response()->json(['success' => 200, 'data' => $partner_edit, 'message' =>  'Partne updated successfully']);
    }

    return redirect()->back()->with('error', 'Please upload all required files.');
}

    
    public function goodown_edit(Request $request)
    {
     
        $goodown_edit = Goodowns::where('distributor_id', $request->distributor_id)->first();
        $goodown_edit->emp_id = $request->emp_id;
        $goodown_edit->goodowns_name = $request->goodowns_name;
        $goodown_edit->goodowns_phone = $request->goodowns_phone;
        $goodown_edit->goodowns_building = $request->goodowns_building;
        $goodown_edit->goodowns_door = $request->goodowns_door;
        $goodown_edit->goodowns_street = $request->goodowns_street;
        $goodown_edit->goodowns_village = $request->goodowns_village;
        $goodown_edit->goodowns_district = $request->goodowns_district;
        $goodown_edit->goodowns_state = $request->goodowns_state;
        $goodown_edit->goodowns_location = $request->goodowns_location;
        $goodown_edit->status = 0;
        $goodown_edit->save();
 
     return response()->json(['success' => 200, 'data' => $goodown_edit, 'message' =>  'Goodown details updated successfully']);

    }
    
      public function bank_edit(Request $request)
    {
     
        $bank_edit = Goodowns::where('distributor_id', $request->distributor_id)->first();
        $bank_edit->emp_id = $request->emp_id;
        $bank_edit->goodowns_name = $request->goodowns_name;
        $bank_edit->goodowns_phone = $request->goodowns_phone;
        $bank_edit->goodowns_building = $request->goodowns_building;
        $bank_edit->goodowns_door = $request->goodowns_door;
        $bank_edit->goodowns_street = $request->goodowns_street;
        $bank_edit->goodowns_village = $request->goodowns_village;
        $bank_edit->goodowns_district = $request->goodowns_district;
        $bank_edit->goodowns_state = $request->goodowns_state;
        $bank_edit->goodowns_location = $request->goodowns_location;
        $bank_edit->status = 0;
        $bank_edit->save();
 
     return response()->json(['success' => 200, 'data' => $bank_edit, 'message' =>  'Bank details updated successfully']);

    }
    
      public function infrastructure_edit(Request $request)
    {
        
        $infrastructure_edit = Infrastructures::where('distributor_id', $request->distributor_id)->first();
        $infrastructure_edit->emp_id = $request->emp_id;
        $infrastructure_edit->district_name = $request->district_name;
        $infrastructure_edit->area = $request->area;
        $infrastructure_edit->beat = $request->beat;
        $infrastructure_edit->infrastructures_wheelers = $request->infrastructures_wheelers;
        $infrastructure_edit->infrastructures_tricycle = $request->infrastructures_tricycle;
        $infrastructure_edit->infrastructures_officeworker = $request->infrastructures_officeworker;
        $infrastructure_edit->infrastructures_salesman = $request->infrastructures_salesman;
        $infrastructure_edit->infrastructures_routes = $request->infrastructures_routes;
        $infrastructure_edit->infrastructures_serviced = $request->infrastructures_serviced;
        $infrastructure_edit->infrastructures_modern = $request->infrastructures_modern;
        $infrastructure_edit->status = 0;
        $infrastructure_edit->save();
       
 
     return response()->json(['success' => 200, 'data' => $infrastructure_edit, 'message' =>  'Infrastructure details updated successfully']);

    }
    
      public function documents_edit(Request $request)
    {
        
         if ($request->documents_gst_image != null && $request->documents_name_image != null ) {

    $file = rand(1000, 100000) . "-" . $_FILES['documents_gst_image']['name'];
    $file_loc = $_FILES['documents_gst_image']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);  

    $file1 = rand(1000, 100000) . "-" . $_FILES['documents_name_image']['name'];
    $file_loc1 = $_FILES['documents_name_image']['tmp_name'];
    $folder1 = "upload/";
    $new_file_name1 = strtolower($file1);
    $final_file1 = str_replace(' ', '-', $new_file_name1);

 

        $documents_edit = Documents::where('distributor_id', $request-> distributor_id)->first();
        $documents_edit->emp_id = $request->emp_id;
        $documents_edit->documents_date = $request->documents_date;
        $documents_edit->documents_gst = $request->documents_gst;
        $documents_edit->documents_gst_image = $final_file;
        $documents_edit->documents_name = $request->documents_name;
        $documents_edit->documents_name_image= $final_file1;
        move_uploaded_file($file_loc, $folder . $final_file);
        move_uploaded_file($file_loc1, $folder1 . $final_file1);
        $documents_edit->save();


      } else {
       $documents_edit = Documents::where('distributor_id', $request->distributor_id)->first();
       $documents_edit->emp_id = $request->emp_id;
       $documents_edit->documents_date = $request->documents_date;
       $documents_edit->documents_gst = $request->documents_gst;
       $documents_edit->documents_name = $request->documents_name;
       $documents_edit->save();
    }
       
 
     return response()->json(['success' => 200, 'data' => $documents_edit, 'message' =>  'Documents details updated successfully']);

    }
    
       public function current_dealing_edit(Request $request)
    {
        
         $current_dealing_edit = Currents::where('distributor_id', $request->distributor_id)->first();
         $current_dealing_edit->emp_id = $request->emp_id;
         $current_dealing_edit->currents_company = $request->currents_company;
         $current_dealing_edit->currents_product = $request->currents_product;
         $current_dealing_edit->currents_market = $request->currents_market;
         $current_dealing_edit->currents_rds_market = $request->currents_rds_market;
         $current_dealing_edit->currents_turnover = $request->currents_turnover;
         $current_dealing_edit->status = 0;
         $current_dealing_edit->save();
       
 
     return response()->json(['success' => 200, 'data' => $current_dealing_edit, 'message' =>  'Current Dealing details updated successfully']);

    }
    
    
          public function e_signature_edit(Request $request)
    {
        
        $file = rand(1000, 100000) . "-" . $_FILES['esignatures_1']['name'];
        $file_loc = $_FILES['esignatures_1']['tmp_name'];
        $folder = "upload/";
        $new_file_name = strtolower($file);
        $final_file = str_replace(' ', '-', $new_file_name);



        $e_signature_edit = Esignaturs::where('distributor_id', $request->distributor_id)->first();
        $e_signature_edit->emp_id = $request->emp_id;
        $e_signature_edit->esignatures_1 = $final_file;
        $e_signature_edit->person_1 = $request->person_1;
        $e_signature_edit->status = 0;
        move_uploaded_file($file_loc, $folder . $final_file);
        $e_signature_edit->save(); 
       
 
     return response()->json(['success' => 200, 'data' => $e_signature_edit, 'message' =>  'E-Signature details updated successfully']);

    }
    
       public function photos_edit(Request $request)
    {
        
    if ($request->photos_gst_board != null && $request->photos_outlet_photos != null ) {

    $file = rand(1000, 100000) . "-" . $_FILES['photos_gst_board']['name'];
    $file_loc = $_FILES['photos_gst_board']['tmp_name'];
    $folder = "upload/";
    $new_file_name = strtolower($file);
    $final_file = str_replace(' ', '-', $new_file_name);  

    $file1 = rand(1000, 100000) . "-" . $_FILES['photos_outlet_photos']['name'];
    $file_loc1 = $_FILES['photos_outlet_photos']['tmp_name'];
    $folder1 = "upload/";
    $new_file_name1 = strtolower($file1);
    $final_file1 = str_replace(' ', '-', $new_file_name1);

 

    $photos_edit = Photos::where('distributor_id', $request-> distributor_id)->first();
    $e_signature_edit->emp_id = $request->emp_id;
    $photos_edit->photos_gst_board = $final_file;
    $photos_edit->photos_outlet_photos = $final_file1;
    move_uploaded_file($file_loc, $folder . $final_file);
    move_uploaded_file($file_loc1, $folder1 . $final_file1);
    $photos_edit->save();
    } else {
    $photos_edit = Photos::where('distributor_id', $request-> distributor_id)->first();

    }
       
 
     return response()->json(['success' => 200, 'data' => $photos_edit, 'message' =>  'E-Signature details updated successfully']);

    }
       public function meeting_notifications(Request $request)
    {
       
    $meeting_rsm = Team_meetings::where('emp_id', $request->id)
    ->where('user_type', $request->user_type)
    ->where('status', 0)
    ->get()
    ->toArray();

    $claims = Claims::where('emp_id', $request->id)
    ->where('user_type', $request->user_type)
    ->where('status', 0)
    ->get()
    ->toArray();
    $Leaves = Leaves::where('lid', $request->id)
    ->where('status', 0)
    ->get()
    ->toArray();

$final = array_merge($meeting_rsm, $claims,$Leaves);
// return response()->json($final);


     return response()->json(['success' => 200, 'data' => $final, 'message' =>'Rsm Meeting']);

    }
    
    
    function getAccessToken()
    {
        // return "pp";
        $keyFile = 'https://aegiiz.com/refined_oil/google-services.json';

        $jsonKey = json_decode(file_get_contents($keyFile), true);

        $header = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $now = time();
        $claimSet = base64_encode(json_encode([
            'iss' => $jsonKey['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]));

        $signatureInput = $header . '.' . $claimSet;
        $signature = '';
        openssl_sign($signatureInput, $signature, $jsonKey['private_key'], 'SHA256');
        $jwt = $signatureInput . '.' . base64_encode($signature);

        $url = 'https://oauth2.googleapis.com/token';
        $data = [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ];

        $options = [
            'http' => [
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data),
            ],
        ];
        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        $response = json_decode($result, true);

        return $response['access_token'];
}

    // public function login_history(Request $request)
    // {
    //     $login_history = Punchins::where('emp_id',$request->emp_id)->where('user_type',$request->user_type)->where('status',0)->get();
    //     $rsm_target = rsm_targets::where('status',0)->first();

    //   $login_history_data = [];
    //   foreach ($login_history as $employee) {
    //      $login_history_data[] = [
    //          'emp_id'=> $employee->emp_id,
    //         'punch_in_time'=> $employee->punch_in_time,
    //         'punch_out_time'=> $employee->punch_out_time,
    //         'target_outlet'=> $rsm_target->target_outlet,
    //         'completed_status'=> $rsm_target->completed_status,
           
            
    //      ];
    // }
    //     return response()->json(['success' => 200, 'data' => $login_history_data, 'message' =>'Login History']);

        
    // }
     public function login_history(Request $request)
{
   if ($request->user_type === 'RSM')
    {
   
$sr_logins = Employees::where('emp_id', $request->emp_id)->where('status', 0)->get();

$sr_login_data = [];

$today = Carbon::today()->toDateString();

$target_count = rsm_targets::whereDate('date', $today)->where('status', 0)->first();

$closed_count = Owners::whereDate('created_at', $today)->where('status', 0)->where('emp_id', $request->emp_id) ->count();

$target_outlet = $target_count->target_outlet ?? 0; 

foreach ($sr_logins as $employee) {
    $punchin = Punchins::where('emp_id', $employee->emp_id)
                ->where('status', 0)
                ->latest('punch_in_time')
                ->first();

    $sr_login_data[] = [
        'date' => $punchin ? Carbon::parse($punchin->punch_in_time)->format('d-m-Y') : null, // Correct format
        'emp_id' => $employee->emp_id,
        'punchin' => $punchin ? Carbon::parse($punchin->punch_in_time)
                                ->setTimezone('Asia/Kolkata')
                                ->format('h:i:s A') : null,
        'punchout' => $punchin && $punchin->punch_out_time 
                        ? Carbon::parse($punchin->punch_out_time)
                                ->setTimezone('Asia/Kolkata')
                                ->format('h:i:s A') 
                        : null,
        'target_outlet' => $target_outlet,
        'distributor_count' => $closed_count,
    ];
}

return response()->json([
    'success' => 200,
    'data' => $sr_login_data,
    'message' => 'RSM Person'
]);

    }else{
        
        $sr_logins = So_employees::where('emp_id', $request->emp_id)->where('status', 0)->get();

$sr_login_data = [];

$today = Carbon::today()->toDateString();

$target_count = Assign_srtasks::whereDate('date', $today)->where('status', 0)->first();

$closed_count = So_outlet_onboards::whereDate('created_at', $today)->where('status', 0)->where('emp_id', $request->emp_id) ->count();

$target_outlet = $target_count->target_outlet ?? 0; 

foreach ($sr_logins as $employee) {
    $punchin = Sr_punchs::where('emp_id', $employee->emp_id)
                ->where('status', 0)
                ->latest('punch_in_time')
                ->first();

    $sr_login_data[] = [
        'date' => $punchin ? Carbon::parse($punchin->punch_in_time)->format('d-m-Y') : null, // Correct format
        'emp_id' => $employee->emp_id,
        'punchin' => $punchin ? Carbon::parse($punchin->punch_in_time)
                                ->setTimezone('Asia/Kolkata')
                                ->format('h:i:s A') : null,
        'punchout' => $punchin && $punchin->punch_out_time 
                        ? Carbon::parse($punchin->punch_out_time)
                                ->setTimezone('Asia/Kolkata')
                                ->format('h:i:s A') 
                        : null,
        'target_outlet' => $target_outlet,
        'closed_target' => $closed_count,
    ];
}
      
    return response()->json(['success' => 200,'data' => $sr_login_data,'message' => 'SR Person']);
    }

}
  public function employees_attendance(Request $request)
{
   if ($request->user_type === 'RSM')
    {
   
$rsm_logins = Employees::where('emp_id', $request->emp_id)->where('status', 0)->get();

$rsm_login_data = [];

   $today = Carbon::today()->toDateString();

$target_count = rsm_targets::whereDate('date', $today)->where('status', 0)->first();
$target_outlet = $target_count->target_outlet ?? 0; 

foreach ($rsm_logins as $employee) {
    $punchin = Punchins::whereDate('created_at', $today)->where('emp_id', $employee->emp_id)->where('status', 0)->first(); 
    $distributor = rsm_targets::whereDate('date', $today)->where('emp_id', $employee->emp_id)->where('status', 0)->first();
    $rsm_login_data[] = [
        'emp_id' => $employee->emp_id,
        // 'distributor' => $employee->distributor,
        'target_outlet' => $employee->target_outlet,
        'image' => $employee->image,
        'name' => $employee->name,
        'date' => $punchin ? Carbon::parse($punchin->punch_in_time)->format('d-m-y') : null,
        'time' => $punchin ? Carbon::parse($punchin->punch_in_time)->setTimezone('Asia/Kolkata') ->format('h:i:s A') : null,
        'target_outlet' => $target_outlet,
    ];
}

return response()->json([
    'success' => 200,
    'data' => $rsm_login_data,
    'message' => 'RSM Person'
]);

    }else{
        
        
        $sr_logins = So_employees::where('emp_id', $request->emp_id)->where('status', 0)->get();

$sr_login_data = [];

   $today = Carbon::today()->toDateString();

$target_count = Assign_srtasks::whereDate('date', $today)->where('status', 0)->first();
$target_outlet = $target_count->target_outlet ?? 0; 

$sr_login_data = [];

foreach ($sr_logins as $employee) {
    $punchin = Sr_punchs::whereDate('created_at', $today)->where('emp_id', $employee->emp_id)->where('status', 0)->first();
    $assignedDistributor = Assign_srtasks::whereDate('date', $today)->where('emp_id', $employee->emp_id)->where('status', 0)->first();
    $order_pdfs = disributor_order_pdfs::whereDate('created_at', $today)->where('distributor_id', $assignedDistributor->distributor_id ?? null)
                                        ->where('status', 0)
                                        ->pluck('product_pdf'); // Get only the product PDFs
 $assigned_Distributor = Assign_srtasks::where('emp_id', $employee->emp_id)->where('status', 0)->first();


    $sr_login_data[] = [
        'emp_id' => $employee->emp_id,
        'distributor' => $assigned_Distributor->distributor ?? null,
        'product_pdf' => $order_pdfs, // Multiple PDFs
        'image' => $employee->image,
        'name' => $employee->name,
        'date' => $punchin ? Carbon::parse($punchin->punch_in_time)->format('d-m-y') : null,
        'time' => $punchin ? Carbon::parse($punchin->punch_in_time)->setTimezone('Asia/Kolkata')->format('h:i:s A') : null,
        'target_outlet' => $target_outlet,
    ];
}


return response()->json([
    'success' => 200,
    'data' => $sr_login_data,
    'message' => 'SR Person'
]);
        
        
    
    }

}


public function attendanceSummary(Request $request)
{
    // Validate request

    // Define month name-to-number mapping
    $monthMapping = [
        'january' => 1, 'february' => 2, 'march' => 3, 'april' => 4,
        'may' => 5, 'june' => 6, 'july' => 7, 'august' => 8,
        'september' => 9, 'october' => 10, 'november' => 11, 'december' => 12
    ];

    // Validate request
    $request->validate([
        'emp_id' => 'required',
        'user_type' => 'required|string',
        'year' => 'nullable|integer|min:2000|max:' . date('Y'), // Year must be between 2000 and current year
        'month' => 'nullable|string', // Allow month name
    ]);

    $emp_id = $request->emp_id;
    $year = $request->year ?? date('Y'); // Default to current year if not provided
    $month = strtolower($request->month ?? date('F')); // Convert to lowercase to match keys

    // Convert month name to number if necessary
    if (isset($monthMapping[$month])) {
        $month = $monthMapping[$month]; // Convert to numeric month
    } elseif (!is_numeric($month) || $month < 1 || $month > 12) {
        return response()->json(['error' => 'Invalid month value'], 400);
    }

    // Select the correct model based on user_type
    $punchModel = $request->user_type === 'RSM' ? new Punchins() : new Sr_punchs();

    // Define start and end date based on year & month
    $start_date = Carbon::create($year, $month, 1)->startOfMonth();
    $end_date = Carbon::create($year, $month, 1)->endOfMonth();

    // Set total working days (fixed 25 days per month)
    $total_working_days = 25;

    // Fetch punch-in records for the selected period
    $attendances = $punchModel->where('emp_id', $emp_id)
        ->whereBetween('created_at', [$start_date, $end_date])
        ->get();

    // Get unique present dates
    $present_dates = $attendances->map(fn($punch) => Carbon::parse($punch->created_at)->format('Y-m-d'))
        ->unique()
        ->toArray();

    // Calculate absences
    $total_present_days = count($present_dates);
    $total_absences = max(0, $total_working_days - $total_present_days);

    return response()->json([
        'success' => 200,
        'data' => [
            'user_type' => $request->user_type,
            'year' => $year,
            'month' => ucfirst(array_search($month, $monthMapping)), // Convert back to month name
            'total_present_days' => $total_present_days,
            'total_absences' => $total_absences,
            'total_lop' => $total_absences,
        ],
        'message' => "{$request->user_type} Attendance Report for " . ucfirst(array_search($month, $monthMapping)) . " $year"
    ]);


}



public function leave_history(Request $request)
{
    $leave_history = Leaves::where('user_type',$request->user_type)->where('emp_id',$request->emp_id)->where('status',0)->get();
    return response()->json(['success' => 200,'data' => $leave_history,'message' => 'Leave History']);
}

public function raise_issue(Request $request)
{
    $raise_issue = new Raise_issues();
    $raise_issue->emp_id = $request->emp_id;
    $raise_issue->title = $request->title;
    $raise_issue->content = $request->content;
    $raise_issue->user_type = $request->user_type;
    $raise_issue->status = 0;
    $raise_issue->save();
    return response()->json(['success' => 200,'data' => $raise_issue,'message' => 'Raise Issue Successfully Added']);
    
}

public function sr_meeting(Request $request)
{
  
    
     $adminid = Employees::where('user_type',"RSM")->where('emp_id',$request->emp_id)->where('status', 0)->first();
     if (!$adminid) {
    die('Error: Admin not found');
}

$title = "Refined Oil";
$message = "Meeting has been Scheduled!";
 $fcm_token = "$adminid->fcm_token";
$bearerToken = $this->getAccessToken();

// Save Notification to Database
$notification = new rsm_notifications();
$notification->emp_id = $adminid->id;
$notification->title = $title;
$notification->message = $message;
$notification->status = 0;
$notification->save();

    $sr_meeting = new Sr_meetings();
    $sr_meeting->lid = $adminid->id;
    $sr_meeting->emp_id = $request->emp_id;
    $sr_meeting->admin = $request->admin;
    $sr_meeting->time = $request->time;
    $sr_meeting->date = $request->date;
    $sr_meeting->meeting_link = $request->meeting_link;
    $sr_meeting->msg  = $message;
    $sr_meeting->platform = $request->platform;
    $sr_meeting->user_type = "SR";
    $sr_meeting->status = 0;
    $sr_meeting->save();

// Firebase Cloud Messaging URL
$path_to_fcm = 'https://fcm.googleapis.com/v1/projects/refined-oil/messages:send';

$fields = [
    'message' => [
        'token' => $fcm_token,
        'notification' => [
            'title' => $title,
            'body' => $message, // Removed duplicate 'title'
        ],
        'data' => [
            'title' => $title,
            'body' => $message,
            'sound' => 'default',
            'icon' => '',
            'screen' => 'notification',
        ]
    ]
];

$headers = [
    'Authorization: Bearer ' . $bearerToken,
    'Content-Type: application/json'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $path_to_fcm);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

$result = curl_exec($ch);

if ($result === FALSE) {
    die('FCM Send Error: ' . curl_error($ch));
}

curl_close($ch);
    // }
   
    
    return response()->json(['success' => 200,'data' => $sr_meeting,'message' =>'SR Meeting Successfully Created']);
    
}

public function sr_meeting_list(Request $request)
{
    $sr_meeting_list = Sr_meetings::where('status',0)->get();
    return response()->json(['success' => 200,'data' => $sr_meeting_list,'message' => 'SR Meeting List']);

}

 public function working_status(Request $request)
{
    if (!$request->has('user_type')) {
        return response()->json(['success' => false, 'message' => 'user_type is required'], 200);
    }

    $currentMonth = now()->month;
    $currentYear = now()->year;

    // Count unique punch-in days (distinct working days)
    $workingCount = Sr_punchs::where('emp_id', $request->emp_id)
        ->where('user_type', $request->user_type)
        ->whereMonth('created_at', $currentMonth)
        ->whereYear('created_at', $currentYear)
        ->distinct()
        ->count(DB::raw('DATE(created_at)')); // Count unique dates

    // Count approved leaves in the current month
    $leaveCount = Leaves::where('emp_id', $request->emp_id)
        ->where('user_type', $request->user_type)
        ->where('leave_status', 'Approved')
        ->whereMonth('created_at', $currentMonth)
        ->whereYear('created_at', $currentYear)
        ->count();

    return response()->json([
        'success' => 200,
        'working_count' => $workingCount, // Unique working days
        'leave_count' => $leaveCount,
        'message' => 'Working Status for current month'
    ]);
}


   public function team_details(Request $request)
   {
       $rsm_team_details = Employees::where('status',0)->get();
       $admin_details = DB::table('admin')->where('status',0)->get();
       
       $rsm_team_details_data = [];
       foreach ($rsm_team_details as $employee) {
         $rsm_team_details_data[] = [
            'image'=> $employee->image,
            'name'=> $employee->name,
            'emp_id'=> $employee->emp_id,
            'user_type'=> $employee->user_type,
            'phone'=> $employee->phone,
           
            
         ];
    }
       
       return response()->json(['success' => 200,'rsm' => $rsm_team_details_data,'admin' => $admin_details,'message' => 'Team Details']);

   }
public function sr_leave_list(Request $request)
{
    $sr_leave_list = Leaves::join('so_employees', 'leaves.emp_id', '=', 'so_employees.emp_id') 
        ->where('leaves.leave_status', 'Approved')
        ->where('so_employees.user_type', 'SR') 
        ->where('leaves.status', 0) 
        ->select('leaves.date', 'so_employees.name', 'so_employees.image') 
        ->get();

    return response()->json([
        'success' => 200,
        'data' => $sr_leave_list,
        'message' => 'SR Leave List Details'
    ]);
}



public function sr_leave_team(Request $request)
{
    $today = Carbon::today();

    $leave_employees = Leaves::join('so_employees', 'leaves.emp_id', '=', 'so_employees.emp_id')
        ->where('leaves.leave_status', 'Approved')
        //  ->whereDate('leaves.date', $today)
        ->where('so_employees.user_type', 'SR')
        ->where('leaves.status', 0)
        ->select(
            'so_employees.emp_id',
            'so_employees.name',
            'so_employees.image',
             'so_employees.phone',
            DB::raw("'Leave' as status"),


        );

    $working_employees = Sr_punchs::join('so_employees', 'sr_punchs.emp_id', '=', 'so_employees.emp_id')
        ->whereDate('sr_punchs.created_at', $today)
        ->where('so_employees.user_type', 'SR')
        ->select(
            'so_employees.emp_id',
            'so_employees.name',
            'so_employees.image',
            'so_employees.phone',
            DB::raw("'Working' as status"),


        );

    $sr_team_list = $leave_employees->union($working_employees)->get();

    return response()->json([
        'success' => 200,
        'data' => $sr_team_list,
        'message' => 'SR Leave & Working List Details'
    ]);
}

public function sr_team_leave_request(Request $request)
{
    if (!$request->has('user_type')) {
        return response()->json(['success' => false, 'message' => 'user_type is required'], 400);
    }

    $user_type = $request->user_type;

    $sr_leave_list = Leaves::join('so_employees', 'leaves.emp_id', '=', 'so_employees.emp_id') 
        ->where('so_employees.user_type', $user_type) 
        ->where('leaves.status', 0) 
        ->select(
            'leaves.id',
            'leaves.emp_id',
            'so_employees.name',
            'so_employees.image',
            'leaves.leave_type',
            'leaves.reason',
            'leaves.half_day',
            'leaves.leave_status' // Include leave status in response
        ) 
        ->get();

    if ($sr_leave_list->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No leave requests found for the given user type.'
        ], 404);
    }

    $responseMessage = '';

    // Check leave status and set message accordingly
    if ($sr_leave_list->contains('leave_status', 'Approved')) {
        $responseMessage = 'Leave request has been Approved';
    } elseif ($sr_leave_list->contains('leave_status', 'Rejected')) {
        $responseMessage = 'Leave request has been Rejected';
    } else {
        $responseMessage = 'Leave request is still Pending';
    }

    return response()->json([
        'success' => 200,
        'data' => $sr_leave_list,
        'message' => $responseMessage
    ]);
}


  public function sr_team_leave_request_updated(Request $request){
      
      $sr_team_leave_request_updated = Leaves::where('emp_id',$request->emp_id)->where('id',$request->id)->where('status',0)->first();
      $sr_team_leave_request_updated->leave_status = $request->leave_status;
      $sr_team_leave_request_updated->status = 0;
      $sr_team_leave_request_updated->save();

      return response()->json(['success' => 200,'data' => $sr_team_leave_request_updated,'message' => 'SR Leave Updated']);
      
  }
 
 public function sales_team(Request $request)
{
    if (!$request->has('user_type')) {
        return response()->json(['success' => false, 'message' => 'user_type is required'], 200);
    }

    $user_type = $request->user_type;

    $sales_team = sr_punchs::join('so_employees', 'sr_punchs.emp_id', '=', 'so_employees.emp_id') 
        ->where('sr_punchs.status', 0)
        ->where('so_employees.user_type', $user_type) 
        ->select('sr_punchs.emp_id', 'so_employees.name', 'so_employees.image') 
        ->distinct() // Remove duplicate employees
        ->get();

    return response()->json(['success' => 200, 'data' => $sales_team, 'message' => 'Sales Team List']);
}

    public function sales_team_reports(Request $request)
    {
         if($request->user_type == "RSM"){
         $today = Carbon::today();
    //   $target_count = rsm_targets::whereDate('created_at', $today)
    // ->where('emp_id', $request->emp_id)
    // ->where('status', 0)
    // ->get()
    // ->map(function ($target) {
    //     return [
    //         'target_outlet' => $target->target_outlet,
    //     ];
    // });
     $target_count = rsm_targets::whereDate('created_at', $today)
    ->where('emp_id', $request->emp_id)
    ->where('status', 0)
    ->pluck('target_outlet');
         $closed_count = Owners::whereDate('created_at', $today)->where('status', 0)->where('emp_id', $request->emp_id) ->count();
         $new_shop_visit = disributor_order_pdfs::whereDate('created_at', $today)->where('status', 0)->where('emp_id', $request->emp_id) ->count();
         $amount = product_order_values::whereDate('created_at', $today)->where('status', 0)->where('emp_id', $request->emp_id)->sum('total_product_amount');
         }else{
         $today = Carbon::today();
         $target_count = Assign_srtasks::whereDate('created_at', $today)->where('emp_id',$request->emp_id)->where('status',0)->count();
         $closed_count = Owners::whereDate('created_at', $today)->where('status', 0)->where('emp_id', $request->emp_id) ->count();
         $new_shop_visit = outlet_distributor_stock_signatures::whereDate('created_at', $today)->where('status', 0)->where('emp_id', $request->emp_id) ->count();
         $amount = product_order_values::whereDate('created_at', $today)->where('status', 0)->where('emp_id', $request->emp_id)->sum('total_product_amount');
         }
         return response()->json(['success' => 200,'target_count' => $target_count,'completed' => $closed_count,'shop_visited' => $new_shop_visit,'amount' => $amount,'message' => 'Sales Team List']);
        
    }
  
   public function sr_member(Request $request)
  {
      
       if (!$request->has('user_type')) {
        return response()->json(['success' => false, 'message' => 'user_type is required'], 200);
    }

    $user_type = $request->user_type;

    $sr_member_data = sr_punchs::join('so_employees', 'sr_punchs.emp_id', '=', 'so_employees.emp_id') 
        ->where('sr_punchs.status',0)
        ->where('so_employees.user_type', $user_type) 
        ->where('sr_punchs.status', 0) 
        ->select('sr_punchs.id','sr_punchs.emp_id','sr_punchs.punch_in_time', 'so_employees.name', 'so_employees.image') 
        ->get();

    
      return response()->json(['success' => 200,'data' => $sr_member_data,'message' => 'SR List']);
  }
  
public function rsm_daily_reports(Request $request)
{
    if (!$request->has('emp_id')) {
        return response()->json(['success' => false, 'message' => 'emp_id is required'], 200);
    }

    $emp_id = $request->emp_id;

    $distributors = DB::table('stock_signatures')
        ->join('owners', 'stock_signatures.distributor_id', '=', 'owners.distributor_id')
        ->where('owners.emp_id', $emp_id)
        ->select('owners.distributor_id as distributor_id', 'owners.owner_name', 'owners.owner_door', 'owners.owner_street', 'owners.owner_village', 'owners.owner_district', 'owners.owner_state')
        ->distinct()
        ->get();

    return response()->json([
        'success' => 200,
        'data' => $distributors,
        'message' => 'RSM Distributor List'
    ]);
}

public function rsm_outlet_order_list(Request $request)
{
    if (!$request->has('emp_id')) {
        return response()->json(['success' => false, 'message' => 'emp_id is required'], 200);
    }

    $emp_id = $request->emp_id;

    $distributors = DB::table('distributor_stock_signatures')
        ->join('owners', 'distributor_stock_signatures.distributor_id', '=', 'owners.distributor_id')
        ->where('owners.emp_id', $emp_id)
        ->select(
            'owners.distributor_id as distributor_id', 
            'owners.owner_name', 
            'owners.owner_door', 
            'owners.owner_street', 
            'owners.owner_village', 
            'owners.owner_district', 
            'owners.owner_state'
        )
        ->distinct()
        ->get();

    return response()->json([
        'success' => 200,
        'data' => $distributors,
        'message' => $distributors->isNotEmpty() ? 'RSM Distributor List' : 'No distributors found'
    ]);
}
 public function salary_slip(Request $request)
{
    if (!$request->has(['emp_id', 'user_type', 'year', 'month'])) {
        return response()->json(['success' => false, 'message' => 'emp_id, user_type, year, and month are required'], 200);
    }

    // Month mapping
    $monthNames = [
        '1' => 'January', '2' => 'February', '3' => 'March', '4' => 'April', 
        '5' => 'May', '6' => 'June', '7' => 'July', '8' => 'August', 
        '9' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
    ];

    // Ensure month is a string and check if it's numeric
    $monthValue = trim($request->month);

    if (is_numeric($monthValue)) {
        $formattedMonth = $monthNames[$monthValue] ?? null; // Convert number to name
    } else {
        $formattedMonth = ucfirst(strtolower($monthValue)); // Ensure correct capitalization
    }

    // If month is invalid, return an error
    if (!$formattedMonth || !in_array($formattedMonth, $monthNames)) {
        return response()->json(['success' => false, 'message' => 'Invalid month provided'], 200);
    }

    // Create "YYYY-Month" format
    $yearMonth = $request->year . '-' . $formattedMonth;

    // Query the database
    $salary_slip = Salary_slips::where('emp_id', $request->emp_id)
        ->where('user_type', $request->user_type)
        ->where('month', $yearMonth) // Matching format "YYYY-Month"
        ->where('status', 0)
        ->get();

    return response()->json([
        'success' => 200,
        'data' => $salary_slip,
        'message' => $salary_slip->isNotEmpty() ? 'Salary Slips Found' : 'No Salary Slips Found'
    ]);
}

  public function rsm_sales_order_list(Request $request)
{
    
$emp_id = $request->emp_id;
$prefix = substr($emp_id, 0, 3); // Extracts "RSM"

// echo ; // Output: RSM

    
    if($prefix == "RSM")
    {
        // return "oo";
        if (!$request->has('emp_id')) {
        return response()->json(['success' => false, 'message' => 'emp_id is required'], 200);
    }
    
    
$emp_id = $request->emp_id;

// Fetch distributor order PDFs
$distributor_order_pdfs = disributor_order_pdfs::where('emp_id', $emp_id)->get();

$final = []; // Array to store results

foreach ($distributor_order_pdfs as $data) {
    // Fetch related records
    $owner = Owners::where('distributor_id', $data->distributor_id)
        ->first();
    
    $employee = Employees::where('emp_id', $data->emp_id)->first();
    
    $product_order = product_order_values::where('emp_id', $emp_id)
        ->where('distributor_id', $data->distributor_id)
        ->first();

    // Store data properly
    $final[] = [
        'owner_name' => $owner->owner_name ?? null,
        'owner_door' => $owner->owner_door ?? null,
        'owner_street' => $owner->owner_street ?? null,
        'owner_village' => $owner->owner_village ?? null,
        'owner_district' => $owner->owner_district ?? null,
        'owner_state' => $owner->owner_state ?? null,
        'total_product_amount' => $product_order->total_product_amount ?? 0,
        'product_pdf' => $data->product_pdf ?? null,
        'visitor_name' => $employee->name ?? null,
        'data' => $data->created_at ?? null,
        'pending' => "pending",
    ];
}
    }else{
      
        if (!$request->has('emp_id')) {
        return response()->json(['success' => false, 'message' => 'emp_id is required'], 200);
    }

$emp_id = $request->emp_id;

// Fetch distributor order PDFs
$distributor_order_pdfs = disributor_order_pdfs::where('emp_id', $emp_id)->get();

$final = []; // Array to store results

foreach ($distributor_order_pdfs as $data) {
    // Fetch related records
    $owner = So_outlet_onboards::where('outletdistributor_id', $data->outletdistributor_id)
        ->first();
    
    $employee = So_employees::where('emp_id', $data->emp_id)->first();
    
    $product_order = product_order_values::where('emp_id', $emp_id)
        ->where('outletdistributor_id', $data->outletdistributor_id)
        ->first();

    // Store data properly
    $final[] = [
        'owner_name' => $owner->owner_name ?? null,
        'outlet_name' => $owner->outlet_name ?? null,
        'total_product_amount' => $product_order->total_product_amount ?? 0,
        'product_pdf' => $data->product_pdf ?? null,
        'visitor_name' => $employee->name ?? null,
        'data' => $data->created_at ?? null,
        'pending' => "pending",
    ];
}


    }

    return response()->json([
        'success' => 200,
        'data' => $final,
        'message' =>"data Successfully"
    ]);
}

public function active_outlet(Request $request)
{
    // Fetch all outlets with status 0
    $outlet_owner = So_outlet_onboards::where('emp_id', $request->emp_id)->where('status', 0)->get();
    $outlet_models = Outlet_onbordmodels::where('emp_id', $request->emp_id)->where('status', 0)->get(); // Fetch models collection

    $outlet_count = $outlet_owner->count();

    $owners_data = [];

    foreach ($outlet_owner as $owner) {
        // Find the corresponding outlet model
        $outlet_model = $outlet_models->where('outletdistributor_id', $owner->outletdistributor_id)->first();

        $owners_data[] = [
            'outletdistributor_id' => $owner->outletdistributor_id,
            'outlet_name'     => $owner->outlet_name,
            'outlet_type'     => $owner->outlet_type,
            'owner_name'      => $owner->owner_name,
            'taegetedshop'    => $outlet_model->taegetedshop ?? null,
            'outlet_type'     => $outlet_model->outlet_type ?? null,
            'area'           => $outlet_model->area ?? null,
            'beat_no'        => $outlet_model->beat_no ?? null,
            'district'       => $outlet_model->district ?? null,
        ];
    }

    return response()->json([
        'success' => 200,
        'total' => $outlet_count,
        'data' => $owners_data, 
        'message' => 'View Outlet'
    ]);
}

public function target_outlet_count(Request $request)
{
    
    $target_outlet_count = So_outlet_onboards::where('emp_id', $request->emp_id)->where('status', 0)->count();
   
    return response()->json([
        'success' => 200,
        'data' => $target_outlet_count,
        'message' => 'Target Outlet Count'
    ]);
}

  
}