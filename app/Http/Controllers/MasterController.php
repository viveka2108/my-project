<?php

namespace App\Http\Controllers;

use App\Models\CountryMaster;
use App\Models\CurrencyMaster;
use App\Models\CustomerMaster;
use App\Models\EmployeeMaster;
use App\Models\GradeMaster;
use App\Models\KilnMaster;
use App\Models\NotificationMaster;
use App\Models\OrganizationMaster;
use App\Models\ShiftMaster;
use App\Models\SupplierMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MasterController extends Controller
{
    public function index()
    {
        return redirect()->route('masters.view', 'shift');
    }

    public function view(string $master)
    {
        $config = $this->getMasterConfig($master);
        /** @var class-string<Model> $modelClass */
        $modelClass = $config['model'];
        $records = $modelClass::latest()->get();

        return view('masters.view', [
            'masterKey' => $master,
            'masterConfig' => $config,
            'records' => $records,
        ]);
    }

    public function create(string $master)
    {
        return view('masters.add', [
            'masterKey' => $master,
            'masterConfig' => $this->getMasterConfig($master),
            'record' => null,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request, string $master)
    {
        $config = $this->getMasterConfig($master);
        $validated = $this->validateMaster($request, $config);
        $validated = $this->preparePayload($request, $config, $validated);

        /** @var class-string<Model> $modelClass */
        $modelClass = $config['model'];
        $modelClass::create($validated);

        return redirect()
            ->route('masters.view', $master)
            ->with('success', $config['messages']['store'] ?? ($config['name'] . ' record created successfully.'));
    }

    public function edit(string $master, int $id)
    {
        $config = $this->getMasterConfig($master);
        /** @var class-string<Model> $modelClass */
        $modelClass = $config['model'];
        $record = $modelClass::findOrFail($id);

        return view('masters.add', [
            'masterKey' => $master,
            'masterConfig' => $config,
            'record' => $record,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, string $master, int $id)
    {
        $config = $this->getMasterConfig($master);
        /** @var class-string<Model> $modelClass */
        $modelClass = $config['model'];
        $record = $modelClass::findOrFail($id);

        $validated = $this->validateMaster($request, $config, true);
        $validated = $this->preparePayload($request, $config, $validated, $record);

        $record->update($validated);

        return redirect()
            ->route('masters.view', $master)
            ->with('success', $config['messages']['update'] ?? ($config['name'] . ' record updated successfully.'));
    }

    public function destroy(string $master, int $id)
    {
        $config = $this->getMasterConfig($master);
        /** @var class-string<Model> $modelClass */
        $modelClass = $config['model'];
        $record = $modelClass::findOrFail($id);
        $record->delete();

        return redirect()
            ->route('masters.view', $master)
            ->with('success', $config['name'] . ' record deleted successfully.');
    }

    private function validateMaster(Request $request, array $config, bool $isEdit = false): array
    {
        $rules = [];
        foreach ($config['fields'] as $field) {
            $rules[$field['name']] = $field['rules'] ?? ($isEdit ? 'nullable' : 'required');
        }

        return Validator::make($request->all(), $rules)->validate();
    }

    private function preparePayload(Request $request, array $config, array $validated, ?Model $record = null): array
    {
        foreach ($config['fields'] as $field) {
            if (($field['type'] ?? 'text') === 'file') {
                if ($request->hasFile($field['name'])) {
                    $validated[$field['name']] = $request->file($field['name'])->store('masters', 'public');
                } elseif ($record) {
                    unset($validated[$field['name']]);
                }
            }

            if (($field['type'] ?? 'text') === 'checkbox') {
                $validated[$field['name']] = $request->boolean($field['name']);
            }
        }

        if (($config['sync_is_active'] ?? false) && array_key_exists('status', $validated)) {
            $validated['is_active'] = $validated['status'] === 'Active';
        }

        return $validated;
    }

    private function getMasterConfig(string $master): array
    {
        $configs = $this->masterConfigs();
        abort_unless(isset($configs[$master]), 404);

        return $configs[$master];
    }

    private function masterConfigs(): array
    {
        return [

            'shift' => [
                'name' => 'Shift Master',
                'tag' => 'Work Schedules',
                'icon' => 'fa-clock',
                'color' => '#f3e8ff',
                'icolor' => '#7c3aed',
                'model' => ShiftMaster::class,
                'fields' => [
                    ['name' => 'shift_name', 'label' => 'Shift Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'start_time', 'label' => 'Start Time', 'type' => 'time', 'rules' => 'required'],
                    ['name' => 'end_time', 'label' => 'End Time', 'type' => 'time', 'rules' => 'required'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Active', 'Inactive'], 'rules' => 'required|in:Active,Inactive'],
                ],
                'table_columns' => ['shift_name', 'start_time', 'end_time', 'status'],
            ],
            // 'employee' => [
            //     'name' => 'Employee Master',
            //     'tag' => 'HR & Roles',
            //     'icon' => 'fa-id-badge',
            //     'color' => '#fce7f3',
            //     'icolor' => '#9d174d',
            //     'model' => EmployeeMaster::class,
            //     'fields' => [
            //         ['name' => 'employee_name', 'label' => 'Employee Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
            //         ['name' => 'department', 'label' => 'Department', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            //         ['name' => 'payroll_role', 'label' => 'Payroll Role', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            //         ['name' => 'contact', 'label' => 'Contact', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
            //     ],
            //     'table_columns' => ['employee_name', 'department', 'payroll_role', 'contact'],
            // ],
            'supplier' => [
                'name' => 'Supplier Master',
                'tag' => 'Vendor Setup',
                'icon' => 'fa-truck-field',
                'color' => '#dcfce7',
                'icolor' => '#16a34a',
                'model' => SupplierMaster::class,
                'fields' => [
                    ['name' => 'supplier_name', 'label' => 'Supplier Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'mobile', 'label' => 'Mobile', 'type' => 'text', 'rules' => 'nullable|string|max:20'],
                    ['name' => 'location', 'label' => 'Location', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'transporter', 'label' => 'Transporter', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Active', 'Inactive'], 'rules' => 'required|in:Active,Inactive'],
                ],
                'table_columns' => ['supplier_name', 'mobile', 'location', 'transporter', 'status'],
            ],
            'currency' => [
                'name' => 'Currency Master',
                'tag' => 'Exchange & Rates',
                'icon' => 'fa-coins',
                'color' => '#fef3c7',
                'icolor' => '#d97706',
                'model' => CurrencyMaster::class,
                'fields' => [
                    ['name' => 'currency_name', 'label' => 'Currency Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'currency_code', 'label' => 'Currency Code', 'type' => 'text', 'rules' => 'required|string|max:10'],
                    ['name' => 'symbol', 'label' => 'Symbol', 'type' => 'text', 'rules' => 'nullable|string|max:10'],
                    ['name' => 'exchange_rate', 'label' => 'Exchange Rate (vs INR)', 'type' => 'number', 'rules' => 'required|numeric|min:0'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Active', 'Inactive'], 'rules' => 'required|in:Active,Inactive'],
                ],
                'table_columns' => ['currency_name', 'currency_code', 'symbol', 'exchange_rate', 'status'],
                'sync_is_active' => true,
            ],
            'country' => [
                'name' => 'Country Master',
                'tag' => 'Countries & Regions',
                'icon' => 'fa-earth-americas',
                'color' => '#e0f2fe',
                'icolor' => '#0369a1',
                'model' => CountryMaster::class,
                'fields' => [
                    ['name' => 'country_name', 'label' => 'Country Name', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'country_code', 'label' => 'Country Code', 'type' => 'text', 'rules' => 'nullable|string|max:10'],
                    ['name' => 'region', 'label' => 'Region', 'type' => 'text', 'rules' => 'nullable|string|max:255'],

                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Active', 'Inactive'], 'rules' => 'required|in:Active,Inactive'],
                ],
                'table_columns' => ['country_name', 'country_code', 'region', 'status'],
                'sync_is_active' => true,
            ],


            // ── GRADE MASTER ──────────────────────────────────────
            'grade' => [
                'name' => 'Grade Master',
                'tag' => 'Product Grades',
                'icon' => 'fa-layer-group',
                'color' => '#f0fdf4',
                'icolor' => '#15803d',
                'model' => GradeMaster::class,
                'fields' => [
                    ['name' => 'grade_value', 'label' => 'Grade Value', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Active', 'Inactive'], 'rules' => 'required|in:Active,Inactive'],
                ],
                'table_columns' => ['grade_value', 'status'],
                'messages' => [
                    'store' => 'Grade updated successfully.',
                    'update' => 'Grade updated successfully.',
                ],
            ],
        ];
    }
}
