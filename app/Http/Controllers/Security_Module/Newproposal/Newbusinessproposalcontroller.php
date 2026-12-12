<?php

namespace App\Http\Controllers\Security_Module\Newproposal;

use App\Http\Controllers\Controller;
use App\Security_module\Newbusinessproposal;
use App\Security_module\Newbusinessproposal_ratedetail;
use App\Security_module\Newbusinessproposal_summarydetail;
use App\Security_module\Newbusinessproposaldetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;

class Newbusinessproposalcontroller extends Controller
{
    // database column => request field
    private const SUMMARY_FIELDS = [
        'period_month_count'   => 'monthrange',
        'monthly_price'        => 'monthlyprice',
        'yearly_price'         => 'yearlyprice',
        'period_price'         => 'periodprice',
        'monthly_sscl_amount'  => 'monthlysscl',
        'yearly_sscl_amount'   => 'yearlysscl',
        'period_sscl_amount'   => 'periodsscl',
        'monthly_vat_amount'   => 'monthlyvat',
        'yearly_vat_amount'    => 'yearlyvat',
        'period_vat_amount'    => 'periodvat',
        'monthly_final_price'  => 'monthlyfinalprice',
        'yearly_final_price'   => 'yearlyfinalprice',
        'period_final_price'   => 'periodfinalprice',
        'mothly_sales'         => 'monthlysales', // DB column name spelled "mothly"
        'yearly_sales'         => 'yearlysales',
        'period_sales'         => 'periodsales',
        'monthly_cost'         => 'monthlycost',
        'yearly_cost'          => 'yearlycost',
        'period_cost'          => 'periodcost',
        'monthly_gross_profit' => 'monthlygrossprofit',
        'yearly_gross_profit'  => 'yearlygrossprofit',
        'period_gross_profit'  => 'periodgrossprofit',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $permission = Auth::user()->can('Newbusinessproposal-list');
        if (!$permission) {
            abort(403);
        }

        $shifttypes = DB::table('shift_types')->where('deleted', 0)->get();
        $titles = DB::table('job_titles')->where('occupation_group_id', 100)->get();
        $holidays = DB::table('holiday_types')->whereBetween('id', [4, 9])->get();
        $specialholidays = DB::table('holiday_types')->where('id', 8)->get();

        return view('Security.Newbusinessproposal.newbusinessproposal', compact('titles', 'holidays', 'shifttypes', 'specialholidays'));
    }

    public function insert(Request $request)
    {
        $permission = Auth::user()->can('Newbusinessproposal-create');
        if (!$permission) {
            abort(403);
        }

        $this->validate($request, [
            'documentno' => 'required',
            'employee' => 'required',
            'date' => 'required|date',
            'clientname' => 'required|string|max:255',
            'address' => 'required|string',
            'fromdate' => 'required|date',
            'todate' => 'required|date',
            'holidays' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $proposal = new Newbusinessproposal();
            foreach ($this->headerData($request) as $column => $value) {
                $proposal->$column = $value;
            }
            $proposal->status = '1';
            $proposal->create_by = Auth::id();
            $proposal->update_by = '0';
            $proposal->save();

            $this->saveChildRecords($request, $proposal->id);
        });

        return response()->json(['status' => 1, 'message' => 'New Business Proposal is successfully Inserted']);
    }

    public function edit(Request $request)
    {
        $permission = Auth::user()->can('Newbusinessproposal-edit');
        if (!$permission) {
            abort(403);
        }

        if (!$request->ajax()) {
            abort(404);
        }

        $id = $request->input('id');

        // NOTE: joins on employees.emp_id, but approvel_details/view_details join on employees.id.
        $data = DB::table('newbusinessproposals')
            ->leftJoin('employees', 'newbusinessproposals.employee_id', '=', 'employees.emp_id')
            ->select('newbusinessproposals.*', 'employees.emp_id AS empid', 'employees.emp_name_with_initial')
            ->where('newbusinessproposals.id', $id)
            ->first();

        return $this->proposalResponse($data, $id, $this->groupTitles(), 'edit');
    }

