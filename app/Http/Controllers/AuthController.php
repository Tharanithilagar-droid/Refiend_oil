<?php

namespace App\Http\Controllers;


use DB;
use App;
use View;
use Route;
use Session;
use App\Models\Admin;
use App\Users;
use Validator;
use App\Http\Requests;
use App\Models\Payment;
use App\Models\So_employees;
use App\Models\Owners;
use App\Models\disributor_order_pdfs;
use App\Models\Employees;
use App\Models\product_order_saves;
use App\Models\disributor_stockorder_pdfs;
use App\Models\products;
use App\Models\Team_meetings;
use App\Models\Owner_details;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Form;
use Illuminate\Support\Facades\Html;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Input;
use Dotenv\Validator as DotenvValidator;
use Illuminate\Support\Facades\Response;


class AuthController extends Controller
{

    public function index(Request $request)
    {
        return view('Auth.index');
    }

    public function register(Request $request)
    {
        return view('Auth.register');
    }

    public function chkuser(Request $request)
    {

        $rules = array(
            'username'     => 'required',
            'pwd'          => 'required'
        );

        $fieldNames = array(
            'username'     => 'User Name',
            'pwd'          => 'Password'
        );

        $validator = Validator::make($request->all(), $rules);
        $validator->setAttributeNames($fieldNames);

        if ($validator->fails()){
            return back()->withErrors($validator)->withInput();
        } else{
            $usercnt = DB::table('admin')->where('username', $request->username)->where('password', $request->pwd)->count();
            if($usercnt > 0){
                $adminid = DB::table('admin')->where('username', $request->username)->where('password', $request->pwd)->first()->id;

                session()->put('username', $request->username);
                $username = session()->get('username');

                session()->put('adminid', $adminid);
                $adminid = session()->get('adminid');

                $request->session()->flash('success', 'Login Successfully');
                return redirect('Dashboard');
            } else{
                $request->session()->flash('failure', 'Login failed');
                return redirect('/');
            }
        }

   
    }
    
    
//     public function profile_edit($id)
// {

//   $profile_edit  = DB::table('admin')->where('id', $id)->first();
//   return view('Common.profile_edit', compact('profile_edit','id'));
// }
    
    public function logout(Request $request)
    {
        session_abort();
        Session::flush();
        Auth::logout();
        return redirect('/');
    }

    public function Dashboard()
    {
        // return "kk";
    // $soEmployeeCount = DB::table('So_employees')->where('status', 0)->count();
    // $employeeCount = DB::table('Employees')->where('status', 0)->count();
       $outlet_stok = disributor_order_pdfs::where('user_type', 'SR')->where('status', 0)->count();
       $distributor_stok = disributor_stockorder_pdfs::where('status', 0)->count();
       $distributore_order_count = disributor_order_pdfs::where('user_type', 'RSM')->where('status', 0)->count();
       $data = DB::table('admin')->first();
       $distributor_count=Owners::where('status',0)->count();
       $meeting_count=Team_meetings::where('status',0)->count();
       $employees_count=Employees::where('status',0)->count();
       $product_count=Products::where('status',0)->count();
       $outlet_count=Owner_details::where('status',0)->count();
       $adminid = session()->get('adminid');
       

        if ($adminid != "") {
         
            return view('Auth.Dashboard', compact('outlet_stok','distributor_stok','distributore_order_count','adminid','data','distributor_count','employees_count','product_count','outlet_count','meeting_count'));
        } else { 
            return redirect('/');
        }
    }

    public function contect()
    {
        return view('Home.contacts');
    }

 public function edit_profile()
    {
 $adminid = session()->get('adminid');

    // Fetch admin details
    $admin = Admin::where('id', $adminid)->first();

    // Return the view with the admin data
    return view('Auth.edit_profile', compact('admin'));
    }

// public function profile_update(Request $request)
// {


//     // Fetch the existing admin record
//     $admin = DB::table('admin')->where('id', $request->id)->first();

//     if (!$admin) {
//         return redirect()->back()->with('error', 'Admin not found.');
//     }
    
// $var = 'upload/';
//   if ($fileup = $request->file('profile_image')) {
//       $postImage = date('YmdHis') . "." . uniqid() . "." . $fileup->getClientOriginalExtension();
//       $fileup->move($var, $postImage);
//       $final_file = "$postImage";
//   } else {
//       $final_file = $request->fileup;
//   }
  
// //   return $final_file;
//     // Update admin record in the database
//     DB::table('admin')->where('id', $request->id)->update([
//         'profile_image' => $final_file,
//         'username' => $request->username,
//         'password' => $request->password, // Secure password
//         'status' => 0
//     ]);





//     return redirect('Dashboard');
// }


public function profile_update(Request $request)
{

    if ($request->profile_image != null) {

        $file = rand(1000, 100000) . "-" . $_FILES['profile_image']['name'];
        $file_loc = $_FILES['profile_image']['tmp_name'];
        $folder = "upload/";
        $new_file_name = strtolower($file);
        $final_file = str_replace(' ', '-', $new_file_name);

        $admin = Admin::find($request->id);


        $admin->username = $request->username;
        $admin->password = $request->password;
        $admin->profile_image = $final_file;
        move_uploaded_file($file_loc, $folder . $final_file);
    } else {
        $admin = Admin::find($request->id);

         $admin->username = $request->username;
         $admin->password = $request->password;
    }

    $admin->save();

    return redirect('Dashboard');
}


}
