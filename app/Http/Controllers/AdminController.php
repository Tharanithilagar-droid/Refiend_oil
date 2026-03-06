<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Owners;
use App\Models\Partners;
use App\Models\Goodowns;
use App\Models\Salary_slips;
use App\Models\Banks;
use App\Models\disributor_order_pdfs;
use App\Models\Documents;
use App\Models\Infrastructures;
use App\Models\Currents;
use App\Models\Esignaturs;
use App\Models\distributor_stock_repots;
use App\Models\outlet_product_stock_saves;
use App\Models\disributor_stockorder_pdfs;
use App\Models\Photos;
use Carbon\Carbon;
use App\Models\Raise_issues;
use App\Models\d_stockupdates;
use App\Models\Schemes;
use App\Models\Products;
use App\Models\Employees;
use App\Models\So_employees;
use App\Models\Leaves;
use App\Models\rsm_notifications;
use App\Models\Attandances;
use App\Models\Beat_lists;
use App\Models\Attendance_leaves;
use App\Models\Claims;
use App\Models\Rsm_leaves;
use App\Models\Districts;
use App\Models\Assign_srtasks;
use App\Models\Punchins;
use App\Models\Sr_punchs;
use App\Models\stock_signatures;
use App\Models\stock_details;
use App\Models\stock_detail_outlets;
use App\Models\order_list_outlets;
use App\Models\Oulet_claimes;
use App\Models\Outlet_schemes;
use App\Models\Outlet_signatures;
use App\Models\Team_meetings;
use App\Models\Forgot_otp;
use App\Models\product_order_saves;
use App\Models\customers_details;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Register;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Areas;
use App\Models\rsm_targets;

class AdminController extends Controller
{
    ///owner_details......
    public function owner_details1()
    {

        $owner_detail = Owners::where('status', 0)->get();
        // return $owner_detail;

        return view('Admin.owner_details', compact('owner_detail'));
    }

    public function details($id)
    {
        // return $id;
        $details = Owners::where('distributor_id', $id)->get();
        return view('Admin.details', compact('details'));
    }

    public function owners1($id)
    {

        // $owner_detail = Owners::where('status', 0)->get();
        $owner_detail = Owners::where('distributor_id', $id)->get();
        // return $owner_detail;

        return view('Admin.owners', compact('owner_detail'));
    }


    ///partner_details......
    public function partners1($id)
    {
        $partners_detail = Partners::where('distributor_id', $id)->get();
        return view('Admin.partners', compact('partners_detail'));
    }

    ///goodowns_details......
    public function goodowns1($id)
    {
        $goodowns_detail =  Goodowns::where('distributor_id', $id)->get();
        return view('Admin.goodowns', compact('goodowns_detail'));
    }

    ///banks-details......
    public function banks1($id)
    {
        $banks_detail =  Banks::where('distributor_id', $id)->get();
        return view('Admin.banks', compact('banks_detail'));
    }

    ///Infrastructure-details......
    public function infrastructures1($id)
    {
        $infrastructures_detail =  Infrastructures::where('distributor_id', $id)->get();
        return view('Admin.infrastructures', compact('infrastructures_detail'));
    }

    ///documents-details......
    public function documents1($id)
    {
        $documents_detail =  Documents::where('distributor_id', $id)->get();
        return view('Admin.documents', compact('documents_detail'));
    }

    ///currents-details......
    public function currents_dealing1($id)
    {
        $currents_dealing =  Currents::where('distributor_id', $id)->get();
        return view('Admin.currents_dealing', compact('currents_dealing'));
    }

    ///currents-details......
    public function esignatures1($id)
    {
        $esignaturs_detail =  Esignaturs::where('distributor_id', $id)->get();
        return view('Admin.esignatures', compact('esignaturs_detail'));
    }

    ///currents-details......
    public function photos1($id)
    {
        $photos_detail =  Photos::where('distributor_id', $id)->get();
        return view('Admin.photos', compact('photos_detail'));
    }

    ///stock-distributor-details......
    public function stock_distributor1()
    {

        $d_stockupdate = d_stockupdates::where('status', 0)->get();
        // return $owner_detail;

        return view('Admin.stock_distributor', compact('d_stockupdate'));
    }

    public function scheme1()
    {

        $scheme = Schemes::where('status', 0)->get();
        return view('distributor.scheme', compact('scheme'));
    }


    public function add_scheme1()
    {
        // $data = Beat_lists::where('status', 0)->get();
        // $scheme = Areas::where('status', 0)->get();
        // $data1 = Owners::where('status', 0)->get();

        return view('Admin.add_scheme');
    }

    public function save_scheme1(Request $request)
    {
        //   $request->validate([

        //     'file' => 'required|mimes:jpg,png,jpeg,gif,svg,pdf,doc,docx',
        //     'beat' => 'required',
        //     'area' => 'required',
        //     'district' => 'required',
        //     'owner_name' => 'required'
        // ]);

        $var = 'upload/';
        if ($fileup = $request->file('file')) {
            $postImage = date('YmdHis') . "." . uniqid() . "." . $fileup->getClientOriginalExtension();
            $fileup->move($var, $postImage);
            $final_file = "$postImage";
        } else {
            $final_file = $request->fileup;
        }
        $scheme = new Schemes();
        $scheme->title = $request->title;
        $scheme->file = $final_file;
        $scheme->status = 0;
        $scheme->save();

        return redirect('scheme');
    }
    //edit scheme
    public function edit_scheme($id)
    {
        $admin = Schemes::where('id', $id)->first();
        // $data = Beat_lists::where('status', 0)->get();
        // $data = Beat_lists::where('status', 0)->get();
        //  $dataa = Beat_lists::where('status', 0)->get();
        //   $data1 = Owners::where('status', 0)->get();
        return view('distributor.edit_scheme', compact('admin'));
    }

    public function update_scheme(Request $request)
    {

        if ($request->file != null) {

            $file = rand(1000, 100000) . "-" . $_FILES['file']['name'];
            $file_loc = $_FILES['file']['tmp_name'];
            $folder = "upload/";
            $new_file_name = strtolower($file);
            $final_file = str_replace(' ', '-', $new_file_name);

            $admin = Schemes::where('id', $request->id)->first();

            $admin->title = $request->title;
            //     $admin->area = $request->area; 
            //     $admin->district = $request->district;
            //     $admin->distributor = $request->distributor;
            $admin->file = $final_file;
            move_uploaded_file($file_loc, $folder . $final_file);
        } else {
            $admin = Schemes::where('id', $request->id)->first();
            $admin->title = $request->title;
            //     $admin->area = $request->area; 
            //     $admin->district = $request->district;
            //     $admin->distributor = $request->distributor;
        }

        $admin->save();

        return redirect('scheme')->withSuccess("Updated Successfully..");
    }
    public function scheme_delete1($id)
    {
        $admin = Schemes::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('scheme')->withSuccess('deleted Successfully...');
    }





    ///product
    public function product1()
    {
        $product = Products::where('status', 0)->get();
        return view('Admin.product', compact('product'));
    }

