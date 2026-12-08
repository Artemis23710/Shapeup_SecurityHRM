<?php

namespace App\Http\Controllers\Security_Module\Master;

use App\Http\Controllers\Controller;
use App\Security_module\Customer;
use App\Security_module\customercontact;
use App\Security_module\Subcustomer;
use App\Security_module\Subcustomercontact;
use App\Security_module\Subregion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Facades\Datatables;
use Illuminate\Support\Facades\Gate;

class Subcustomercontroller extends Controller
{
    public function index()
    {

      $permission = Auth::user()->can('customer-list');
        if (!$permission) {
            abort(403);
        }

        $subregions = Subregion::orderBy('id', 'asc')
        ->whereIn('subregions.status', [1, 2])
        ->where('subregions.approve_status', 1)
        ->get();

        $customers = Customer::orderBy('id', 'asc')
        ->whereIn('customers.status', [1, 2])
        ->where('customers.approve_status', 1)
        ->get();

        return view('Security.Customers.subcustomer' , compact('subregions' ,'customers'));
    }

    public function insert(Request $request){
    
       $permission = Auth::user()->can('customer-create');
        if (!$permission) {
            abort(403);
        }

        $user = Auth::user();

        $customer = new Subcustomer();
        $customer->customer_id = $request->input('customer_id');
        $customer->sub_name = $request->input('cusname');
        $customer->address1 = $request->input('line_1');
        $customer->address2 = $request->input('line_2');
        $customer->city = $request->input('line_3');
        $customer->subregion_id = $request->input('subregion_id');
        $customer->pay_by = $request->input('payby');
        $customer->approve_01 = '0';
        $customer->approve_02 = '0';
        $customer->approve_03 = '0';
        $customer->status = '1';
        $customer->create_by = Auth::id();
        $customer->update_by = '0';
        $customer->save();
        return response()->json(['success' => 'Sub Customer is successfully Inserted']);
    }


    public function list()
    {
         $permission = Auth::user()->can('customer-list');
        if (!$permission) {
            abort(403);
        }
        $types = DB::table('subcustomers')
            ->leftjoin('subregions','subcustomers.subregion_id','=','subregions.id')
            ->leftjoin('customers','subcustomers.customer_id','=','customers.id')
            ->select('subcustomers.*' ,'subregions.subregion' ,'customers.name')
            ->whereIn('subcustomers.status', [1, 2])
            ->get();

            return Datatables::of($types)
            ->addIndexColumn()
            ->addColumn('payby', function ($row) {
                $label = '';
               if($row->pay_by == 1 ){
                $label .= 'Company';

               }else{
                $label .= 'Branch';
               }

              
                return $label;
            })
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
               
                    $btn .= ' <button name="edit" id="'.$row->id.'" class="edit btn btn-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';
                

                $btn .= ' <a href="'.route('subcuscontact',['id' => $row->id]) .'" target="_self" class="btn btn-info btn-sm mr-1 "><i class="fas fa-phone"></i></a>';
            
                
              
                    if($row->status == 1){
                        $btn .= ' <a href="'.route('subcustomerstatus', ['id' => $row->id, 'stasus' => 2]) .'" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 "><i class="fas fa-check"></i></a>';
                    }else{
                        $btn .= '&nbsp;<a href="'.route('subcustomerstatus', ['id' => $row->id, 'stasus' => 1]) .'" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 "><i class="fas fa-times"></i></a>';
                    }
               
                    $btn .= ' <button name="delete" id="'.$row->id.'" class="delete btn btn-danger btn-sm"><i class="far fa-trash-alt"></i></button>';
                
            
                return $btn;
            })
           
            ->rawColumns(['action'])
            ->make(true);
    }



    public function edit(Request $request)
    {
       $permission = Auth::user()->can('customer-edit');
        if (!$permission) {
            abort(403);
        }
       
        $id = Request('id');
        if (request()->ajax()){
        $data = DB::table('subcustomers')
        ->select('subcustomers.*')
        ->where('subcustomers.id', $id)
        ->get(); 
        return response() ->json(['result'=> $data[0]]);
       }
    }

    public function update(Request $request){

       $permission = Auth::user()->can('customer-edit');
        if (!$permission) {
            abort(403);
        }

        $current_date_time = Carbon::now()->toDateTimeString();

        $id =  $request->hidden_id ;
        $form_data = array(
            'customer_id' => $request->customer_id,
                'sub_name' => $request->cusname,
                'address1' => $request->line_1,
                'address2' => $request->line_2,
                'city' => $request->line_3,
                'subregion_id' => $request->subregion_id,
                'pay_by'=> $request->payby,
                'approve_status' =>  '0',
                'approve_01' =>  '0',
                'approve_02' =>  '0',
                'approve_03' =>  '0',
                'update_by' => Auth::id(),
                'updated_at' => $current_date_time,
            );
            
            Subcustomer::findOrFail($id)
        ->update($form_data);
        
        return response()->json(['success' => 'Sub Customer is Successfully Updated']);
    }




    public function delete(Request $request){

        $permission = Auth::user()->can('customer-delete');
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
        Subcustomer::findOrFail($id)
        ->update($form_data);

        return response()->json(['success' => 'Sub Customer is successfully Deleted']);

    }


    public function status($id,$statusid){

        $permission = Auth::user()->can('customer-status');
        if (!$permission) {
            abort(403);
        }

        if($statusid == 1){
            $form_data = array(
                'status' =>  '1',
                'update_by' => Auth::id(),
            );
            Subcustomer::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('subcustomers');
        } else{
            $form_data = array(
                'status' =>  '2',
                'update_by' => Auth::id(),
            );
            Subcustomer::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('subcustomers');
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
            Subcustomer::findOrFail($id)
            ->update($form_data);

            // approve contact details
            Subcustomercontact::where('subcustomer_id', $id)
            ->update([
                'approve_01' =>  '1',
                'approve_01_time' => $current_date_time,
                'approve_01_by' => Auth::id(),
            ]);

            return response()->json(['success' => 'Customer is successfully Approved']);

         }elseif($applevel == 2){
            $form_data = array(
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
            );
            Subcustomer::findOrFail($id)
           ->update($form_data);

              // approve contact details
              Subcustomercontact::where('subcustomer_id', $id)
              ->update([
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
              ]);
  
            return response()->json(['success' => 'Customer is successfully Approved']);

         }else{
            $form_data = array(
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
            );
            Subcustomer::findOrFail($id)
            ->update($form_data);

               // approve contact details
               Subcustomercontact::where('subcustomer_id', $id)
               ->update([
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
               ]);
   
           return response()->json(['success' => 'Customer is successfully Approved']);
          }


    }
}
