<?php

namespace App\Http\Controllers\Security_Module\Master;

use App\Http\Controllers\Controller;
use App\Security_module\Region;
use App\Security_module\Subregion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Facades\Datatables;
use Illuminate\Support\Facades\Gate;

class Subregioncontroller extends Controller
{
    public function index()
    {
        $permission = Auth::user()->can('Sub-Region-list');
        if (!$permission) {
            abort(403);
        }


        $regions = Region::orderBy('id', 'asc')
        ->whereIn('regions.status', [1, 2])
        ->where('regions.approve_status', 1)
        ->get();
      
        return view('Security.Customers.subregion', compact('regions') );

    }

    public function insert(Request $request){
        
        $permission = Auth::user()->can('Sub-Region-create');
        if (!$permission) {
            abort(403);
        }
       
    
        $user = Auth::user();

        $subreg = new Subregion();
        $subreg->subregion = $request->input('subregion');
        $subreg->region_id = $request->input('region_id');
        $subreg->status = '1';
        $subreg->approve_status = '0';
        $subreg->approve_01 = '0';
        $subreg->approve_02 = '0';
        $subreg->approve_03 = '0';
        $subreg->create_by = Auth::id();
        $subreg->update_by = '0';
        $subreg->save();
        return response()->json(['success' => 'Sub Region is successfully Inserted']);
    }


    public function typelist()
    {

        $permission = Auth::user()->can('Sub-Region-list');
        if (!$permission) {
            abort(403);
        }

        $types = DB::table('subregions')
        ->leftjoin('regions','subregions.region_id','=','regions.id')
            ->select('subregions.*','regions.region')
            ->whereIn('subregions.status', [1, 2])
            ->get();

            return Datatables::of($types)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '';
             
                    if($row->approve_01 == 0){
                        $btn .= ' <button name="appL1" id="'.$row->id.'" class="appL1 btn btn-danger btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                    }
              
                    if($row->approve_01 == 1 && $row->approve_02 == 0){
                        $btn .= ' <button name="appL2" id="'.$row->id.'" class="appL2 btn btn-warning btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                    }
               
                    if($row->approve_02 == 1 && $row->approve_03 == 0 ){
                        $btn .= ' <button name="appL3" id="'.$row->id.'" class="appL3 btn btn-info btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                    }
                
                $btn .= ' <a href="'.route('subregionalmanger',['id' => $row->id]) .'" target="_self" class="btn btn-info btn-sm mr-1 "><i class="fas fa-user"></i></a>';
                        
               
                            $btn .= ' <button name="edit" id="'.$row->id.'" class="edit btn btn-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';
                     

                        if($row->status == 1){
                            $btn .= ' <a href="'.route('subregstatus', ['id' => $row->id, 'stasus' => 2]) .'" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 "><i class="fas fa-check"></i></a>';
                        }else{
                            $btn .= '&nbsp;<a href="'.route('subregstatus', ['id' => $row->id, 'stasus' => 1]) .'" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 "><i class="fas fa-times"></i></a>';
                        }
                  
                    $btn .= ' <button name="delete" id="'.$row->id.'" class="delete btn btn-danger btn-sm"><i class="far fa-trash-alt"></i></button>';
                
              
                return $btn;
            })
           
            ->rawColumns(['action'])
            ->make(true);
    }

    public function edit(Request $request){
        
      $permission = Auth::user()->can('Sub-Region-edit');
        if (!$permission) {
            abort(403);
        }


        $id = Request('id');
        if (request()->ajax()){
        $data = DB::table('subregions')
        ->select('subregions.*')
        ->where('subregions.id', $id)
        ->get(); 
        return response() ->json(['result'=> $data[0]]);
    }
    }
    public function update(Request $request){
        $permission = Auth::user()->can('Sub-Region-edit');
        if (!$permission) {
            abort(403);
        }
       
        $current_date_time = Carbon::now()->toDateTimeString();

        $id =  $request->hidden_id ;
        $form_data = array(
                'subregion' => $request->subregion,
                'region_id' => $request->region_id,
                'approve_status' =>  '0',
                'approve_01' =>  '0',
                'approve_02' =>  '0',
                'approve_03' =>  '0',
                'update_by' => Auth::id(),
                'updated_at' => $current_date_time,
            );

            Subregion::findOrFail($id)
        ->update($form_data);
        
        return response()->json(['success' => 'Sub Region is Successfully Updated']);
    }

    public function delete(Request $request){

       $permission = Auth::user()->can('Sub-Region-delete');
        if (!$permission) {
            abort(403);
        }
        
        
            $id = Request('id');
        $current_date_time = Carbon::now()->toDateTimeString();
        $form_data = array(
            'status' =>  '3',
            'update_by' => Auth::id(),
            'updated_at' => $current_date_time,
        );
        Subregion::findOrFail($id)
        ->update($form_data);

        return response()->json(['success' => 'Sub Region is successfully Deleted']);

    }
   
    public function status($id,$statusid){

      $permission = Auth::user()->can('Sub-Region-status');
        if (!$permission) {
            abort(403);
        }


        if($statusid == 1){
            $form_data = array(
                'status' =>  '1',
                'update_by' => Auth::id(),
            );
            Subregion::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('subregions');

        } else{
            $form_data = array(
                'status' =>  '2',
                'update_by' => Auth::id(),
            );
            Subregion::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('subregions');

        }

    }

     public function approve(Request $request){

      
       
       
            $id = Request('id');
            $applevel = Request('applevel');
            $current_date_time = Carbon::now()->toDateTimeString();
   
            if($applevel == 1){
               
               $form_data = array(
                   'approve_01' =>  '1',
                   'approve_01_time' => $current_date_time,
                   'approve_01_by' => Auth::id(),
               );
               Subregion::findOrFail($id)
               ->update($form_data);
   
               return response()->json(['success' => 'Sub Region is successfully Approved']);
   
            }elseif($applevel == 2){
               $form_data = array(
                   'approve_02' =>  '1',
                   'approve_02_time' => $current_date_time,
                   'approve_02_by' => Auth::id(),
               );
               Subregion::findOrFail($id)
              ->update($form_data);
   
               return response()->json(['success' => 'Sub Region is successfully Approved']);
   
            }else{
               $form_data = array(
                   'approve_status' =>  '1',
                   'approve_03' =>  '1',
                   'approve_03_time' => $current_date_time,
                   'approve_03_by' => Auth::id(),
               );
               Subregion::findOrFail($id)
               ->update($form_data);
   
              return response()->json(['success' => 'Sub Region is successfully Approved']);
             }
    }

}