    public function add_product1()
    {
        $product = Products::where('status', 0)->get();
        return view('Admin.add_product', compact('product'));
    }

    public function save_product1(Request $request)
    {

        $var = 'upload/';
        if ($fileup = $request->file('product_image')) {
            $postImage = date('YmdHis') . "." . uniqid() . "." . $fileup->getClientOriginalExtension();
            $fileup->move($var, $postImage);
            $final_file = "$postImage";
        } else {
            $final_file = $request->fileup;
        }

        $admin = new Products();
        $admin->product_id = $this->productId();
        $admin->product_image = $final_file;
        $admin->category = $request->category;
        $admin->packing = $request->packing;
        $admin->product_name = $request->product_name;
        $admin->box = $request->box;
        $admin->price = $request->price;
        // $admin->remark = $request->remark;
        $admin->status = 0;

        move_uploaded_file($fileup, $postImage . $final_file);
        $admin->save();

        return redirect('product')->withSuccess('added Successfully...');
    }


    public function edit_product1($id)
    {

        $admin = Products::where('id', $id)->first();
        return view('Admin.edit_product', compact('admin'));
    }

    //Automatic Product ID Generate
    public function productId()
    {
        $latestAstro = Products::orderBy('created_at', 'DESC')->first();
        if ($latestAstro == null) {
            $product_id = 'PRD' . str_pad("0" + 1, 6, "0", STR_PAD_LEFT);
        } else {
            $product_id = $latestAstro->product_id;
            $product_id = trim($product_id, 'PRD');
            $product_id = 'PRD' . str_pad($product_id + 1, 6, "0", STR_PAD_LEFT);
        }
        return $product_id;
    }
    public function updated_product(Request $request)
    {

        if ($request->product_image != null) {

            $file = rand(1000, 100000) . "-" . $_FILES['product_image']['name'];
            $file_loc = $_FILES['product_image']['tmp_name'];
            $folder = "upload/";
            $new_file_name = strtolower($file);
            $final_file = str_replace(' ', '-', $new_file_name);

            $admin = Products::where('id', $request->id)->first();

            $admin->product_name = $request->product_name;
            $admin->packing = $request->packing;
            $admin->box = $request->box;
            $admin->price = $request->price;
            $admin->category = $request->category;
            $admin->product_image = $final_file;
            move_uploaded_file($file_loc, $folder . $final_file);
        } else {
            $admin = Products::where('id', $request->id)->first();
            $admin->product_name = $request->product_name;
            $admin->packing = $request->packing;
            $admin->box = $request->box;
            $admin->price = $request->price;
            $admin->category = $request->category;
        }

        $admin->save();

        return redirect('product')->withSuccess("Updated Successfully..");
    }

    public function delete_product($id)
    {
        $admin = Products::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('product')->withSuccess('deleted Successfully...');
    }

    ///RSM Login....employee

    public function login_details()
    {
        $employees_count = Employees::where('status', 0)->count();
        $sr_employees_count = So_employees::where('status', 0)->count();
        $salary_count = Salary_slips::where('status', 0)->count();
        $rsm_leave = Leaves::where('status', 0)->where('user_type', 'RSM')->count();
        return view('Admin.login_details', compact('employees_count', 'sr_employees_count', 'salary_count', 'rsm_leave'));
    }
    public function employee1()
    {

        $employee = Employees::where('status', 0)->get();
        session()->put('active_user_list', $employee);
        return view('Admin.employee', compact('employee'));
    }

    public function add_employee1()
    {
        $employee = Employees::where('status', 0)->get();
        return view('Admin.add_employee', compact('employee'));
    }


    public function save_employee1(Request $request)
    {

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

        $file2 = rand(1000, 100000) . "-" . $_FILES['pancard_front']['name'];
        $file_loc2 = $_FILES['pancard_front']['tmp_name'];
        $folder2 = "upload/";
        $new_file_name2 = strtolower($file2);
        $final_file2 = str_replace(' ', '-', $new_file_name2);

        $file3 = rand(1000, 100000) . "-" . $_FILES['pancard_back']['name'];
        $file_loc3 = $_FILES['pancard_back']['tmp_name'];
        $folder3 = "upload/";
        $new_file_name3 = strtolower($file3);
        $final_file3 = str_replace(' ', '-', $new_file_name3);

        $file4 = rand(1000, 100000) . "-" . $_FILES['image']['name'];
        $file_loc4 = $_FILES['image']['tmp_name'];
        $folder4 = "upload/";
        $new_file_name4 = strtolower($file4);
        $final_file4 = str_replace(' ', '-', $new_file_name4);

        $file5 = rand(1000, 100000) . "-" . $_FILES['bank_book']['name'];
        $file_loc5 = $_FILES['bank_book']['tmp_name'];
        $folder5 = "upload/";
        $new_file_name5 = strtolower($file5);
        $final_file5 = str_replace(' ', '-', $new_file_name5);

        $admin = new Employees();
        $admin->emp_id = $this->getEmployeeId();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->password = $request->password;
        $admin->address = $request->address;
        $admin->account_holder_name = $request->account_holder_name;
        $admin->bank_name = $request->bank_name;
        $admin->account_no = $request->account_no;
        $admin->ifsc_code = $request->ifsc_code;
        $admin->branch = $request->branch;
        $admin->account_type = $request->account_type;
        $admin->aadhar_front = $final_file;
        $admin->aadhar_back = $final_file1;
        $admin->pancard_front = $final_file2;
        $admin->pancard_back = $final_file3;
        $admin->image = $final_file4;
        $admin->bank_book = $final_file5;
        $admin->status = 0;
        $admin->user_type = "RSM";
        move_uploaded_file($file_loc, $folder . $final_file);
        move_uploaded_file($file_loc1, $folder1 . $final_file1);
        move_uploaded_file($file_loc2, $folder2 . $final_file2);
        move_uploaded_file($file_loc3, $folder3 . $final_file3);
        move_uploaded_file($file_loc4, $folder4 . $final_file4);
        move_uploaded_file($file_loc5, $folder5 . $final_file5);
        $admin->save();
        return redirect('employee')->withSuccess('added Successfully...');
    }


    //Automatic Employees ID Generate
    public function getEmployeeId()
    {
        $latestAstro = Employees::orderBy('created_at', 'DESC')->first();
        if ($latestAstro == null) {
            $admin = 'RSM' . str_pad("0" + 1, 4, "0", STR_PAD_LEFT);
        } else {
            $admin = $latestAstro->emp_id;
            $admin = trim($admin, 'RSM');
            $admin = 'RSM' . str_pad($admin + 1, 4, "0", STR_PAD_LEFT);
        }
        return $admin;
    }
    public function edit_employee1($id)
    {
        $admin = Employees::where('id', $id)->first();
        return view('Admin.edit_employee', compact('admin'));
    }

    public function filter_employee(Request $request)
    {

        if ($request->from == null || $request->to == null) {
            $active_user_list = Employees::where('status', 0)
                ->orderBy('id', 'desc')->get();
            session()->put('active_user_list', $active_user_list);
        } else {
            $start = Carbon::parse($request->from);
            $end = Carbon::parse($request->to);
            $active_user_list = Employees::whereDate('created_at', '<=', $end)
                ->whereDate('created_at', '>=', $start)->where('status', 0)
                ->orderBy('id', 'desc')->get();
        }
        session()->put('active_user_list', $active_user_list);
        return view('Admin.employee');
    }


