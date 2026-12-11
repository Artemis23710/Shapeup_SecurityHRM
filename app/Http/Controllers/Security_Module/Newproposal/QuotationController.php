<?php

namespace App\Http\Controllers\Security_Module\Newproposal;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Security_module\Newbusinessproposal;
use App\Security_module\Quotation;
use App\Security_module\Quotation_ratedetail;
use App\Security_module\Quotation_summarydetails;
use App\Security_module\Quotationdetail;
use Auth;
use Carbon\Carbon;
use DB;
use PDF;

class QuotationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!Auth::user()->can('Quotation-list')) {
            abort(403);
        }

        $titles = $this->jobTitles();
        $holidays = $this->holidayTypes();

        $newbusinessproposals = $this->availableProposals()
            ->select('newbusinessproposals.id', 'newbusinessproposals.document_no')
            ->get();

        return view('Security.Quotation.quotation', compact('newbusinessproposals', 'titles', 'holidays'));
    }

    public function insert(Request $request)
    {
        if (!Auth::user()->can('Quotation-create')) {
            abort(403);
        }

        $this->validate($request, [
            'newbusiness' => 'required',
            'date' => 'required|date',
            'fromdate' => 'required|date',
            'todate' => 'required|date',
        ]);

     
        $result = DB::transaction(function () use ($request) {

            $proposal = Newbusinessproposal::lockForUpdate()->findOrFail($request->input('newbusiness'));

            if ($proposal->approve_status != 1 || $proposal->quotation_issue_status != 0) {
                return ['status' => 2, 'message' => 'This New Business Proposal is not available for a quotation'];
            }

            $documentNo = $request->input('documentno');
            if (!$documentNo || DB::table('quotations')->where('document_no', $documentNo)->exists()) {
                $documentNo = 'QUO-' . $this->nextDocumentNumber();
            }

            $quotation = new Quotation();
            $quotation->newbusiness_id = $request->input('newbusiness');
            $quotation->document_no = $documentNo;
            $quotation->date = $request->input('date');
            $quotation->client_name = $request->input('clientname');
            $quotation->client_address = $request->input('address');
            $quotation->fromdate = $request->input('fromdate');
            $quotation->todate = $request->input('todate');
            $quotation->holidays = (int) $request->input('holidays');
            $quotation->special_holidays = (int) $request->input('specialholidays');
            $quotation->sscl_precentage = $request->input('sscl_precentage');
            $quotation->vat_precentage = $request->input('vat_precentage');
            $quotation->status = '1';
            $quotation->approve_status = '0';
            $quotation->approve_01 = '0';
            $quotation->approve_02 = '0';
            $quotation->approve_03 = '0';
            $quotation->create_by = Auth::id();
            $quotation->update_by = '0';
            $quotation->save();

            $this->saveRateTables($quotation->id, $request);
            $this->saveSummary($quotation->id, $request);

            $proposal->quotation_issue_status = '1';
            $proposal->save();

            return ['status' => 1, 'message' => 'Quotation is successfully Inserted'];
        });

        return response()->json($result);
    }


    public function edit(Request $request)
    {
        if (!Auth::user()->can('Quotation-edit')) {
            abort(403);
        }

        $id = $request->input('id');

        $quotation = DB::table('quotations')->where('quotations.id', $id)->first();
        if (!$quotation) {
            return response()->json(['error' => 'Quotation not found'], 404);
        }

        // rows of the edit form: ids end with 2, inputs can be changed
        $rows = $this->quotationRows($id, '', '2', [
            'readonly' => false,
            'keyup' => 'calculateTotal2()',
            'showSalary' => true,
            'salaryAttr' => 'disabled',
            'salaryClass' => '',
        ]);

        return response()->json(['result' => ['mainData' => $quotation, 'requestdata' => $rows]]);
    }

    public function update(Request $request)
    {
        if (!Auth::user()->can('Quotation-edit')) {
            abort(403);
        }

        $this->validate($request, [
            'hidden_id' => 'required',
            'date' => 'required|date',
            'fromdate' => 'required|date',
            'todate' => 'required|date',
        ]);

        $id = $request->input('hidden_id');

        // the old rows are deleted and saved again, so this must be one transaction
        $result = DB::transaction(function () use ($request, $id) {

            $quotation = Quotation::lockForUpdate()->findOrFail($id);

            if ($quotation->approve_status == 1) {
                return ['status' => 2, 'message' => 'An approved quotation can not be edited'];
            }

            $quotation->date = $request->input('date');
            $quotation->client_name = $request->input('clientname');
            $quotation->client_address = $request->input('address');
            $quotation->fromdate = $request->input('fromdate');
            $quotation->todate = $request->input('todate');
            $quotation->holidays = (int) $request->input('holidays');
            $quotation->special_holidays = (int) $request->input('specialholidays');
            $quotation->sscl_precentage = $request->input('sscl_precentage');
            $quotation->vat_precentage = $request->input('vat_precentage');
            $quotation->approve_status = '0';
            $quotation->approve_01 = '0';
            $quotation->approve_02 = '0';
            $quotation->approve_03 = '0';
            $quotation->update_by = Auth::id();
            $quotation->save();

            DB::table('quotationdetails')->where('quotation_id', $id)->delete();
            DB::table('quotation_ratedetails')->where('quotation_id', $id)->delete();
            DB::table('quotation_summarydetails')->where('quotation_id', $id)->delete();

            $this->saveRateTables($id, $request);
            $this->saveSummary($id, $request);

            return ['status' => 1, 'message' => 'Quotation is Successfully Updated'];
        });

        return response()->json($result);
    }

 
    public function delete(Request $request)
    {
        if (!Auth::user()->can('Quotation-delete')) {
            abort(403);
        }

        $id = $request->input('id');

        $result = DB::transaction(function () use ($id) {

            $quotation = Quotation::lockForUpdate()->findOrFail($id);

            if ($quotation->approve_status == 1) {
                return ['status' => 2, 'message' => 'An approved quotation can not be deleted'];
            }

            $quotation->status = '3';
            $quotation->update_by = Auth::id();
            $quotation->save();

            // the New Business Proposal can get a new quotation again
            $proposal = Newbusinessproposal::findOrFail($quotation->newbusiness_id);
            $proposal->quotation_issue_status = '0';
            $proposal->quotation_approvel_status = '0';
            $proposal->save();

            return ['status' => 1, 'success' => 'Quotation is successfully Deleted', 'message' => 'Quotation is successfully Deleted'];
        });

        return response()->json($result);
    }


    public function approvel_details(Request $request)
    {
        $id = $request->input('id');

        $quotation = DB::table('quotations')->where('quotations.id', $id)->first();
        if (!$quotation) {
            return response()->json(['error' => 'Quotation not found'], 404);
        }

        $rows = $this->quotationRows($id, 'app_', '', [
            'readonly' => true,
            'keyup' => '',
            'showSalary' => true,
            'salaryAttr' => 'readonly',
            'salaryClass' => '',
        ]);

        return response()->json(['result' => ['mainData' => $quotation, 'requestdata' => $rows]]);
    }

    public function view_details(Request $request)
    {
        $id = $request->input('id');

        $quotation = DB::table('quotations')
            ->leftJoin('users as user1', 'quotations.approve_01_by', '=', 'user1.id')
            ->leftJoin('users as user2', 'quotations.approve_02_by', '=', 'user2.id')
            ->leftJoin('users as user3', 'quotations.approve_03_by', '=', 'user3.id')
            ->leftJoin('employees as emp2', 'user1.emp_id', '=', 'emp2.id')
            ->leftJoin('employees as emp3', 'user2.emp_id', '=', 'emp3.id')
            ->leftJoin('employees as emp4', 'user3.emp_id', '=', 'emp4.id')
            ->leftJoin('job_titles as job_titles1', 'emp2.emp_job_code', '=', 'job_titles1.id')
            ->leftJoin('job_titles as job_titles2', 'emp3.emp_job_code', '=', 'job_titles2.id')
            ->leftJoin('job_titles as job_titles3', 'emp4.emp_job_code', '=', 'job_titles3.id')
            ->select(
                'quotations.*',
                'emp2.emp_name_with_initial AS first_app_emp',
                'emp3.emp_name_with_initial AS second_app_emp',
                'emp4.emp_name_with_initial AS third_app_emp',
                'job_titles1.title AS approveldesignation1',
                'job_titles2.title AS approveldesignation2',
                'job_titles3.title AS approveldesignation3'
            )
            ->where('quotations.id', $id)
            ->first();

        if (!$quotation) {
            return response()->json(['error' => 'Quotation not found'], 404);
        }

        // read only rows: ids start with view_
        $rows = $this->quotationRows($id, 'view_', '', [
            'readonly' => true,
            'keyup' => '',
            'showSalary' => true,
            'salaryAttr' => 'readonly',
            'salaryClass' => '',
        ]);

        return response()->json(['result' => ['mainData' => $quotation, 'requestdata' => $rows]]);
    }

    public function approve(Request $request)
    {

        $id = $request->input('id');
        $level = (int) $request->input('applevel');

        if (!in_array($level, [1, 2, 3])) {
            return response()->json(['status' => 2, 'message' => 'Invalid approval level']);
        }

        $result = DB::transaction(function () use ($id, $level) {

            $quotation = Quotation::lockForUpdate()->findOrFail($id);

            $allowed = false;
            if ($level == 1) {
                $allowed = ($quotation->approve_01 == 0);
            } elseif ($level == 2) {
                $allowed = ($quotation->approve_01 == 1 && $quotation->approve_02 == 0);
            } else {
                $allowed = ($quotation->approve_02 == 1 && $quotation->approve_03 == 0);
            }

            if (!$allowed || $quotation->approve_status == 1) {
                return ['status' => 2, 'message' => 'This approval level is not available for this quotation'];
            }

            $now = Carbon::now()->toDateTimeString();

            if ($level == 1) {
                $quotation->approve_01 = '1';
                $quotation->approve_01_time = $now;
                $quotation->approve_01_by = Auth::id();
                $quotation->save();
            } elseif ($level == 2) {
                $quotation->approve_02 = '1';
                $quotation->approve_02_time = $now;
                $quotation->approve_02_by = Auth::id();
                $quotation->save();
            } else {
                $quotation->approve_status = '1';
                $quotation->approve_03 = '1';
                $quotation->approve_03_time = $now;
                $quotation->approve_03_by = Auth::id();
                $quotation->save();

                $proposal = Newbusinessproposal::findOrFail($quotation->newbusiness_id);
                $proposal->quotation_approvel_status = '1';
                $proposal->save();
            }

            return ['status' => 1, 'success' => 'Quotation is successfully Approved', 'message' => 'Quotation is successfully Approved'];
        });

        return response()->json($result);
    }


    public function status($id, $statusid)
    {
        if (!Auth::user()->can('Quotation-status')) {
            abort(403);
        }

        $quotation = Quotation::findOrFail($id);
        $quotation->status = ($statusid == 1) ? '1' : '2';
        $quotation->update_by = Auth::id();
        $quotation->save();

        return redirect()->route('quotation');
    }

    public function getdocno(Request $request)
    {
        return response()->json(['result' => $this->nextDocumentNumber()]);
    }

   
    public function getnewbusinessdetails(Request $request)
    {
        $id = $request->input('id');

        // only a proposal that really can get a quotation
        $proposal = $this->availableProposals()->where('newbusinessproposals.id', $id)->first();
        if (!$proposal) {
            return response()->json(['error' => 'This New Business Proposal is not available'], 404);
        }

        $counts = DB::table('newbusinessproposaldetails')
            ->select('job_title_id', 'holiday_id', 'shift_id', 'count')
            ->where('newbusinessproposals_id', $id)
            ->whereIn('status', [1, 2])
            ->get();

        $rates = DB::table('newbusinessproposal_ratedetails')
            ->select('job_title_id', 'rate_type', 'value')
            ->where('newbusinessproposals_id', $id)
            ->get();

        // add form rows: shift rate is shown (read only), salary rate is hidden
        $rows = $this->buildRateRows($this->jobTitles(), $this->holidayTypes(), $rates, $counts, '', '', [
            'readonly' => true,
            'keyup' => '',
            'showSalary' => false,
            'salaryAttr' => 'disabled',
            'salaryClass' => ' salaryrate-input',
        ]);

        return response()->json([
            'result' => $rows,
            'vat_precentage' => $proposal->vat_precentage,
            'sscl_precentage' => $proposal->sscl_precentage,
            'clientname' => $proposal->client_name,
            'address' => $proposal->client_address,
            'fromdate' => $proposal->fromdate,
            'todate' => $proposal->todate,
            'holidays' => $proposal->holidays,
            'specialholidays' => $proposal->special_holidays,
        ]);
    }

  
    public function print(Request $request)
    {
        $content = $request->input('content');

        $pdf = PDF::loadHTML($content);
        $pdfContent = $pdf->output();

        return response()->json([
            'pdf' => base64_encode($pdfContent),
            'message' => 'PDF generated successfully',
        ]);
    }


    private function jobTitles()
    {
        return DB::table('job_titles')
            ->select('job_titles.*')
            ->where('job_titles.occupation_group_id', 100)
            ->get();
    }

    // holiday / day types (Holidays, Special Days, Normal Week Days, Saturdays, Sundays ...)
    private function holidayTypes()
    {
        return DB::table('holiday_types')
            ->select('holiday_types.*')
            ->whereBetween('id', [4, 9])
            ->get();
    }


    private function availableProposals()
    {
        return DB::table('newbusinessproposals')
            ->whereIn('newbusinessproposals.status', [1, 2])
            ->where('newbusinessproposals.approve_status', 1)
            ->where('newbusinessproposals.quotation_issue_status', 0);
    }

    private function nextDocumentNumber()
    {
        $next = (int) DB::table('quotations')->max('id') + 1;

        return date('dmY') . str_pad($next, 3, '0', STR_PAD_LEFT);
    }


    private function saveRateTables($quotationId, Request $request)
    {
        $userId = Auth::id();

        foreach ((array) $request->input('DetailsArrays', []) as $rows) {
            foreach ((array) $rows as $row) {
                $detail = new Quotationdetail();
                $detail->quotation_id = $quotationId;
                $detail->job_title_id = $row['jobtitle'];
                $detail->count = $row['value'];
                $detail->shift_id = $row['shift'];
                $detail->holiday_id = $row['holiday'];
                $detail->status = '1';
                $detail->create_by = $userId;
                $detail->update_by = '0';
                $detail->save();
            }
        }

        foreach ((array) $request->input('RateArrays', []) as $rows) {
            foreach ((array) $rows as $row) {
                $rate = new Quotation_ratedetail();
                $rate->quotation_id = $quotationId;
                $rate->job_title_id = $row['jobtitle'];
                $rate->rate_type = $row['rateType'];
                $rate->value = $row['value'];
                $rate->status = '1';
                $rate->create_by = $userId;
                $rate->update_by = '0';
                $rate->save();
            }
        }
    }

  
    private function saveSummary($quotationId, Request $request)
    {
        $summary = new Quotation_summarydetails();
        $summary->quotation_id = $quotationId;
        $summary->period_month_count = $request->input('monthrange');
        $summary->monthly_price = $request->input('monthlyprice');
        $summary->yearly_price = $request->input('yearlyprice');
        $summary->period_price = $request->input('periodprice');
        $summary->monthly_sscl_amount = $request->input('monthlysscl');
        $summary->yearly_sscl_amount = $request->input('yearlysscl');
        $summary->period_sscl_amount = $request->input('periodsscl');
        $summary->monthly_vat_amount = $request->input('monthlyvat');
        $summary->yearly_vat_amount = $request->input('yearlyvat');
        $summary->period_vat_amount = $request->input('periodvat');
        $summary->monthly_final_price = $request->input('monthlyfinalprice');
        $summary->yearly_final_price = $request->input('yearlyfinalprice');
        $summary->period_final_price = $request->input('periodfinalprice');
        $summary->status = '1';
        $summary->create_by = Auth::id();
        $summary->update_by = '0';
        $summary->save();
    }

   
    private function quotationRows($quotationId, $prefix, $suffix, array $options)
    {
        $counts = DB::table('quotationdetails')
            ->select('job_title_id', 'holiday_id', 'shift_id', 'count')
            ->where('quotation_id', $quotationId)
            ->whereIn('status', [1, 2])
            ->get();

        $rates = DB::table('quotation_ratedetails')
            ->select('job_title_id', 'rate_type', 'value')
            ->where('quotation_id', $quotationId)
            ->get();

        return $this->buildRateRows($this->jobTitles(), $this->holidayTypes(), $rates, $counts, $prefix, $suffix, $options);
    }

    
    private function buildRateRows($titles, $holidays, $rates, $counts, $prefix, $suffix, array $options)
    {
        // rateMap[job title][shiftrate | salaryrate] = value
        $rateMap = [];
        foreach ($rates as $rate) {
            $rateMap[$rate->job_title_id][$rate->rate_type] = $rate->value;
        }

        // countMap[job title][holiday][shift] = count
        $countMap = [];
        foreach ($counts as $row) {
            $countMap[$row->job_title_id][$row->holiday_id][$row->shift_id] = $row->count;
        }

        $readonly = $options['readonly'] ? ' readonly' : '';
        $keyup = ($options['keyup'] !== '') ? ' onkeyup="' . $options['keyup'] . '"' : '';

        $rateClass = $prefix . 'rate-input' . $suffix;
        $holidayClass = $prefix . 'holiday-input' . $suffix;

        $html = '';

        foreach ($titles as $title) {
            $titleId = $title->id;
            $titleName = e($title->title);

            $shiftRate = isset($rateMap[$titleId]['shiftrate']) ? $rateMap[$titleId]['shiftrate'] : '';
            $salaryRate = '';
            if ($options['showSalary'] && isset($rateMap[$titleId]['salaryrate'])) {
                $salaryRate = $rateMap[$titleId]['salaryrate'];
            }

            $html .= '<tr>';
            $html .= '<th>' . $titleName . '</th>';

            // shift rate cell
            $shiftId = $prefix . $titleId . '_shiftrate' . $suffix;
            $html .= '<td class="text-center"><input type="number" class="text-center ' . $rateClass . '"' . $keyup
                . ' ' . $prefix . 'rate_type' . $suffix . '="shiftrate"'
                . ' ' . $prefix . 'jobtitle_id' . $suffix . '="' . $titleId . '"'
                . ' style="width: 70px;border: none; background-color: transparent"'
                . ' id="' . $shiftId . '" name="' . $shiftId . '" value="' . e($shiftRate) . '"' . $readonly . '></td>';

            // salary rate cell
            $salaryId = $prefix . $titleId . '_salaryrate' . $suffix;
            $html .= '<td class="text-center"><input type="number" class="text-center ' . $rateClass . $options['salaryClass'] . '"' . $keyup
                . ' ' . $prefix . 'rate_type' . $suffix . '="salaryrate"'
                . ' ' . $prefix . 'jobtitle_id' . $suffix . '="' . $titleId . '"'
                . ' style="width: 70px;border: none; background-color: transparent"'
                . ' id="' . $salaryId . '" name="' . $salaryId . '" value="' . e($salaryRate) . '" ' . $options['salaryAttr'] . '></td>';

            // day (shift 2) and night (shift 3) cells of every holiday type
            foreach ($holidays as $holiday) {
                $holidayId = $holiday->id;
                $holidayName = e($holiday->name);

                $day = isset($countMap[$titleId][$holidayId][2]) ? $countMap[$titleId][$holidayId][2] : '';
                $night = isset($countMap[$titleId][$holidayId][3]) ? $countMap[$titleId][$holidayId][3] : '';

                $html .= $this->holidayCell($prefix, $suffix, $holidayClass, $keyup, $readonly, $titleId, $titleName, $holidayId, $holidayName, 2, 'day', $day);
                $html .= $this->holidayCell($prefix, $suffix, $holidayClass, $keyup, $readonly, $titleId, $titleName, $holidayId, $holidayName, 3, 'night', $night);
            }

            $html .= '</tr>';
        }

        return $html;
    }

    // one day / night input box
    private function holidayCell($prefix, $suffix, $class, $keyup, $readonly, $titleId, $titleName, $holidayId, $holidayName, $shiftId, $time, $value)
    {
        $id = $prefix . $titleName . $holidayName . '_' . $time . $suffix;

        return '<td class="text-center"><input type="number" class="text-center ' . $class . '"' . $keyup
            . ' ' . $prefix . 'jobtitle_id' . $suffix . '="' . $titleId . '"'
            . ' ' . $prefix . 'shift_id' . $suffix . '="' . $shiftId . '"'
            . ' ' . $prefix . 'holiday_id' . $suffix . '="' . $holidayId . '"'
            . ' ' . $prefix . 'data-holiday' . $suffix . '="' . $holidayName . '"'
            . ' ' . $prefix . 'data-time' . $suffix . '="' . $time . '"'
            . ' style="width: 55px; border: none; background-color: transparent"'
            . ' id="' . $id . '" name="' . $id . '" value="' . e($value) . '"' . $readonly . '></td>';
    }
}