    public function update(Request $request)
    {
        $permission = Auth::user()->can('Newbusinessproposal-edit');
        if (!$permission) {
            abort(403);
        }
        $this->validate($request, [
            'hidden_id' => 'required|integer',
            'documentno' => 'required',
            'employee' => 'required',
            'date' => 'required|date',
            'clientname' => 'required|string|max:255',
            'address' => 'required|string',
            'fromdate' => 'required|date',
            'todate' => 'required|date',
            'holidays' => 'nullable|numeric|min:0',
        ]);

        $proposal = Newbusinessproposal::findOrFail($request->input('hidden_id'));

        // All or nothing: a failed insert must not leave the old rows deleted
        DB::transaction(function () use ($request, $proposal) {
            $proposal->update($this->headerData($request) + [
                'update_by' => Auth::id(),
                'updated_at' => Carbon::now()->toDateTimeString(),
            ]);

            $tables = [
                'newbusinessproposaldetails',
                'newbusinessproposal_ratedetails',
                'newbusinessproposal_summarydetails',
            ];
            foreach ($tables as $table) {
                DB::table($table)->where('newbusinessproposals_id', $proposal->id)->delete();
            }

            $this->saveChildRecords($request, $proposal->id);
        });

        return response()->json(['status' => 1, 'message' => 'New Business Proposal is Successfully Updated']);
    }

    public function delete(Request $request)
    {
        $permission = Auth::user()->can('Newbusinessproposal-delete');
        if (!$permission) {
            abort(403);
        }

        Newbusinessproposal::findOrFail($request->input('id'))->update([
            'status' => '3',
            'update_by' => Auth::id(),
            'updated_at' => Carbon::now()->toDateTimeString(),
        ]);

        return response()->json(['success' => 'New Business Proposal is successfully Deleted']);
    }

    public function approvel_details(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $id = $request->input('id');

        $data = DB::table('newbusinessproposals')
            ->leftJoin('employees', 'newbusinessproposals.employee_id', '=', 'employees.emp_id')
            ->select('newbusinessproposals.*', 'employees.emp_id AS empid', 'employees.service_no', 'employees.emp_name_with_initial')
            ->where('newbusinessproposals.id', $id)
            ->first();

        return $this->proposalResponse($data, $id, $this->groupTitles(), 'app');
    }

    public function view_details(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $id = $request->input('id');

        $data = DB::table('newbusinessproposals')
            ->leftJoin('employees', 'newbusinessproposals.employee_id', '=', 'employees.emp_id')
            ->leftJoin('users as user1', 'newbusinessproposals.approve_01_by', '=', 'user1.id')
            ->leftJoin('users as user2', 'newbusinessproposals.approve_02_by', '=', 'user2.id')
            ->leftJoin('users as user3', 'newbusinessproposals.approve_03_by', '=', 'user3.id')
            ->leftJoin('employees as emp2', 'user1.emp_id', '=', 'emp2.emp_id')
            ->leftJoin('employees as emp3', 'user2.emp_id', '=', 'emp3.emp_id')
            ->leftJoin('employees as emp4', 'user3.emp_id', '=', 'emp4.emp_id')
            ->leftJoin('job_titles as job_titles1', 'emp2.emp_job_code', '=', 'job_titles1.id')
            ->leftJoin('job_titles as job_titles2', 'emp3.emp_job_code', '=', 'job_titles2.id')
            ->leftJoin('job_titles as job_titles3', 'emp4.emp_job_code', '=', 'job_titles3.id')
            ->select(
                'newbusinessproposals.*',
                'employees.emp_id AS empid',
                'employees.service_no',
                'employees.emp_name_with_initial',
                'emp2.emp_name_with_initial AS first_app_emp',
                'emp3.emp_name_with_initial AS second_app_emp',
                'emp4.emp_name_with_initial AS third_app_emp',
                'job_titles1.title AS approveldesignation1',
                'job_titles2.title AS approveldesignation2',
                'job_titles3.title AS approveldesignation3'
            )
            ->where('newbusinessproposals.id', $id)
            ->first();

        return $this->proposalResponse($data, $id, $this->groupTitles(), 'view');
    }

    public function approve(Request $request)
    {
        $level = (int) $request->input('applevel');
        if (!in_array($level, [1, 2, 3], true)) {
            return response()->json(['error' => 'Invalid approval level'], 422);
        }

        $proposal = Newbusinessproposal::findOrFail($request->input('id'));

        if ($level > 1 && $proposal->{'approve_0' . ($level - 1)} != 1) {
            return response()->json(['error' => 'Previous approval level is pending'], 422);
        }

        $data = [
            "approve_0{$level}" => '1',
            "approve_0{$level}_time" => Carbon::now()->toDateTimeString(),
            "approve_0{$level}_by" => Auth::id(),
        ];
        if ($level === 3) {
            $data['approve_status'] = '1';
        }
        $proposal->update($data);

        return response()->json(['success' => 'New Business is successfully Approved']);
    }

