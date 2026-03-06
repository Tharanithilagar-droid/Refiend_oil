<?php

namespace App\Http\Controllers;
use App\Models\Owner_details;
use App\Models\Outlet_photos;
use App\Models\Outlet_esignatures;
use App\Models\Outlet_documents;
use App\Models\Outlet_banks;
use App\Models\Outlet_details;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class OutletController extends Controller
{
    
//outlet-distributor
public function outlet_detail()
{
//   $outlet_detail = Owner_details::where('status', 0)->get();
  
   $outlet_detail = DB::table('so_outlet_onboards')
    ->leftJoin('outlet_onbordmodels', 'so_outlet_onboards.outletdistributor_id', '=', 'outlet_onbordmodels.outletdistributor_id')
    ->leftJoin('outlet_onboard_photos', 'so_outlet_onboards.outletdistributor_id', '=', 'outlet_onboard_photos.outletdistributor_id')
    ->where('so_outlet_onboards.status', 0)
    ->select(
        'so_outlet_onboards.*', 
        'outlet_onbordmodels.*', 
        'outlet_onboard_photos.*'
       
    )
    ->get();
  
  
  return view('Admin.outlet_detail', compact('outlet_detail'));    
}


public function outlet_distributor($id)
{
  $outlet_distributor = Owner_details::where('outlet_id', $id)->get();
  return view('Admin.outlet_distributor', compact('outlet_distributor'));
}

public function outlet_owner($id)
{
  $owner_detail = Owner_details::where('outlet_id', $id)->get();
  return view('Outlet.outlet_owner', compact('owner_detail'));
}


public function outlet_image($id)
{
  $outlet_image_detail =  Outlet_photos::where('outlet_id', $id)->get();
  return view('Outlet.outlet_image', compact('outlet_image_detail'));
}

public function outlet_esignature($id)
{
  $outlet_esignaturs =  Outlet_esignatures::where('outlet_id', $id)->get();
  return view('Outlet.outlet_esignature', compact('outlet_esignaturs'));
}

public function outlet_document($id)
{
  $outlet_document =  Outlet_documents::where('outlet_id', $id)->get();
  return view('Outlet.outlet_document', compact('outlet_document'));
}

public function outlet_bank($id)
{
  $outlet_banks =  Outlet_banks::where('outlet_id', $id)->get();
  return view('Outlet.outlet_bank', compact('outlet_banks'));
}

public function outlet_details($id)
{
  $outlet_detail =  Outlet_details::where('outlet_id', $id)->get();
  return view('Outlet.outlet_details', compact('outlet_detail'));
}

}