    public function updated_employee1(Request $request)
    {
        $admin = Employees::where('id', $request->id)->first();

        if (!$admin) {
            return redirect('employee')->withErrors('Employee not found.');
        }

        // Updating employee details
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->password = $request->password;
        $admin->address = $request->address;
        $admin->account_holder_name = $request->account_holder_name;
        $admin->bank_name = $request->bank_name;
        $admin->account_no = $request->account_no;
        $admin->ifsc_code = $request->ifsc_code;
        $admin->branch = $request->branch;
        $admin->account_type = $request->account_type;

        // Handling file uploads
        $folder = 'upload/';

        if ($request->hasFile('aadhar_front')) {
            $file = $request->file('aadhar_front');
            $filename = rand(1000, 100000) . "-" . strtolower(str_replace(' ', '-', $file->getClientOriginalName()));
            $file->move($folder, $filename);
            $admin->aadhar_front = $filename;
        }

        if ($request->hasFile('aadhar_back')) {
            $file = $request->file('aadhar_back');
            $filename = rand(1000, 100000) . "-" . strtolower(str_replace(' ', '-', $file->getClientOriginalName()));
            $file->move($folder, $filename);
            $admin->aadhar_back = $filename;
        }

        if ($request->hasFile('pancard_front')) {
            $file = $request->file('pancard_front');
            $filename = rand(1000, 100000) . "-" . strtolower(str_replace(' ', '-', $file->getClientOriginalName()));
            $file->move($folder, $filename);
            $admin->pancard_front = $filename;
        }

        if ($request->hasFile('pancard_back')) {
            $file = $request->file('pancard_back');
            $filename = rand(1000, 100000) . "-" . strtolower(str_replace(' ', '-', $file->getClientOriginalName()));
            $file->move($folder, $filename);
            $admin->pancard_back = $filename;
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = rand(1000, 100000) . "-" . strtolower(str_replace(' ', '-', $file->getClientOriginalName()));
            $file->move($folder, $filename);
            $admin->image = $filename;
        }

        if ($request->hasFile('bank_book')) {
            $file = $request->file('bank_book');
            $filename = rand(1000, 100000) . "-" . strtolower(str_replace(' ', '-', $file->getClientOriginalName()));
            $file->move($folder, $filename);
            $admin->bank_book = $filename;
        }

        // Save updated employee details
        $admin->save();

        return redirect('employee')->withSuccess('Updated Successfully.');
    }


    public function employee_proof($id)
    {

        $employee_proof = Employees::where('id', $id)->get();
        return view('Admin.employee_proof', compact('employee_proof'));
    }

    public function delete_employee1($id)
    {
        $admin = Employees::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('employee')->withSuccess('deleted Successfully...');
    }

    //claime

    public function claimes1()
    {

        $claime = Claims::where('status', 0)
            ->select('bid', 'distributor', 'district', 'area', 'beat_no', 'document')
            ->groupBy('bid', 'distributor', 'district', 'area', 'beat_no', 'document')
            ->get();


        return view('distributor.claimes', compact('claime'));
    }


    public function add_claims1()
    {
        $district = Districts::where('status', 0)->get();
        $area = Areas::where('status', 0)->get();
        $claims =  Beat_lists::where('status', 0)->get();
        $data1 = Owners::where('status', 0)->get();

        return view('Admin.add_claims', compact('claims', 'data1', 'district', 'area'));
    }

    public function billsId()
    {
        $latestAstro = Claims::orderBy('created_at', 'DESC')->first();
        if ($latestAstro == null) {
            $bills_id = 'BILL' . str_pad("0" + 1, 3, "0", STR_PAD_LEFT);
        } else {
            $bills_id = $latestAstro->bills_id;
            $bills_id = trim($bills_id, 'BILL');
            $bills_id = 'BILL' . str_pad($bills_id + 1, 3, "0", STR_PAD_LEFT);
        }
        return $bills_id;
    }
    public function outletbillsId()
    {
        $latestAstro = Oulet_claimes::orderBy('created_at', 'DESC')->first();
        if ($latestAstro == null) {
            $bills_id = 'BILL' . str_pad("0" + 1, 3, "0", STR_PAD_LEFT);
        } else {
            $bills_id = $latestAstro->bills_id;
            $bills_id = trim($bills_id, 'BILL');
            $bills_id = 'BILL' . str_pad($bills_id + 1, 3, "0", STR_PAD_LEFT);
        }
        return $bills_id;
    }
    public function save_claimes(Request $request)
    {



        $uploadPath = 'upload/'; // Files will be stored in public/upload/
        $uploadedFiles = [];

        foreach ($request->file('document') as $file) {
            $fileName = date('YmdHis') . "_" . uniqid() . "." . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName); // Move file to public/upload/
            $uploadedFiles[] = $fileName;
        }

