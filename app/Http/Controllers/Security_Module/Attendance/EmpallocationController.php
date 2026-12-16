<?php

namespace App\Http\Controllers\Security_Module\Attendance;

use App\Http\Controllers\Controller;
use App\Security_module\Empattendances;
use App\Security_module\Employeetransfer;
use App\Security_module\Employeetransfer_detail;
use App\Security_module\Subregion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Facades\Datatables;

class EmpallocationController extends Controller
{
    public function index()
    {
          $permission = Auth::user()->can('Employee-Transfer-list');
        if (!$permission) {
            abort(403);
        }

        $subregion = Subregion::whereIn('status', [1, 2])
            ->where('approve_status', 1)
            ->orderBy('id')
            ->get();

        return view('Security.EmployeeAllocation.employeetransfer', compact('subregion'));
    }

    public function validatetransfers(Request $request)
    {
        $results = [];
        $anyExisting = 0;

        foreach ((array) $request->input('tableData') as $row) {
            $exists = $this->hasOverlap($row['col_1'], $row['col_6'], $row['col_7']) ? 1 : 0;
            $anyExisting = $anyExisting || $exists ? 1 : 0;
            $results[] = ['empid' => $row['col_1'], 'exists' => $exists];
        }

        return response()->json(['results' => $results, 'anyExistingTransfer' => $anyExisting]);
    }

    private function hasOverlap($empId, $from, $to)
    {
        return Employeetransfer_detail::join('employeetransfers', 'employeetransfers.id', '=', 'employeetransfer_details.transfer_id')
            ->where('employeetransfer_details.emp_id', $empId)
            ->where('employeetransfer_details.from_date', '<=', $to)
            ->where('employeetransfer_details.to_date', '>=', $from)
            ->where('employeetransfer_details.status', 1)
            ->where('employeetransfers.status', 1)
            ->exists();
    }

    public function insert(Request $request)
    {
        $permission = Auth::user()->can('Employee-Transfer-create');
        if (!$permission) {
            abort(403);
        }

        $tableData = (array) $request->input('tableData');

        if (empty($tableData)) {
            return response()->json(['status' => 0, 'message' => 'Please add at least one employee']);
        }

        // If any row fails, nothing is saved
        DB::transaction(function () use ($request, $tableData) {
            $transfer = new Employeetransfer();
            $transfer->subregion_id_to = $request->input('subregionto');
            $transfer->status = '1';
            $transfer->approve_status = '0';
            $transfer->approve_01 = '0';
            $transfer->approve_02 = '0';
            $transfer->approve_03 = '0';
            $transfer->delete_status = '0';
            $transfer->create_by = Auth::id();
            $transfer->update_by = '0';
            $transfer->save();

            foreach ($tableData as $row) {
                $detail = new Employeetransfer_detail();
                $detail->transfer_id = $transfer->id;
                $detail->emp_id = $row['col_1'];
                $detail->service_no = $row['col_2'];
                $detail->from_date = $row['col_6'];
                $detail->to_date = $row['col_7'];
                $detail->emp_subregion_from = $row['col_8'];
                $detail->status = '1';
                $detail->delete_status = '0';
                $detail->create_by = Auth::id();
                $detail->update_by = '0';
                $detail->save();
            }
        });

        return response()->json(['status' => 1, 'message' => 'Employee Transfer is Successfully Created']);
    }

