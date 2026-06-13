<?php

namespace App\Http\Controllers;

use App\Models\OrganizationMaster;
use App\Models\ShiftMaster;
use App\Http\Controllers\Concerns\InteractsWithQcSession;
use App\Support\ErpData;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class QcTestController extends Controller
{
    use InteractsWithQcSession;

    public function index(Request $request)
    {
        return view('qc.index', $this->buildQcData($request->query('tab', 'lab-register')));
    }

    public function view(Request $request)
    {
        $data = $this->buildQcData($request->query('tab', 'lab-register'));
        $data['focusId'] = (int) $request->query('focus_id', 0);

        return view('qc.view', $data);
    }

    public function print(Request $request)
    {
        $data = $this->buildQcData('coa');
        $data['focusId'] = (int) $request->query('focus_id', 0);

        return view('qc.print', $data);
    }

    private function buildQcData(string $activeTab): array
    {
        ErpData::seedSessionData();

        $validTabs = ['raw-materials', 'lab-register', 'kiln-lab', 'coa', 'lotwise-certificate'];
        if (!in_array($activeTab, $validTabs, true)) {
            $activeTab = 'raw-materials';
        }

        $rawMaterialTestRows = \App\Models\QcRawMaterialTest::with('moistures')->orderByDesc('id')->get();
        $role = strtoupper(session('active_role', ''));
        $username = trim(session('user_name', ''));
        if (str_contains($role, 'CHEMIST') && !empty($username)) {
            $rawMaterialTestRows = $rawMaterialTestRows->filter(function ($row) use ($username) {
                return stripos($row->chemist_name ?? '', $username) !== false;
            })->values();
        }
        $labRows = $this->rowsFromModel(\App\Models\QcQualityTest::class, 'qc_tests')->sortByDesc('id')->values();
        $labTestRows = $this->rowsFromModel(\App\Models\KlLabTest::class, 'kiln_lab_tests')->sortByDesc('id')->values();
        $coaRows = $this->rowsFromModel(\App\Models\QcCertificateAnalysis::class, 'qc_coa_entries')->sortByDesc('id')->values();
        $lotwiseRows = $this->rowsFromModel(\App\Models\QcLotwiseCertificate::class, 'qc_lotwise_certificates')->sortByDesc('id')->values();
        $availableLots = $this->rawMaterialLots();
        $feedRows = $this->rowsFromModel(\App\Models\KlFeed::class, 'kiln_feed_rows')->sortByDesc('id')->values();

        $shifts = ShiftMaster::orderBy('shift_name', 'asc')->get();
        $shiftOptions = $shifts->isNotEmpty()
            ? $shifts->pluck('shift_name')->values()
            : collect(['A', 'B', 'C']);

        $totals = [
            'lab_rows' => $labRows->count(),
            'kiln_lab_rows' => $labTestRows->count(),
            'coa_rows' => $coaRows->count(),
            'lotwise_rows' => $lotwiseRows->count(),
            'approved_count' => $labRows->where('status', 'APPROVED')->count(),
            'avg_ctc' => round($this->average($labRows, 'ctc'), 2),
            'avg_ad' => round($this->average($labRows, 'mbd'), 2),
            'avg_moisture' => round($this->average($labRows, 'moisture_pct'), 2),
        ];

        $companyProfile = [
            'logo' => asset('images/image.png'),
            'name' => 'Austro Carbon Private Limited',
            'website' => 'www.austrocarbon.net',
            'contact_details' => 'Phone: +91 461 2276200, Web: www.austrocarbon.net',
        ];

        return [
            'activeTab' => $activeTab,
            'rawMaterialTestRows' => $rawMaterialTestRows,
            'labRows' => $labRows,
            'labTestRows' => $labTestRows,
            'feedRows' => $feedRows,
            'feedRowsJson' => $feedRows->values()->all(),
            'shifts' => $shifts,
            'shiftOptions' => $shiftOptions,
            'coaRows' => $coaRows,
            'lotwiseRows' => $lotwiseRows,
            'availableLots' => $availableLots,
            'totals' => $totals,
            'today' => now()->format('Y-m-d'),
            'selectedDate' => now()->format('Y-m-d'),
            'canEnterDischargeQuality' => true,
            'companyProfile' => $companyProfile,
        ];
    }



    private function average(Collection $rows, string $key): float
    {
        $values = $rows->pluck($key)->filter(fn($value) => $value !== null && $value !== '');

        return $values->isEmpty() ? 0 : (float) $values->average();
    }

    private function normalizeMbd(float $value): float
    {
        return $value > 10 ? round($value / 100, 3) : round($value, 3);
    }
}
