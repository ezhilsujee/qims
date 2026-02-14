<?php

namespace App\Exports;

use App\Models\Activity;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ActivitiesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Activity::with(['employees', 'contacts', 'company'])->get();
    }

   public function headings(): array
{
    return [
        'S.No',
        'Date',
        'Representative',
        'Client Type',
        'Project Type',
        'Client / Lead',
        'Contact Person',
        'HP No',
        'Name Card',
        'Mode Of Contact',
        'Purpose of Meeting',
        'Met At',
        'Referenced By',
        'Accompanied',
        'Location',
    ];
}

   public function map($item): array
{
    static $slno = 1;
// Met At
if ($item->meeting_area === 'others' && !empty($item->other_meeting_area)) {
    $meetingArea = 'Others (' . $item->other_meeting_area . ')';
} else {
    $areaMap = [
        'client_office' => 'Client Office',
        'project_site'  => 'Project Site',
        'coffee_shop'   => 'Coffee Shop',
    ];

    $meetingArea = $areaMap[$item->meeting_area] ?? '-';
}

    return [
        $slno++, // ✅ SL No

        $item->formatted_date ?? '-',

        $item->employees->username ?? '-',

        ucfirst($item->type ?? '-'),

        ucfirst(str_replace('_', ' ', $item->relatedto ?? '-')),

        // Client / Lead
        ($item->type === 'existing' || $item->type === 'general')
            ? ($item->company->name ?? '-')
            : ($item->lead_client ?? '-'),

        // Contact Person
        ($item->type === 'existing' || $item->type === 'general')
            ? ($item->contacts->contact_person ?? '-')
            : ($item->contact_person ?? '-'),

        // HP No
        ($item->type === 'existing' || $item->type === 'general')
            ? ($item->contacts->hp_no ?? '-')
            : ($item->phone ?? '-'),

        // ✅ Name Card (Have / Don’t Have)
        $item->namecard ? 'Have' : 'Don’t Have',

        // Mode of Contact
        ucfirst(str_replace('_', ' ', $item->modeofcontact ?? '-')),

        // Purpose of Meeting
        $item->purpose?? '-',

        // Met At
        $meetingArea,

        // Referenced By
        ($item->type === 'existing' || $item->type === 'general')
            ? ($item->contacts->reference ?? '-')
            : ($item->reference ?? '-'),

        // Accompanied
        $item->accompanied ?? '-',

        // Location
        $item->location ?? '-',
    ];
}

}