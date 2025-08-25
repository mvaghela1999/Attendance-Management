<?php

namespace App\Livewire;

use App\Exports\LiveExcel;
use App\Models\BusinessMetric;
use App\Models\Employee;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class LiveBussines extends Component
{
    use WithPagination;
    public $selectedEmployee = 'all';
    public $date;
    public $amount;

    public $employees = [];
    public $todayOverallTotal = 0;
    public $currentMonthTotal = 0;

    public $showConfirmModal = false;
    public $errorMessage;
    protected $paginationTheme = 'tailwind';


    public $showEditModal = false;
    public $editBusinessId;
    public $editEmployeeId;
    public $editDate;
    public $editAmount;


    public $excelDateHeaderColor = 'FFFFFF00';
    public $excelHeaderBgColor = 'FF000080';
    public $excelDataRowBgColor = 'FFFFFFFF';
    public $excelBusinessAmountBgColor = 'FF92D050';
    public $excelTotalRowBgColor = 'FF99CCFF';
    public $excelGrandTotalBgColor = 'FF0000FF';


    public $frontendDateHeaderColor;
    public $frontendHeaderBgColor;
    public $frontendDataRowBgColor;
    public $frontendBusinessAmountBgColor;
    public $frontendTotalRowBgColor;
    public $frontendGrandTotalBgColor;
    public $useExcelColors = false;


    public function mount()
    {
        $this->date = now()->toDateString();
        $this->employees = Employee::with('user')->get();

        foreach ($this->employees as $emp) {
            $metricsToday = $emp->business()
                ->whereDate('created_at', $this->date)
                ->get();
            $emp->setRelation('business', $metricsToday);
        }

        $this->todayOverallTotal = $this->getTodayOverallTotalProperty();
        $this->currentMonthTotal = $this->getCurrentMonthTotalProperty();
        $this->loadEmployeeData();

        $this->dispatch('load-colors-from-local-storage');
    }

     public function toggleExcelColors()
    {
        $this->useExcelColors = !$this->useExcelColors;
    }


    private function formatColorForFrontend(string $argbHex): string
    {
        if (strlen($argbHex) === 8 && strtoupper(substr($argbHex, 0, 2)) === 'FF') {
            return '#' . substr($argbHex, 2);
        }
        if (strlen($argbHex) === 7 && substr($argbHex, 0, 1) === '#') {
            return $argbHex;
        }
        if (strlen($argbHex) === 6) {
            return '#' . $argbHex;
        }
        return '#FFFFFF';
    }

    private function formatColorForExcel(string $colorHex): string
    {
        $colorHex = ltrim($colorHex, '#');
        if (strlen($colorHex) === 6) {
            return 'FF' . strtoupper($colorHex);
        } elseif (strlen($colorHex) === 8) {
            return strtoupper($colorHex);
        }
        return 'FFFFFFFF';
    }


    #[On('set-excel-color')]
    public function setExcelColor($propertyName, $value)
    {
        if (property_exists($this, $propertyName)) {
            $this->{$propertyName} = $value;
        }
    }

    public function loadEmployeeData()
    {
        $this->employees = Employee::with('user')->get();
        foreach ($this->employees as $emp) {
            $metricsToday = $emp->business()
                ->whereDate('created_at', $this->date)
                ->get();
            $emp->setRelation('business', $metricsToday);
        }
    }


    public function updatedFrontendDateHeaderColor($value)
    {
        $this->excelDateHeaderColor = $this->formatColorForExcel($value);
        $this->dispatch('save-color-to-local-storage', 'excelDateHeaderColor', $this->excelDateHeaderColor);
    }

    public function updatedFrontendHeaderBgColor($value)
    {
        $this->excelHeaderBgColor = $this->formatColorForExcel($value);
        $this->dispatch('save-color-to-local-storage', 'excelHeaderBgColor', $this->excelHeaderBgColor);
    }

    public function updatedFrontendDataRowBgColor($value)
    {
        $this->excelDataRowBgColor = $this->formatColorForExcel($value);
        $this->dispatch('save-color-to-local-storage', 'excelDataRowBgColor', $this->excelDataRowBgColor);
    }

    public function updatedFrontendBusinessAmountBgColor($value)
    {
        $this->excelBusinessAmountBgColor = $this->formatColorForExcel($value);
        $this->dispatch('save-color-to-local-storage', 'excelBusinessAmountBgColor', $this->excelBusinessAmountBgColor);
    }

    public function updatedFrontendTotalRowBgColor($value)
    {
        $this->excelTotalRowBgColor = $this->formatColorForExcel($value);
        $this->dispatch('save-color-to-local-storage', 'excelTotalRowBgColor', $this->excelTotalRowBgColor);
    }

    public function updatedFrontendGrandTotalBgColor($value)
    {
        $this->excelGrandTotalBgColor = $this->formatColorForExcel($value);
        $this->dispatch('save-color-to-local-storage', 'excelGrandTotalBgColor', $this->excelGrandTotalBgColor);
    }


    public function confirmAddBusiness()
    {
        $this->validate([
            'selectedEmployee' => 'required|not_in:all',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date'
        ]);

        $this->errorMessage = null;
        $this->showConfirmModal = true;
    }

    public function addBusinessConfirmed()
    {
        BusinessMetric::create([
            'employee_id' => $this->selectedEmployee,
            'today_business' => $this->amount,
            'current_business' => $this->amount,
            'goal_business' => 0,
            'created_at' => $this->date
        ]);

        $this->reset(['amount', 'showConfirmModal', 'errorMessage']);
        session()->flash('success', '✅ Business data added successfully.');

        $this->todayOverallTotal = $this->getTodayOverallTotalProperty();
        $this->currentMonthTotal = $this->getCurrentMonthTotalProperty();
        $this->resetPage();

        $this->loadEmployeeData();
        
        $this->dispatch('refresh-records-table');
    }

    public function openEditModal($id)
    {
        $this->loadEmployeeData();

        $businessMetric = BusinessMetric::findOrFail($id);
        $this->editBusinessId = $businessMetric->id;
        $this->editEmployeeId = $businessMetric->employee_id;
        $this->editDate = Carbon::parse($businessMetric->created_at)->toDateString();
        $this->editAmount = $businessMetric->today_business;
        $this->showEditModal = true;
    }

    public function updateBusiness()
    {
        $this->validate([
            'editEmployeeId' => 'required|not_in:all',
            'editAmount' => 'required|numeric|min:1',
            'editDate' => 'required|date'
        ]);

        $businessMetric = BusinessMetric::findOrFail($this->editBusinessId);
        $businessMetric->update([
            'employee_id' => $this->editEmployeeId,
            'today_business' => $this->editAmount,
            'current_business' => $this->editAmount,
            'created_at' => $this->editDate,
        ]);

        $this->loadEmployeeData();

        $this->closeEditModal();
        session()->flash('success', '✅ Business data updated successfully.');

        $this->todayOverallTotal = $this->getTodayOverallTotalProperty();
        $this->currentMonthTotal = $this->getCurrentMonthTotalProperty();
        $this->resetPage();
        
        $this->dispatch('refresh-records-table');
    }

    public function closeEditModal()
    {
        // Cancel पर क्लिक करने के बाद employees की list को re-load करें
        $this->loadEmployeeData();

        $this->reset(['showEditModal', 'editBusinessId', 'editEmployeeId', 'editDate', 'editAmount']);
    }

    public function getTodayOverallTotalProperty()
    {
        return BusinessMetric::whereDate('created_at', Carbon::today()->toDateString())->sum('today_business');
    }

    public function getCurrentMonthTotalProperty()
    {
        return BusinessMetric::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->sum('today_business');
    }

    public function getFilteredRecordsProperty()
    {
        $query = BusinessMetric::with('employee.user')
            ->whereDate('created_at', $this->date);

        if ($this->selectedEmployee !== 'all') {
            $query->where('employee_id', $this->selectedEmployee);
        }

        return $query->orderBy('updated_at', 'desc')->paginate(6);
    }

    public function updatedSelectedEmployee()
    {
        $this->resetPage();
        $this->loadEmployeeData();
    }

    public function updatedDate()
    {
        $this->resetPage();
        $this->loadEmployeeData();
    }

    public function exportExcel()
    {
        $fileName = 'business_data_' . Carbon::parse($this->date)->format('Ymd') . '.xlsx';
        return Excel::download(
            new LiveExcel(
                $this->date,
                $this->excelDateHeaderColor,
                $this->excelHeaderBgColor,
                $this->excelDataRowBgColor,
                $this->excelBusinessAmountBgColor,
                $this->excelTotalRowBgColor,
                $this->excelGrandTotalBgColor
            ),
            $fileName
        );
    }

    public function render()
    {
        $this->todayOverallTotal = $this->getTodayOverallTotalProperty();
        $this->currentMonthTotal = $this->getCurrentMonthTotalProperty();

        $this->frontendDateHeaderColor = $this->formatColorForFrontend($this->excelDateHeaderColor);
        $this->frontendHeaderBgColor = $this->formatColorForFrontend($this->excelHeaderBgColor);
        $this->frontendDataRowBgColor = $this->formatColorForFrontend($this->excelDataRowBgColor);
        $this->frontendBusinessAmountBgColor = $this->formatColorForFrontend($this->excelBusinessAmountBgColor);
        $this->frontendTotalRowBgColor = $this->formatColorForFrontend($this->excelTotalRowBgColor);
        $this->frontendGrandTotalBgColor = $this->formatColorForFrontend($this->excelGrandTotalBgColor);

        return view('livewire.live-bussines', [
            'filteredRecords' => $this->getFilteredRecordsProperty(),
        ]);
    }
}
