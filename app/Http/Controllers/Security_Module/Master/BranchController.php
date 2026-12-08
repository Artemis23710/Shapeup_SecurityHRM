<?php

namespace App\Http\Controllers\Security_Module\Master;

use App\Http\Controllers\Controller;
use App\Security_module\branchcontact;
use App\Security_module\Customer;
use App\Security_module\Subcustomer;
use App\Security_module\Subregion;
use App\Security_module\Customerbranch;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Facades\Datatables;
use Illuminate\Support\Facades\Gate;

class Branchcontroller extends Controller
{
    public function index()
    {
        $permission = Auth::user()->can('branch-list');
        if (!$permission) {
            abort(403);
        }

        $subregions = Subregion::orderBy('id', 'asc')
        ->whereIn('subregions.status', [1, 2])
        ->where('subregions.approve_status', 1)
        ->get();

        $clients = Customer::orderBy('id', 'asc')
        ->whereIn('customers.status', [1, 2])
        ->where('customers.approve_status', 1)
        ->get();
        $subclients = Subcustomer::orderBy('id' ,'asc')
        ->whereIn('subcustomers.status', [1, 2])
        ->where('subcustomers.approve_status', 1)
        ->get();

        return view('Security.Customers.branch' , compact('subregions','clients' ,'subclients'));
    }



    public function insert(Request $request){
       $permission = Auth::user()->can('branch-create');
        if (!$permission) {
            abort(403);
        }

        $customer = new Customerbranch();
        $branchName = addslashes($request->input('cusname'));

        $customer->branch_name = $branchName;
        $customer->address1 = $request->input('line_1');
        $customer->address2 = $request->input('line_2');
        $customer->city = $request->input('line_3');
        $customer->subregion_id = $request->input('subregion_id');
        $customer->customer_id = $request->input('customer_id');
        $customer->subcustomer_id = $request->input('subcustomer');
        $customer->approve_status = '0';
        $customer->status = '1';
        $customer->approve_01 = '0';
        $customer->approve_02 = '0';
        $customer->approve_03 = '0';
        $customer->create_by = Auth::id();
        $customer->update_by = '0';
        $customer->save();
        return response()->json(['success' => 'Customer Branch is successfully Inserted']);
    }



    public function edit(Request $request)
    {
        $permission = Auth::user()->can('branch-edit');
        if (!$permission) {
            abort(403);
        }

        $id = Request('id');
        if (request()->ajax()){
            $data = DB::table('customerbranches')
            ->select('customerbranches.*')
            ->where('customerbranches.id', $id)
            ->get(); 
            return response() ->json(['result'=> $data[0]]);
        }
    }

    public function update(Request $request){

        $permission = Auth::user()->can('branch-edit');
        if (!$permission) {
            abort(403);
        }
       
        $current_date_time = Carbon::now()->toDateTimeString();

        $id =  $request->hidden_id ;
        $branchName = addslashes($request->input('cusname'));
        $form_data = array(

                'branch_name' => $branchName,
                'address1' => $request->line_1,
                'address2' => $request->line_2,
                'city' => $request->line_3,
                'subregion_id' => $request->subregion_id,
                'customer_id' => $request->customer_id,
                'subcustomer_id' => $request->subcustomer,
                'approve_status' =>  '0',
                'approve_01' =>  '0',
                'approve_02' =>  '0',
                'approve_03' =>  '0',
                'update_by' => Auth::id(),
                'updated_at' => $current_date_time, 
            );

            Customerbranch::findOrFail($id)
        ->update($form_data);
        
        return response()->json(['success' => 'Customer Branch is Successfully Updated']);
    }

    public function delete(Request $request){

        $permission = Auth::user()->can('branch-delete');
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
        Customerbranch::findOrFail($id)
        ->update($form_data);

        return response()->json(['success' => 'Customer Branch is successfully Deleted']);

    }

  

    public function status($id,$statusid){

     $permission = Auth::user()->can('branch-status');
        if (!$permission) {
            abort(403);
        }


        if($statusid == 1){
            $form_data = array(
                'status' =>  '1',
                'update_by' => Auth::id(),
            );
            Customerbranch::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('branchers');
        } else{
            $form_data = array(
                'status' =>  '2',
                'update_by' => Auth::id(),
            );
            Customerbranch::findOrFail($id)
            ->update($form_data);
    
            return redirect()->route('branchers');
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
            Customerbranch::findOrFail($id)
            ->update($form_data);

            // approve contact details
            branchcontact::where('branch_id', $id)
            ->update([
                'approve_01' =>  '1',
                'approve_01_time' => $current_date_time,
                'approve_01_by' => Auth::id(),
            ]);

            return response()->json(['success' => 'Customer Branch is successfully Approved']);

         }elseif($applevel == 2){
            $form_data = array(
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
            );
            Customerbranch::findOrFail($id)
           ->update($form_data);

              // approve contact details
              branchcontact::where('branch_id', $id)
              ->update([
                'approve_02' =>  '1',
                'approve_02_time' => $current_date_time,
                'approve_02_by' => Auth::id(),
              ]);
  
            return response()->json(['success' => 'Customer Branch is successfully Approved']);

         }else{
            $form_data = array(
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
            );
            Customerbranch::findOrFail($id)
            ->update($form_data);

               // approve contact details
               branchcontact::where('branch_id', $id)
               ->update([
                'approve_status' =>  '1',
                'approve_03' =>  '1',
                'approve_03_time' => $current_date_time,
                'approve_03_by' => Auth::id(),
               ]);
   
           return response()->json(['success' => 'Customer Branch is successfully Approved']);
          }
    }

    public function getSubCustomers($customerId)
    {
        $subCustomers = DB::table('subcustomers')->select('subcustomers.*')->where('customer_id', '=', $customerId)->get();

        return response()->json($subCustomers);
    }
}
