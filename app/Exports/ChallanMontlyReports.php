<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use App\Models\Challan;
use App\Models\Party;
use App\Support\ThemePalette;
use Illuminate\Contracts\View\View;

class ChallanMontlyReports implements Fromview, WithTitle
{
    protected $fromDate;
    protected $toDate ;
    protected array $themePalette;

    public function __construct($fromDate, $toDate, ?string $theme = null, array $custom = [])
    {
         $this->fromDate = $fromDate;
         $this->toDate = $toDate;
         $this->themePalette = ThemePalette::for($theme, $custom);
        
    }

    public function view(): View
    {
       $Challans = Challan::with('items')
            ->whereBetween('date', [$this->fromDate, $this->toDate])
            ->orderBy('date', 'asc')
            ->get();

        foreach ($Challans as $challan) {
            if (empty($challan->gst_no)) {
                $challan->gst_no = Party::where('name', $challan->party)->value('gst_no');
            }
        }

        return view('challan_monthly_report', [
            'Challans' => $Challans,
            'fromDate' => $this->fromDate,
            'toDate' => $this->toDate,
            'themePalette' => $this->themePalette,
        ]);
    }
            
        
    

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
    }

    public function title(): string
    {
        return 'challan_Monthly_report';
    }
}