    public function displaytransferlist()
    {
        $permission = Auth::user()->can('Employee-Transfer-list');
        if (!$permission) {
            abort(403);
        }

        $requests = DB::table('employeetransfers')
            ->leftJoin('subregions', 'employeetransfers.subregion_id_to', '=', 'subregions.id')
            ->join('employeetransfer_details', 'employeetransfers.id', '=', 'employeetransfer_details.transfer_id')
            ->select(
                'employeetransfers.*',
                'employeetransfers.id AS transid',
                'subregions.subregion AS transferregion',
                DB::raw('COUNT(employeetransfer_details.id) AS details_count')
            )
            ->whereIn('employeetransfers.status', [1, 2])
            ->where('employeetransfer_details.status', 1)
            ->groupBy('employeetransfers.id')
            ->get();

        return Datatables::of($requests)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '';

                if ($row->approve_01 == 0) {
                    $btn .= ' <button name="appL1" id="'.$row->id.'" class="appL1 btn btn-danger btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                }
                if ($row->approve_01 == 1 && $row->approve_02 == 0) {
                    $btn .= ' <button name="appL2" id="'.$row->id.'" class="appL2 btn btn-warning btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                }
                if ($row->approve_02 == 1 && $row->approve_03 == 0) {
                    $btn .= ' <button name="appL3" id="'.$row->id.'" class="appL3 btn btn-info btn-sm" type="submit"><i class="fas fa-level-up-alt"></i></button>';
                }

                $btn .= ' <button name="view" id="'.$row->id.'" class="view btn btn-dark btn-sm" type="submit"><i class="fas fa-eye"></i></button>';
                $btn .= ' <button name="edit" id="'.$row->id.'" class="edit btn btn-primary btn-sm" type="submit"><i class="fas fa-pencil-alt"></i></button>';

                if ($row->status == 1) {
                    $btn .= ' <a href="'.route('emptransferstatus', ['id' => $row->id, 'stasus' => 2]).'" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 "><i class="fas fa-check"></i></a>';
                } else {
                    $btn .= '&nbsp;<a href="'.route('emptransferstatus', ['id' => $row->id, 'stasus' => 1]).'" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 "><i class="fas fa-times"></i></a>';
                }

                $btn .= ' <button name="delete" id="'.$row->id.'" class="delete btn btn-danger btn-sm"><i class="far fa-trash-alt"></i></button>';

                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }


    private function transferDetails($transferId)
    {
        return DB::table('employeetransfer_details')
            ->leftJoin('employees', 'employeetransfer_details.emp_id', '=', 'employees.emp_id')
            ->leftJoin('employeetransfers', 'employeetransfer_details.transfer_id', '=', 'employeetransfers.id')
            ->leftJoin('subregions as subregion_from', 'employeetransfer_details.emp_subregion_from', '=', 'subregion_from.id')
            ->leftJoin('subregions as subregion_to', 'employeetransfers.subregion_id_to', '=', 'subregion_to.id')
            ->select(
                'employeetransfer_details.*',
                'employeetransfers.subregion_id_to AS subregion_idto',
                'subregion_from.subregion AS empsubregion',
                'subregion_to.subregion AS empsubregionto',
                'employees.emp_name_with_initial AS empname',
                'employees.emp_fullname AS empfullname',
                'employees.service_no AS emp_service_no'
            )
            ->where('employeetransfer_details.transfer_id', $transferId)
            ->where('employeetransfer_details.status', 1)
            ->get();
    }

    private function transferResponse($id, $detailHtml)
    {
        $transfer = DB::table('employeetransfers')->where('id', $id)->first();
        abort_if(!$transfer, 404, 'Transfer not found');

        return response()->json(['result' => ['mainData' => $transfer, 'detaildata' => $detailHtml]]);
    }

    public function edit(Request $request)
    {
        $permission = Auth::user()->can('Employee-Transfer-edit');
            if (!$permission) {
                abort(403);
            }

        $id = $request->input('id');
        $html = '';

        foreach ($this->transferDetails($id) as $row) {
            $html .= '<tr>';
            $html .= '<td>'.e($row->emp_id).'</td>';
            $html .= '<td>'.e($row->service_no ?: $row->emp_service_no).'</td>';
            $html .= '<td>'.e($row->empname).'</td>';
            $html .= '<td><select class="form-control form-control-sm" readonly><option value="'.e($row->emp_subregion_from).'">'.e($row->empsubregion).'</option></select></td>';
            $html .= '<td><select class="form-control form-control-sm" readonly><option value="'.e($row->subregion_idto).'">'.e($row->empsubregionto).'</option></select></td>';
            $html .= '<td><input type="date" id="fromdate" name="fromdate" class="form-control form-control-sm" value="'.e($row->from_date).'" required></td>';
            $html .= '<td><input type="date" id="todate" name="todate" class="form-control form-control-sm" value="'.e($row->to_date).'" required></td>';
            $html .= '<td class="d-none">'.$row->id.'</td>';
            $html .= '<td class="d-none"><input type="hidden" id="hiddenid" name="hiddenid" value="'.$row->id.'"></td>';
            $html .= '<td id="actionrow"><button type="button" id="'.$row->id.'" class="btnDeletelist btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button></td>';
            $html .= '</tr>';
        }

        return $this->transferResponse($id, $html);
    }

    public function approvedetails(Request $request)
    {
        $id = $request->input('id');
        $html = '';

        foreach ($this->transferDetails($id) as $row) {
            $cells = [
                $row->emp_id,
                $row->service_no ?: $row->emp_service_no,
                $row->empfullname,
                $row->empsubregion,
                $row->empsubregionto,
                $row->from_date,
                $row->to_date,
            ];
            $html .= '<tr><td>'.implode('</td><td>', array_map('e', $cells)).'</td></tr>';
        }

        return $this->transferResponse($id, $html);
    }

    public function deletelist(Request $request)
    {


        $detail = Employeetransfer_detail::findOrFail($request->input('id'));

        // Attendance is assumed to be saved against employees.emp_id
        $empCode = DB::table('employees')->where('emp_id', $detail->emp_id)->value('emp_id');

        $hasAttendance = Empattendances::where('emp_id', $empCode)
            ->whereBetween('date', [$detail->from_date, $detail->to_date])
            ->exists();

        if ($hasAttendance) {
            return response()->json(['error' => 'There are attendance records for this employee during the specified period. Cannot delete.']);
        }

        $detail->update(['status' => '3', 'delete_status' => '1', 'update_by' => Auth::id()]);

        return response()->json(['success' => 'Employee Transfer list is successfully Deleted']);
    }

    public function update(Request $request)
    {
         $permission = Auth::user()->can('Employee-Transfer-edit');
        if (!$permission) {
            abort(403);
        }
        
        $transfer = Employeetransfer::findOrFail($request->input('hidden_id'));

        DB::transaction(function () use ($request, $transfer) {
            // Keep the old value if the modal does not send a new one
            $transfer->subregion_id_to = $request->input('subregionto') ?: $transfer->subregion_id_to;
            $transfer->approve_status = '0';
            $transfer->approve_01 = '0';
            $transfer->approve_02 = '0';
            $transfer->approve_03 = '0';
            $transfer->update_by = Auth::id();
            $transfer->save();

            foreach ((array) $request->input('tableData') as $row) {
                if (!isset($row['col_8'])) {
                    continue;
                }

                $detail = Employeetransfer_detail::where('transfer_id', $transfer->id)->find($row['col_8']);

                if ($detail) {
                    $detail->from_date = $row['col_6'];
                    $detail->to_date = $row['col_7'];
                    $detail->update_by = Auth::id();
                    $detail->save();
                }
            }
        });

        return response()->json(['status' => 1, 'message' => 'Employee Transfer is Successfully Updated']);
    }

    public function delete(Request $request)
    {
        $permission = Auth::user()->can('Employee-Transfer-delete');
        if (!$permission) {
            abort(403);
        }

        $transfer = Employeetransfer::findOrFail($request->input('id'));
        $data = [
            'status' => '3',
            'delete_status' => '1',
            'update_by' => Auth::id(),
            'updated_at' => Carbon::now(),
        ];

        DB::transaction(function () use ($transfer, $data) {
            $transfer->update($data);
            Employeetransfer_detail::where('transfer_id', $transfer->id)->update($data);
        });

        return response()->json(['success' => 'Employee Transfer is successfully Deleted']);
    }

    public function status($id, $statusid)
    {
        $permission = Auth::user()->can('Employee-Transfer-status');
        if (!$permission) {
            abort(403);
        }
        Employeetransfer::findOrFail($id)->update([
            'status' => $statusid == 1 ? '1' : '2',
            'update_by' => Auth::id(),
        ]);

        return redirect()->route('allocation');
    }

    public function approve(Request $request)
    {
        $level = (int) $request->input('applevel');
        abort_if(!in_array($level, [1, 2, 3]), 422, 'Invalid approval level');

        $data = [
            "approve_0{$level}" => '1',
            "approve_0{$level}_time" => Carbon::now(),
            "approve_0{$level}_by" => Auth::id(),
        ];

        if ($level === 3) {
            $data['approve_status'] = '1';
        }

        Employeetransfer::findOrFail($request->input('id'))->update($data);

        return response()->json(['success' => 'Employee Transfer is successfully Approved']);
    }

    public function employeeselect(Request $request)
    {
        $data = DB::table('employees')
            ->select('employees.*')
            // bound values: a name with an apostrophe no longer breaks the query
            ->selectRaw('? as fromsubregion, ? as tosubregion', [
                $request->input('fromsubregion'),
                $request->input('tosubregion'),
            ])
            ->where('subregion_id', $request->input('subregion_from'))
            ->where('deleted', 0)
            ->where('emp_category', 2)
            ->get();

        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return ' <button name="add-row" id="'.$row->id.'" class="add-row btn btn-primary btn-sm" type="submit"><i class="fas fa-plus"></i></button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function getsearchempinfo(Request $request)
    {
        $search = '%'.$request->input('search').'%';

        $employees = DB::table('employees')
            ->where('subregion_id', $request->input('subregion_id'))
            ->where('deleted', 0)
            ->where('emp_category', 2)
            ->where(function ($query) use ($search) {
                $query->where('emp_national_id', 'like', $search)
                    ->orWhere('service_no', 'like', $search)
                    ->orWhere('emp_name_with_initial', 'like', $search);
            })
            ->limit(5)
            ->get();

        return response()->json($employees);
    }
}