    public function status($id, $statusid)
    {
        Newbusinessproposal::findOrFail($id)->update([
            'status' => $statusid == 1 ? '1' : '2',
            'update_by' => Auth::id(),
        ]);

        return redirect()->route('newbusinessproposal');
    }

    public function newbusinessgetvat(Request $request)
    {
        $date = $request->input('date');
        $vat = null;

        if ($date) {
            $vat = DB::table('vats')
                ->where('approve_status', 1)
                ->whereIn('status', [1, 2])
                ->whereDate('fromdate', '<=', $date)
                ->where(function ($query) use ($date) {
                    $query->whereDate('todate', '>=', $date)->orWhereNull('todate');
                })
                ->orderBy('fromdate', 'desc') // latest rate wins if ranges overlap
                ->first();
        }

        return response()->json([
            'vat_result' => $vat ? $vat->vat : 0,
            'sscl_result' => $vat ? $vat->sscl : 0,
        ]);
    }

    public function getdocno(Request $request)
    {
        $next = DB::table('newbusinessproposals')->count() + 1;

        return response()->json(['result' => date('dmY') . str_pad($next, 3, '0', STR_PAD_LEFT)]);
    }

    public function print(Request $request)
    {
        $content = $request->input('content');
        abort_if(empty($content), 422, 'Nothing to print');

        return response()->json([
            'pdf' => base64_encode(PDF::loadHTML($content)->output()),
            'message' => 'PDF generated successfully',
        ]);
    }

    public function getquotationdetails(Request $request)
    {
        $id = $request->input('id');

        $quotation = DB::table('quotations')->where('id', $id)->first();
        abort_if(!$quotation, 404, 'Quotation not found');

        $details = DB::table('quotationdetails')
            ->where('quotation_id', $id)
            ->whereIn('status', [1, 2])
            ->get();

        $rates = DB::table('quotation_ratedetails')->where('quotation_id', $id)->get();

        return response()->json([
            'result' => $this->buildRows($this->groupTitles(), $details, $rates, 'quotation'),
            'vat_precentage' => $quotation->vat_precentage,
            'sscl_precentage' => $quotation->sscl_precentage,
            'clientname' => $quotation->client_name,
            'address' => $quotation->client_address,
            'fromdate' => $quotation->fromdate,
            'todate' => $quotation->todate,
            'holidays' => $quotation->holidays,
            'specialholidays' => $quotation->special_holidays,
        ]);
    }


    private function headerData(Request $request)
    {
        return [
            'document_no' => $request->input('documentno'),
            'employee_id' => $request->input('employee'),
            'date' => $request->input('date'),
            'client_name' => $request->input('clientname'),
            'client_address' => $request->input('address'),
            'fromdate' => $request->input('fromdate'),
            'todate' => $request->input('todate'),
            'holidays' => $request->input('holidays'),
            'special_holidays' => $request->input('specialholidays'),
            'sscl_precentage' => $request->input('sscl_precentage'),
            'vat_precentage' => $request->input('vat_precentage'),
            'approve_status' => '0',
            'approve_01' => '0',
            'approve_02' => '0',
            'approve_03' => '0',
        ];
    }

    private function saveChildRecords(Request $request, $proposalId)
    {
        $common = [
            'newbusinessproposals_id' => $proposalId,
            'status' => '1',
            'create_by' => Auth::id(),
            'update_by' => '0',
        ];

        foreach ($request->input('DetailsArrays') as $rows) {
            foreach ($rows as $row) {
                $this->saveModel(new Newbusinessproposaldetail(), $common + [
                    'job_title_id' => $row['jobtitle'],
                    'shift_id' => $row['shift'],
                    'holiday_id' => $row['holiday'],
                    'count' => $row['value'],
                ]);
            }
        }

        foreach ($request->input('RateArrays') as $rows) {
            foreach ($rows as $row) {
                $this->saveModel(new Newbusinessproposal_ratedetail(), $common + [
                    'job_title_id' => $row['jobtitle'],
                    'rate_type' => $row['rateType'],
                    'value' => $row['value'],
                ]);
            }
        }

        $summary = $common;
        foreach (self::SUMMARY_FIELDS as $column => $field) {
            $summary[$column] = $request->input($field);
        }
        $this->saveModel(new Newbusinessproposal_summarydetail(), $summary);
    }

