<?php

namespace App\Http\Controllers;
use App\Models\So_employees;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SoController extends Controller
{
    
//SO Login employee
public function so_login()
{

  $so_login = So_employees::where('status', 0)->get();
    session()->put('active_sruser_list', $so_login);
  return view('Admin.so_login', compact('so_login'));
}

public function add_so_login()
{
  return view('Admin.add_so_login');
}


public function save_so_login(Request $request)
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

    $admin = new So_employees();
    $admin->emp_id = $this->getSoemployeeId();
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
    $admin->user_type = "SR";
    $admin->status = 0;
    move_uploaded_file($file_loc, $folder . $final_file);
    move_uploaded_file($file_loc1, $folder1 . $final_file1);
    move_uploaded_file($file_loc2, $folder2 . $final_file2);
    move_uploaded_file($file_loc3, $folder3 . $final_file3);
    move_uploaded_file($file_loc4, $folder4 . $final_file4);
    move_uploaded_file($file_loc5, $folder5 . $final_file5);
    $admin->save();
    return redirect('so_login');
}

public function getSoemployeeId()
{
    $latestAstro = So_employees::orderBy('created_at', 'DESC')->first();
    if ($latestAstro == null) {
        $admin = 'SR' . str_pad("0" + 1, 4, "0", STR_PAD_LEFT);
    } else {
        $admin = $latestAstro->emp_id;
        $admin = trim($admin, 'SR');
        $admin = 'SR' . str_pad($admin + 1, 4, "0", STR_PAD_LEFT);
    }
    return $admin;
}




public function edit_so_login($id)
{
   $admin = So_employees::where('id', $id)->first();
  return view('Admin.edit_so_login', compact('admin'));
}



public function updated_soemployee(Request $request)
{
    // Find the employee
    $admin = So_employees::where('id', $request->id)->first();
    
    if (!$admin) {
        return redirect('so_login')->withErrors('Employee not found.');
    }

    // Update text fields
    $admin->name = $request->name;
    $admin->email = $request->email;
    $admin->phone = $request->phone;
    $admin->password = $request->password;
    $admin->address = $request->address;
    $admin->account_no = $request->account_no;
    $admin->ifsc_code = $request->ifsc_code;
    $admin->branch = $request->branch;
    $admin->account_holder_name = $request->account_holder_name;
    $admin->bank_name = $request->bank_name;
    $admin->account_type = $request->account_type;

    // Upload folder
    $folder = "upload/";

    // Update images only if new files are uploaded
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

    if ($request->hasFile('bank_book')) {
        $file = $request->file('bank_book');
        $filename = rand(1000, 100000) . "-" . strtolower(str_replace(' ', '-', $file->getClientOriginalName()));
        $file->move($folder, $filename);
        $admin->bank_book = $filename;
    }

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = rand(1000, 100000) . "-" . strtolower(str_replace(' ', '-', $file->getClientOriginalName()));
        $file->move($folder, $filename);
        $admin->image = $filename;
    }

    // Save updated details
    $admin->save();

    return redirect('so_login')->withSuccess('Updated Successfully.');
}


public function delete_so_login($id)
{
    $admin = So_employees::where('id', $id)->first();
    $admin->status = 1;
    $admin->save();
    return redirect('so_login')->withSuccess('deleted Successfully...');
}
public function so_employee_proof($id)
{
  
  $so_employee_proof = So_employees::where('id', $id)->get();
  return view('Admin.so_employee_proof', compact('so_employee_proof'));
}
//sr filter

public function filter_sremployee(Request $request)
    {
        
        if($request->from == null || $request->to == null){
            $active_sruser_list = So_employees::where('status', 0)
            ->orderBy('id', 'desc')->get();
        session()->put('active_sruser_list', $active_sruser_list); 
        }else{
            $start = Carbon::parse($request->from);
        $end = Carbon::parse($request->to);
        $active_sruser_list = So_employees::whereDate('created_at', '<=', $end)
            ->whereDate('created_at', '>=', $start)->where('status', 0)
            ->orderBy('id', 'desc')->get();
        }
        session()->put('active_sruser_list', $active_sruser_list);
        return view('Admin.so_login');
    }


}