        // move_uploaded_file($file_loc, $folder . $final_file);
        $lastClaimcount = Claims::count();
        if ($lastClaimcount > 0) {
            $lastClaim = Claims::orderBy('created_at', 'desc')->first();
            $date =  $lastClaim->created_at;

            if ($request->user_type == "RSM") {
                // return $date;
                $admin = Employees::where('user_type', "RSM")->where('status', 0)->get();
                foreach ($admin as $res) {
                    $adminid = Employees::where('id', $res->id)->where('status', 0)->first();
                    if (!$adminid) {
                        die('Error: Admin not found');
                    }

                    $title = "Refined Oil";
                    $message = "Pending has been updated!";
                    $fcm_token = "$adminid->fcm_token";
                    $bearerToken = $this->getAccessToken();

                    // return json_encode($uploadedFiles);
                    // Save Notification to Database
                    $notification = new rsm_notifications();
                    $notification->emp_id = $adminid->id;
                    $notification->title = $title;
                    $notification->message = $message;
                    $notification->status = 0;
                    $notification->save();

                    $lastClaim = Claims::where('created_at', $date)->first();

                    $finalid = $lastClaim ? $lastClaim->bid + 1 : 1;

                    $claims = new Claims();
                    $claims->bills_id = $this->billsId();
                    $claims->emp_id = $adminid->id;
                    $claims->bid = $finalid;  // Same bid for all employees
                    $claims->beat_no = $request->beat_no;
                    $claims->area = $request->area;
                    $claims->district = $request->district;
                    $claims->date = $request->date;
                    $claims->bill_name = $request->bill_name;
                    $claims->distributor = $request->distributor;
                    $claims->user_type = "RSM";
                    $claims->document = json_encode($uploadedFiles);
                    $claims->msg = $message;
                    $claims->status = 0;
                    $claims->save();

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
            } elseif ($request->user_type == "SR") {
                $admin = So_employees::where('user_type', "SR")->where('status', 0)->get();
                foreach ($admin as $res) {
                    $adminid = So_employees::where('id', $res->id)->where('status', 0)->first();
                    if (!$adminid) {
                        die('Error: Admin not found');
                    }

                    $title = "Refined Oil";
                    $message = "Pending has been updated!";
                    $fcm_token = "$adminid->fcm_token";
                    $bearerToken = $this->getAccessToken();

                    // Save Notification to Database
                    $notification = new rsm_notifications();
                    $notification->emp_id = $adminid->id;
                    $notification->title = $title;
                    $notification->message = $message;
                    $notification->status = 0;
                    $notification->save();
                    $lastClaim = Claims::where('created_at', $date)->first();

                    $finalid = $lastClaim ? $lastClaim->bid + 1 : 1;

                    $claims = new Claims();
                    $claims->bills_id = $this->billsId();
                    $claims->emp_id = $adminid->id;
                    $claims->bid = $finalid;  // Same bid for all employees
                    $claims->beat_no = $request->beat_no;
                    $claims->area = $request->area;
                    $claims->district = $request->district;
                    $claims->date = $request->date;
                    $claims->bill_name = $request->bill_name;
                    $claims->distributor = $request->distributor;
                    $claims->user_type = "SR";
                    $claims->document = json_encode($uploadedFiles);
                    $claims->msg = $message;
                    $claims->status = 0;
                    $claims->save();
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
        } else {

            if ($request->user_type == "RSM") {
                // return $date;
                $admin = Employees::where('user_type', "RSM")->where('status', 0)->get();
                foreach ($admin as $res) {
                    $adminid = Employees::where('id', $res->id)->where('status', 0)->first();
                    if (!$adminid) {
                        die('Error: Admin not found');
                    }

                    $title = "Refined Oil";
                    $message = "Pending has been updated!";
                    $fcm_token = "$adminid->fcm_token";
                    $bearerToken = $this->getAccessToken();

                    // return json_encode($uploadedFiles);
                    // Save Notification to Database
                    $notification = new rsm_notifications();
                    $notification->emp_id = $adminid->id;
                    $notification->title = $title;
                    $notification->message = $message;
                    $notification->status = 0;
                    $notification->save();


                    $claims = new Claims();
                    $claims->bills_id = $this->billsId();
                    $claims->emp_id = $adminid->id;
                    $claims->bid = 1;  // Same bid for all employees
                    $claims->beat_no = $request->beat_no;
                    $claims->area = $request->area;
                    $claims->district = $request->district;
                    $claims->date = $request->date;
                    $claims->bill_name = $request->bill_name;
                    $claims->distributor = $request->distributor;
                    $claims->user_type = "RSM";
                    $claims->document = json_encode($uploadedFiles);
                    $claims->msg = $message;
                    $claims->status = 0;
                    $claims->save();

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
            } elseif ($request->user_type == "SR") {
                $admin = So_employees::where('user_type', "SR")->where('status', 0)->get();
                foreach ($admin as $res) {
                    $adminid = So_employees::where('id', $res->id)->where('status', 0)->first();
                    if (!$adminid) {
                        die('Error: Admin not found');
                    }

                    $title = "Refined Oil";
                    $message = "Pending has been updated!";
                    $fcm_token = "$adminid->fcm_token";
                    $bearerToken = $this->getAccessToken();

                    // Save Notification to Database
                    $notification = new rsm_notifications();
                    $notification->emp_id = $adminid->id;
                    $notification->title = $title;
                    $notification->message = $message;
                    $notification->status = 0;
                    $notification->save();

                    $claims = new Claims();
                    $claims->bills_id = $this->billsId();
                    $claims->emp_id = $adminid->id;
                    $claims->bid = 1;  // Same bid for all employees
                    $claims->beat_no = $request->beat_no;
                    $claims->area = $request->area;
                    $claims->district = $request->district;
                    $claims->date = $request->date;
                    $claims->bill_name = $request->bill_name;
                    $claims->distributor = $request->distributor;
                    $claims->user_type = "SR";
                    $claims->document = json_encode($uploadedFiles);
                    $claims->msg = $message;
                    $claims->status = 0;
                    $claims->save();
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
        }

        return redirect('claimes')->withSuccess('added Successfully...');
    }

    public function edit_claims($id)
    {
        $admin = Claims::where('id', $id)->first();
        $claims = Beat_lists::where('status', 0)->get();
        $data1 = Owners::where('status', 0)->get();

        return view('distributor.edit_claims', compact('admin', 'claims', 'data1'));
    }

    public function update_claims(Request $request)
    {

        if ($request->document != null) {

            $file = rand(1000, 100000) . "-" . $_FILES['document']['name'];
            $file_loc = $_FILES['document']['tmp_name'];
            $folder = "upload/";
            $new_file_name = strtolower($file);
            $final_file = str_replace(' ', '-', $new_file_name);

            $admin = Claims::where('id', $request->id)->first();
            $admin->beat = $request->beat;
            $admin->area = $request->area;
            $admin->district = $request->district;
            $admin->distributor = $request->distributor;
            $admin->document = $final_file;
            move_uploaded_file($file_loc, $folder . $final_file);
        } else {
            $admin = Claims::where('id', $request->id)->first();
            $admin->beat = $request->beat;
            $admin->area = $request->area;
            $admin->district = $request->district;
            $admin->distributor = $request->distributor;
        }

        $admin->save();

        return redirect('claimes')->withSuccess("Updated Successfully..");
    }


    public function claim_delete($bid)
    {
        $admin = Claims::where('bid', $bid)->update(['status' => 1]);
        return redirect('claimes')->withSuccess('deleted Successfully...');
    }

    public function outlet_claim_delete($bid)
    {
        $admin = Oulet_claimes::where('bid', $bid)->update(['status' => 1]);
        return redirect('outlet_claime')->withSuccess('deleted Successfully...');
    }

    ///distributor


    public function distributor1()
    {
        $order_taking_list = disributor_order_pdfs::where('user_type', 'RSM')->where('status', 0)->count();
        // $disributor_claims = Claims::where('user_type', 'RSM')->where('status', 0)->count();
        $disributor_claims = Claims::where('status', 0)
            ->select('bid', 'distributor', 'district', 'area', 'beat_no', 'document')
            ->groupBy('bid', 'distributor', 'district', 'area', 'beat_no', 'document')
            ->get()
            ->count();

        return view('distributor.distributor', compact('order_taking_list', 'disributor_claims'));
    }



    //orderlist

    public function orderlist1()
    {


        $orderlist = DB::table('disributor_order_pdfs')
            ->join('owners', 'disributor_order_pdfs.distributor_id', '=', 'owners.distributor_id')
            ->join('infrastructures', 'disributor_order_pdfs.distributor_id', '=', 'infrastructures.distributor_id')
            ->select(
                'disributor_order_pdfs.id',  // Ensure this is included
                'disributor_order_pdfs.emp_id',
                'disributor_order_pdfs.product_pdf',
                'owners.distributor_id',
                'owners.owner_name',
                'owners.owner_district as district',
                'owners.owner_street',
                'owners.owner_village',
                'infrastructures.beat',
                DB::raw("DATE_FORMAT(disributor_order_pdfs.created_at, '%d-%m-%Y') as formatted_date")
            )
            ->orderBy('disributor_order_pdfs.emp_id')
            ->distinct()
            ->get();

        return view('distributor.orderlist', compact('orderlist'));
    }


    // public function disributor_order_taking_list($id)
    // {

    //   $orderlist_dist = product_order_saves::where('id', $id)->where('status', 0)->get();
    //   return view('disributor_order_taking_list', compact('orderlist_dist'));

    // }
    public function disributor_order_taking_list($id)
    {
        $orderlist_dist = DB::table('product_order_saves')
            ->leftJoin('distributor_stock_signatures', 'product_order_saves.id', '=', 'distributor_stock_signatures.id')
            ->where('product_order_saves.id', $id)
            ->where('product_order_saves.status', 0)
            ->select(
                'product_order_saves.*',
                'distributor_stock_signatures.signature_img',
                'distributor_stock_signatures.person'

            )
            ->get();

        return view('disributor_order_taking_list', compact('orderlist_dist'));
    }
    public function outlete_order_taking_list($id)
    {
        $orderlist_dist = DB::table('outlet_product_stock_saves')
            ->leftJoin('outlet_distributor_stock_signatures', 'outlet_product_stock_saves.id', '=', 'outlet_distributor_stock_signatures.id')
            ->where('outlet_product_stock_saves.id', $id)
            ->where('outlet_product_stock_saves.status', 0)
            ->select(
                'outlet_product_stock_saves.*',
                'outlet_distributor_stock_signatures.signature_img',
                'outlet_distributor_stock_signatures.person',
                'outlet_product_stock_saves.ptd_box',
                'outlet_product_stock_saves.qty_box',
                'outlet_product_stock_saves.qty_pieces'
            )
            ->get();

        return view('outlete_order_taking_list', compact('orderlist_dist'));
    }


    public function edit_orderlist1($id)
    {

        $admin = d_stockupdates::where('id', $id)->first();
        $admin1 = Owners::where('status', 0)->get();

        // return $owner_detail;

        return view('distributor.edit_orderlist', compact('admin', 'admin1'));
    }

    public function update_orderlist1(Request $request)
    {
        // return  $request->id;

        $admin = d_stockupdates::where('id', $request->id)->first();
        $admin->owner_name = $request->owner_name;
        $admin->area = $request->area;
        $admin->beat = $request->beat;
        $admin->district = $request->district;
        $admin->file = $request->file;
        $admin->status = 0;
        $admin->save();
        return redirect('orderlist')->withSuccess('added Successfully...');
    }

    public function delete_orderlist1($id)
    {
        $admin = d_stockupdates::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('orderlist')->withSuccess('deleted Successfully...');
    }




    //signature

    public function signature1()
    {

        $signature = stock_signatures::where('status', 0)->get();
        return view('distributor.signature', compact('signature'));
    }

    //stock d-detail

    public function stock_detail1()
    {

        $stock = DB::table('disributor_stockorder_pdfs')
            ->join('owners', 'disributor_stockorder_pdfs.distributor_id', '=', 'owners.distributor_id')
            ->join('infrastructures', 'disributor_stockorder_pdfs.distributor_id', '=', 'infrastructures.distributor_id')
            ->select(
                'disributor_stockorder_pdfs.id',  // Ensure this is included
                'disributor_stockorder_pdfs.emp_id',
                'disributor_stockorder_pdfs.created_at',
                'disributor_stockorder_pdfs.product_pdf',
                'owners.distributor_id',
                'owners.owner_name',
                'owners.owner_district as district',
                'owners.owner_street',
                'owners.owner_village',
                'infrastructures.beat',
                DB::raw("DATE_FORMAT(disributor_stockorder_pdfs.created_at, '%d-%m-%Y') as formatted_date")
            )
            ->orderBy('disributor_stockorder_pdfs.emp_id')
            ->distinct()
            ->get();

        //   $stock = distributor_stock_repots::where('status', 0)->get();
        return view('distributor.stock_detail', compact('stock'));
    }

    //stock d-outlet
    public function outlet1()
    {
        //   $outlet = Claims::where('status', 0)->get();
        $outlet_order = disributor_order_pdfs::where('user_type', 'SR')->where('status', 0)->count();
        $outlet_claims = Oulet_claimes::where('status', 0)
            ->select('bid', 'distributor', 'district', 'area', 'beat_no', 'document')
            ->groupBy('bid', 'distributor', 'district', 'area', 'beat_no', 'document')
            ->get()
            ->count();

        return view('stock_outlet.outlet', compact('outlet_order', 'outlet_claims'));
    }

    //outlet order list
    public function outlet_orderlist1()
    {

        //   $outlet_orderlist =  order_list_outlets::where('status', 0)->get();
        $outlet_orderlist = DB::table('disributor_order_pdfs')
            ->join('so_outlet_onboards', 'disributor_order_pdfs.outletdistributor_id', '=', 'so_outlet_onboards.outletdistributor_id')
            ->join('outlet_onbordmodels', 'disributor_order_pdfs.outletdistributor_id', '=', 'outlet_onbordmodels.outletdistributor_id')
            ->select(
                'disributor_order_pdfs.id',  // Ensure this is included
                'disributor_order_pdfs.created_at',
                'disributor_order_pdfs.emp_id',
                'disributor_order_pdfs.outletdistributor_id',
                'disributor_order_pdfs.product_pdf',
                'so_outlet_onboards.outlet_name',
                'so_outlet_onboards.owner_name as owner_name',
                'so_outlet_onboards.street',
                'so_outlet_onboards.village',
                'so_outlet_onboards.district',
                'outlet_onbordmodels.beat_no'

            )
            ->orderBy('disributor_order_pdfs.emp_id')
            ->distinct()
            ->get();


        return view('stock_outlet.outlet_orderlist', compact('outlet_orderlist'));
    }


    //outlet claime

    public function outlet_claime1()
    {

        $oulet_claime = Oulet_claimes::where('status', 0)
            ->select('bid', 'distributor', 'district', 'area', 'beat_no', 'document', 'outlet_name')
            ->groupBy('bid', 'distributor', 'district', 'area', 'beat_no', 'document', 'outlet_name')
            ->get();
        return view('stock_outlet.outlet_claime', compact('oulet_claime'));
    }


    public function outlet_claime_add()
    {

        $district =  Districts::where('status', 0)->get();
        $data1 = Owners::where('status', 0)->get();
        return view('stock_outlet.outlet_claime_add', compact('district', 'data1'));
    }






    public function save_outlet_claimes(Request $request)
    {




        $uploadPath = 'upload/'; // Files will be stored in public/upload/
        $uploadedFiles = [];

        foreach ($request->file('document') as $file) {
            $fileName = date('YmdHis') . "_" . uniqid() . "." . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName); // Move file to public/upload/
            $uploadedFiles[] = $fileName;
        }

        // move_uploaded_file($file_loc, $folder . $final_file);
        $lastClaimcount = Oulet_claimes::count();
        if ($lastClaimcount > 0) {
            $lastClaim = Oulet_claimes::orderBy('created_at', 'desc')->first();
            $date =  $lastClaim->created_at;

            if ($request->user_type == "RSM") {
                // return $date;
                $admin = Employees::where('user_type', "RSM")->where('status', 0)->get();
                foreach ($admin as $res) {
                    $adminid = Employees::where('id', $res->id)->where('status', 0)->first();
                    if (!$adminid) {
                        die('Error: Admin not found');
                    }

                    $title = "Refined Oil";
                    $message = "Pending has been updated!";
                    $fcm_token = "$adminid->fcm_token";
                    $bearerToken = $this->getAccessToken();

                    // return json_encode($uploadedFiles);
                    // Save Notification to Database
                    $notification = new rsm_notifications();
                    $notification->emp_id = $adminid->id;
                    $notification->title = $title;
                    $notification->message = $message;
                    $notification->status = 0;
                    $notification->save();

                    $lastClaim = Oulet_claimes::where('created_at', $date)->first();

                    $finalid = $lastClaim ? $lastClaim->bid + 1 : 1;

                    $claims = new Oulet_claimes();
                    $claims->bills_id = $this->outletbillsId();
                    $claims->emp_id = $adminid->id;
                    $claims->bid = $finalid;  // Same bid for all employees
                    $claims->beat_no = $request->beat_no;
                    $claims->outlet_name = $request->outlet_name;
                    $claims->area = $request->area;
                    $claims->district = $request->district;
                    $claims->date = $request->date;
                    $claims->bill_name = $request->bill_name;
                    $claims->distributor = $request->distributor;
                    $claims->user_type = "RSM";
                    $claims->document = json_encode($uploadedFiles);
                    $claims->msg = $message;
                    $claims->status = 0;
                    $claims->save();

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
            } elseif ($request->user_type == "SR") {
                $admin = So_employees::where('user_type', "SR")->where('status', 0)->get();
                foreach ($admin as $res) {
                    $adminid = So_employees::where('id', $res->id)->where('status', 0)->first();
                    if (!$adminid) {
                        die('Error: Admin not found');
                    }

                    $title = "Refined Oil";
                    $message = "Pending has been updated!";
                    $fcm_token = "$adminid->fcm_token";
                    $bearerToken = $this->getAccessToken();

                    // Save Notification to Database
                    $notification = new rsm_notifications();
                    $notification->emp_id = $adminid->id;
                    $notification->title = $title;
                    $notification->message = $message;
                    $notification->status = 0;
                    $notification->save();
                    $lastClaim = Oulet_claimes::where('created_at', $date)->first();

                    $finalid = $lastClaim ? $lastClaim->bid + 1 : 1;

                    $claims = new Oulet_claimes();
                    $claims->bills_id = $this->outletbillsId();
                    $claims->emp_id = $adminid->id;
                    $claims->bid = $finalid;  // Same bid for all employees
                    $claims->beat_no = $request->beat_no;
                    $claims->outlet_name = $request->outlet_name;
                    $claims->area = $request->area;
                    $claims->district = $request->district;
                    $claims->date = $request->date;
                    $claims->bill_name = $request->bill_name;
                    $claims->distributor = $request->distributor;
                    $claims->user_type = "SR";
                    $claims->document = json_encode($uploadedFiles);
                    $claims->msg = $message;
                    $claims->status = 0;
                    $claims->save();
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
        } else {

            if ($request->user_type == "RSM") {
                // return $date;
                $admin = Employees::where('user_type', "RSM")->where('status', 0)->get();
                foreach ($admin as $res) {
                    $adminid = Employees::where('id', $res->id)->where('status', 0)->first();
                    if (!$adminid) {
                        die('Error: Admin not found');
                    }

                    $title = "Refined Oil";
                    $message = "Pending has been updated!";
                    $fcm_token = "$adminid->fcm_token";
                    $bearerToken = $this->getAccessToken();

                    // return json_encode($uploadedFiles);
                    // Save Notification to Database
                    $notification = new rsm_notifications();
                    $notification->emp_id = $adminid->id;
                    $notification->title = $title;
                    $notification->message = $message;
                    $notification->status = 0;
                    $notification->save();


                    $claims = new Oulet_claimes();
                    $claims->bills_id = $this->outletbillsId();
                    $claims->emp_id = $adminid->id;
                    $claims->bid = 1;  // Same bid for all employees
                    $claims->beat_no = $request->beat_no;
                    $claims->outlet_name = $request->outlet_name;
                    $claims->area = $request->area;
                    $claims->district = $request->district;
                    $claims->date = $request->date;
                    $claims->bill_name = $request->bill_name;
                    $claims->distributor = $request->distributor;
                    $claims->user_type = "RSM";
                    $claims->document = json_encode($uploadedFiles);
                    $claims->msg = $message;
                    $claims->status = 0;
                    $claims->save();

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
            } elseif ($request->user_type == "SR") {
                $admin = So_employees::where('user_type', "SR")->where('status', 0)->get();
                foreach ($admin as $res) {
                    $adminid = So_employees::where('id', $res->id)->where('status', 0)->first();
                    if (!$adminid) {
                        die('Error: Admin not found');
                    }

                    $title = "Refined Oil";
                    $message = "Pending has been updated!";
                    $fcm_token = "$adminid->fcm_token";
                    $bearerToken = $this->getAccessToken();

                    // Save Notification to Database
                    $notification = new rsm_notifications();
                    $notification->emp_id = $adminid->id;
                    $notification->title = $title;
                    $notification->message = $message;
                    $notification->status = 0;
                    $notification->save();

                    $claims = new Oulet_claimes();
                    $claims->bills_id = $this->outletbillsId();
                    $claims->emp_id = $adminid->id;
                    $claims->bid = 1;  // Same bid for all employees
                    $claims->beat_no = $request->beat_no;
                    $claims->outlet_name = $request->outlet_name;
                    $claims->area = $request->area;
                    $claims->district = $request->district;
                    $claims->date = $request->date;
                    $claims->bill_name = $request->bill_name;
                    $claims->distributor = $request->distributor;
                    $claims->user_type = "SR";
                    $claims->document = json_encode($uploadedFiles);
                    $claims->msg = $message;
                    $claims->status = 0;
                    $claims->save();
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
        }

        return redirect('outlet_claime')->withSuccess('added Successfully...');
    }
    //outlet scheme

    public function outlet_scheme1()
    {

        $outlet_scheme = Outlet_schemes::where('status', 0)->get();
        return view('stock_outlet.outlet_scheme', compact('outlet_scheme'));
    }


    //outlet scheme

    public function outlet_signature1()
    {
        $outlet_signature = Outlet_signatures::where('status', 0)->get();
        return view('stock_outlet.outlet_signature', compact('outlet_signature'));
    }

    //team meeting
    public function team()
    {

        $team = Team_meetings::where('status', 0)->get();
        return view('Admin.team', compact('team'));
    }


    public function add_team()
    {
        return view('Admin.add_team');
    }



    public function save_team(Request $request)
    {



        if ($request->user_type == "RSM") {

            $admin = Employees::where('user_type', "RSM")->where('status', 0)->get();
            foreach ($admin as $res) {
                $adminid = Employees::where('id', $res->id)->where('status', 0)->first();
                if (!$adminid) {
                    die('Error: Admin not found');
                }

                $title = "Refined Oil";
                $message = " Meeting has been Scheduled!";
                $fcm_token = "$adminid->fcm_token";
                $bearerToken = $this->getAccessToken();

                // return $request->time;

                // Save Notification to Database
                $notification = new rsm_notifications();
                $notification->emp_id = $adminid->id;
                $notification->title = $title;
                $notification->message = $message;
                $notification->status = 0;
                $notification->save();

                $admin = new Team_meetings();
                $admin->emp_id = $adminid->id;
                $admin->user_type = $request->user_type;
                $admin->time = $request->time;
                $admin->date = $request->date;
                $admin->platform = $request->platform;
                $admin->meeting_link = $request->meeting_link;
                $admin->msg  = $message;
                $admin->status = 0;
                $admin->save();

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
        } else {
            // return "ppjslndohihad";

            $admin = So_employees::where('user_type', "SR")->where('status', 0)->get();
            foreach ($admin as $res) {
                $adminid = So_employees::where('id', $res->id)->where('status', 0)->first();

                if (!$adminid) {
                    die('Error: Admin not found');
                }

                $title = "Refined Oil";
                $message = " Meeting has been Scheduled!";
                $fcm_token = "$adminid->fcm_token";
                $bearerToken = $this->getAccessToken();

                // Save Notification to Database
                $notification = new rsm_notifications();
                $notification->emp_id = $adminid->id;
                $notification->title = $title;
                $notification->message = $message;
                $notification->status = 0;
                $notification->save();

                $admin = new Team_meetings();
                $admin->emp_id = $adminid->id;
                $admin->user_type = $request->user_type;
                $admin->time = $request->time;
                $admin->date = $request->date;
                $admin->meeting_link = $request->meeting_link;
                $admin->platform = $request->platform;
                $admin->msg  = $message;
                $admin->status = 0;
                $admin->save();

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



        return redirect('team');
    }

    public function edit_team($id)
    {
        $admin = Team_meetings::where('id', $id)->first();
        return view('Admin.edit_team', compact('admin'));
    }

    public function updated_team(Request $request)
    {


        $admin = Team_meetings::where('id', $request->id)->first();
        $admin->user_type = $request->user_type;
        $admin->time = $request->time;
        $admin->date = $request->date;
        $admin->platform = $request->platform;
        $admin->status = 0;
        $admin->save();
        return redirect('team')->withSuccess('added Successfully...');
    }


    public function delete_team($id)
    {
        $admin = Team_meetings::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('team')->withSuccess('deleted Successfully...');
    }
    public function team_manage()
    {
        $meeting_count = Team_meetings::where('status', 0)->count();
        $employees_count = Employees::where('status', 0)->count();
        return view('Admin.team_manage', compact('employees_count', 'meeting_count'));
    }


    //attandance
    public function attandance()
    {
        $attendances = Beat_lists::where('status', 0)->get();
        return view('attandance', compact('attendances'));
    }

    //distributor_order_report
    public function distributor_order_report()
    {
        $attendances = Attandances::where('status', 0)->get();
        return view('Report.distributor_order_report', compact('attendances'));
    }

    //rsm_order_report

    public function rsm_order_report()
    {
        $attendances = Attandances::where('status', 0)->get();
        return view('Report.rsm_order_report', compact('attendances'));
    }

    ///attandence
    public function add_attandance()
    {
        $district = Districts::where('status', 0)->get();
        //  $area = Areas::where('status', 0)->get();
        return view('add_attandance', compact('district'));
    }

    public function save_attendace(Request $request)
    {

        $admin = new Beat_lists();
        // $admin->date = $request->date;
        // $admin->reason = $request->reason;
        // $admin->leave_type = $request->leave_type;
        // $admin->beat = $request->beat;
        $admin->district_name = $request->district_name;
        $admin->area = $request->area;
        $admin->beat_no = $request->beat_no;

        $admin->status = 0;

        $admin->save();

        return redirect('attandance');
    }


    public function get_area(Request $request)
    {
        $areas = Areas::where('district_name', $request->value)->get();
        return $areas; // Ensures a proper JSON response
    }



    public function get_beat(Request $request)
    {
        $beats = Beat_lists::where('area', $request->value)
            ->select('beat_no')
            ->get();

        return $beats;
    }
    public function outlet_get_area(Request $request)
    {
        $areas = Areas::where('district_name', $request->value)->get();
        return $areas; // Ensures a proper JSON response
    }

    public function outlet_get_beat(Request $request)
    {
        $beats = Beat_lists::where('area', $request->value)
            ->select('beat_no')
            ->get();

        return $beats;
    }


    public function delete_Attendace($id)
    {
        $admin = Beat_lists::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('attandance')->withSuccess('deleted Successfully...');
    }
    //attandance_leave

    public function attandance_leave()
    {
        $leaves = Attendance_leaves::where('status', 0)->get();
        return view('attandance_leave', compact('leaves'));
    }
    public function add_leave()
    {
        return view('add_leave');
    }

    public function save_leave(Request $request)
    {



        $var = 'upload/';
        if ($fileup = $request->file('document')) {
            $postImage = date('YmdHis') . "." . uniqid() . "." . $fileup->getClientOriginalExtension();
            $fileup->move($var, $postImage);
            $final_file = "$postImage";
        } else {
            $final_file = $request->fileup;
        }

        $admin = new Attendance_leaves();
        $admin->document = $final_file;
        $admin->date = $request->date;
        $admin->reason = $request->reason;
        $admin->leave_type = $request->leave_type;
        $admin->status = 0;

        move_uploaded_file($fileup, $postImage . $final_file);
        $admin->save();

        return redirect('attandance_leave')->withSuccess('added Successfully...');
    }

    public function approved(Request $request)
    {
        // return 1;
        $id = $request->plantid;
        $season_product =  Attendance_leaves::where('id', $id)->first();

        if ($season_product->approved_status == "approved") {
            $season = 0;
        } elseif ($season_product->approved_status == "0") {
            $season = "approved";
        } elseif ($season_product->approved_status == null) {
            $season = "approved";
        } else {
            $season = "approved";
        }
        $season_product->approved_status = $season;


        $season_product->save();
        return $season_product;
    }

    //employee
    public function datefillter(Request $request)
    {


        // $i = 1;
        // $start = Carbon::parse($request->date);
        //  $end = Carbon::parse($request->date);

        // $timestamp = (strtotime($request->date));
        // return $date = date('Y.j.n', $timestamp);

        $get_all_user = Employees::where('date', $request->date)->get();
        // return $get_all_user;
        // return view('distributor.orderlist', compact('get_all_user', 'i','start'));
        return view('Admin.employeelist', compact('get_all_user'));
    }


    //punchin
    public function punchin()
    {
        $punchin = Punchins::where('status', 0)->get();
        session()->put('active_punchin_list', $punchin);
        return view('punch.punchin', compact('punchin'));
    }

    public function filter_punchin(Request $request)
    {

        if ($request->from == null || $request->to == null) {
            $active_punchin_list = Punchins::where('status', 0)
                ->orderBy('id', 'desc')->get();
            session()->put('active_punchin_list', $active_punchin_list);
        } else {
            $start = Carbon::parse($request->from);
            $end = Carbon::parse($request->to);
            $active_punchin_list = Punchins::whereDate('created_at', '<=', $end)
                ->whereDate('created_at', '>=', $start)->where('status', 0)
                ->orderBy('id', 'desc')->get();
        }
        session()->put('active_punchin_list', $active_punchin_list);
        return view('punch.punchin');
    }


    public function sr_punch()
    {
        $sr_punchs = Sr_punchs::where('status', 0)->get();
        session()->put('active_sr_punchin_list', $sr_punchs);
        return view('punch.sr_punch', compact('sr_punchs'));
    }


    public function filter_sr_punchs(Request $request)
    {

        if ($request->from == null || $request->to == null) {
            $active_sr_punchin_list = Sr_punchs::where('status', 0)
                ->orderBy('id', 'desc')->get();
            session()->put('active_sr_punchin_list', $active_sr_punchin_list);
        } else {
            $start = Carbon::parse($request->from);
            $end = Carbon::parse($request->to);
            $active_sr_punchin_list = Sr_punchs::whereDate('created_at', '<=', $end)
                ->whereDate('created_at', '>=', $start)->where('status', 0)
                ->orderBy('id', 'desc')->get();
        }
        session()->put('active_sr_punchin_list', $active_sr_punchin_list);
        return view('punch.sr_punch');
    }

    //sr task assign

    public function assign_srtask()
    {
        $assign_srtask = Assign_srtasks::where('status', 0)->get();
        return view('Admin.assign_srtask', compact('assign_srtask'));
    }


    public function get_sub_category(Request $request)
    {
        $areas = Areas::where('district_name', $request->value)
            ->where('status', 0)
            ->get(['area']); // only get the 'area' column

        return response()->json($areas);
    }

    //area
    public function area()
    {
        $area = Areas::where('status', 0)->get();
        return view('Admin.area', compact('area'));
    }
    public function add_area()
    {
        $district = Districts::where('status', 0)->get();
        return view('Admin.add_area', compact('district'));
    }

    public function save_area(Request $request)
    {

        $admin = new Areas();
        $admin->district_name = $request->district_name;
        $admin->area = $request->area;
        $admin->status = 0;
        $admin->save();

        return redirect('area');
    }
    public function area_delete($id)
    {
        $admin = Areas::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('area')->withSuccess('deleted Successfully...');
    }
    //district
    public function district()
    {
        $district = Districts::where('status', 0)->get();
        return view('district', compact('district'));
    }
    public function add_district()
    {

        return view('add_district');
    }
    public function save_district(Request $request)
    {

        $admin = new Districts();
        $admin->district_name = $request->district_name;
        $admin->status = 0;
        $admin->save();

        return redirect('district');
    }

    public function delete_district($id)
    {
        $admin = Districts::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('district')->withSuccess('deleted Successfully...');
    }

    function getAccessToken()
    {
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
        $result = @file_get_contents($url, false, $context);
        $response = json_decode($result, true);

        return $response['access_token'];
    }


    //rsm leave
    public function rsm_leave_details()
    {
        $district = Leaves::where('status', 0)->where('user_type', 'RSM')->get();
        return view('rsm_leave_details', compact('district'));
    }
    public function approve_status(Request $request)
    {
        $admin1 = Leaves::where('id', $request->id)->first();
        $admin1->status =  2;
        $admin1->save();

        return redirect('rsm_leave_details');
    }


    public function not_approve_status(Request $request)
    {
        $admin1 = Rsm_leaves::where('id', $request->id)->first();
        $admin1->status =  1;
        $admin1->save();

        return redirect('rsm_leave_details');
    }

    public function rsm_target_assign()
    {
        $rsm_target_assign = rsm_targets::where('status', 0)->get();
        return view('Admin.rsm_target_assign', compact('rsm_target_assign'));
    }
    public function add_rsm_target()
    {
        $claims =  Beat_lists::where('status', 0)->get();
        $data1 = Owners::where('status', 0)->get();
        $rsm_employee = Employees::where('status', 0)->get();
        return view('Admin.add_rsm_target', compact('rsm_employee', 'claims', 'data1'));
    }

    public function save_rsm_target(Request $request)
    {

        $rsm_target = new rsm_targets();
        $rsm_target->emp_id = $request->emp_id;
        $rsm_target->date = $request->date;
        $rsm_target->distributor = $request->distributor;
        $rsm_target->district = $request->district;
        $rsm_target->area = $request->area;
        $rsm_target->beat_no = $request->beat_no;
        $rsm_target->target_outlet = $request->target_outlet;
        $rsm_target->status = 0;
        $rsm_target->save();

        return redirect('rsm_target_assign');
    }
    public function rsm_target_deleted($id)
    {
        $admin = rsm_targets::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('rsm_target_assign');
    }

    public function salary_slip()
    {
        $salary_slip = Salary_slips::where('status', 0)->get();
        return view('Admin.salary_slip', compact('salary_slip'));
    }

    public function add_salary_slip()
    {
        return view('Admin.add_salary_slip');
    }

    public function save_salary_slip(Request $request)
    {

        $var = 'upload/';
        if ($fileup = $request->file('salary_slip')) {
            $postImage = date('YmdHis') . "." . uniqid() . "." . $fileup->getClientOriginalExtension();
            $fileup->move($var, $postImage);
            $final_file = "$postImage";
        } else {
            $final_file = $request->fileup;
        }
        // Convert month number to name
        $monthNames = [
            '01' => 'January',
            '02' => 'February',
            '03' => 'March',
            '04' => 'April',
            '05' => 'May',
            '06' => 'June',
            '07' => 'July',
            '08' => 'August',
            '09' => 'September',
            '10' => 'October',
            '11' => 'November',
            '12' => 'December'
        ];

        // Extract year and month from request
        $year = date('Y', strtotime($request->month)); // Get Year
        $monthNumber = date('m', strtotime($request->month)); // Get Month Number

        // Convert to "YYYY-Month" format
        $formattedMonth = $year . '-' . $monthNames[$monthNumber];

        $rsm_target = new Salary_slips(); // Assuming model name is RsmTarget
        $rsm_target->emp_id = $request->emp_id;
        $rsm_target->month = $formattedMonth; // Store as "YYYY-Month"
        $rsm_target->title = $request->title;
        $rsm_target->salary_slip = $final_file;
        $rsm_target->name = $request->name;
        $rsm_target->user_type = $request->user_type;
        $rsm_target->status = 0;
        $rsm_target->save();


        return redirect('salary_slip');
    }
    public function delete_salaryslip($id)
    {
        $admin = Salary_slips::where('id', $id)->first();
        $admin->status = 1;
        $admin->save();
        return redirect('salary_slip');
    }

    public function issue()
    {
        $issue = Raise_issues::where('status', 0)->get();
        return view('Admin.issue', compact('issue'));
    }
}