    // Sets attributes one by one, so $fillable is not required
    private function saveModel($model, array $data)
    {
        foreach ($data as $column => $value) {
            $model->$column = $value;
        }
        $model->save();
    }

    private function groupTitles()
    {
        return DB::table('job_titles')->where('occupation_group_id', 100)->get();
    }


    private function proposalResponse($data, $id, $titles, $mode)
    {
        abort_if(!$data, 404, 'Proposal not found');

        $details = DB::table('newbusinessproposaldetails')
            ->where('newbusinessproposals_id', $id)
            ->whereIn('status', [1, 2])
            ->get();

        $rates = DB::table('newbusinessproposal_ratedetails')
            ->where('newbusinessproposals_id', $id)
            ->get();

        return response()->json(['result' => [
            'mainData' => $data,
            'requestdata' => $this->buildRows($titles, $details, $rates, $mode),
        ]]);
    }

    // One table builder for all screens. $mode: edit | app | view | quotation
    private function buildRows($titles, $details, $rates, $mode)
    {
        $holidays = DB::table('holiday_types')->whereBetween('id', [4, 9])->get();

        $prefix = in_array($mode, ['app', 'view']) ? $mode . '_' : '';
        $suffix = $mode === 'edit' ? '2' : '';
        $readonly = in_array($mode, ['app', 'view', 'quotation']) ? ' readonly' : '';

        $counts = [];
        foreach ($details as $d) {
            $counts[$d->job_title_id][$d->holiday_id][$d->shift_id] = $d->count;
        }

        $rateValues = [];
        foreach ($rates as $r) {
            $rateValues[$r->job_title_id][$r->rate_type] = $r->value;
        }

        $html = '';

        foreach ($titles as $title) {
            $html .= '<tr><th id="' . $title->id . '">' . e($title->title) . '</th>';

            // Always two rate cells, in the same order, so columns never shift
            foreach (['shiftrate', 'salaryrate'] as $type) {
                $isSalary = $type === 'salaryrate';
                $class = "text-center {$prefix}rate-input{$suffix}";
                $events = '';
                $lock = $readonly;

                if ($mode === 'edit') {
                    $events = ' onkeyup="' . ($isSalary ? 'checkpricevalidate2();' : '') . 'calculateTotal2();"';
                } elseif ($mode === 'quotation' && $isSalary) {
                    $class .= ' salaryrate-input';
                    $events = ' onkeyup="checkpricevalidate()"';
                    $lock = ''; // salary rate stays editable
                }

                $value = isset($rateValues[$title->id][$type]) ? $rateValues[$title->id][$type] : '';
                $name = "{$prefix}{$title->id}_{$type}{$suffix}";

                $html .= '<td class="text-center"><input type="number" class="' . $class . '"' . $events
                    . " {$prefix}rate_type{$suffix}=\"{$type}\""
                    . " {$prefix}jobtitle_id{$suffix}=\"{$title->id}\""
                    . ' style="width: 70px;border: none; background-color: transparent"'
                    . ' id="' . e($name) . '" name="' . e($name) . '" value="' . e($value) . '"' . $lock . '></td>';
            }

            foreach ($holidays as $holiday) {
                foreach ([2 => 'day', 3 => 'night'] as $shiftId => $time) {
                    $value = isset($counts[$title->id][$holiday->id][$shiftId]) ? $counts[$title->id][$holiday->id][$shiftId] : '';
                    $name = $prefix . $title->title . $holiday->name . '_' . $time . $suffix;
                    $events = $mode === 'edit' ? ' onkeyup="calculateTotal2()"' : '';

                    $html .= '<td class="text-center"><input type="number" class="text-center ' . "{$prefix}holiday-input{$suffix}" . '"' . $events
                        . " {$prefix}jobtitle_id{$suffix}=\"{$title->id}\""
                        . " {$prefix}shift_id{$suffix}=\"{$shiftId}\""
                        . " {$prefix}holiday_id{$suffix}=\"{$holiday->id}\""
                        . " {$prefix}data-holiday{$suffix}=\"" . e($holiday->name) . '"'
                        . " {$prefix}data-time{$suffix}=\"{$time}\""
                        . ' style="width: 55px; border: none; background-color: transparent"'
                        . ' id="' . e($name) . '" name="' . e($name) . '" value="' . e($value) . '"' . $readonly . '></td>';
                }
            }

            $html .= '</tr>';
        }

        return $html;
    }
}