<?php

namespace App\Exports;

use App\Models\PeerRecord;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PeerRecordsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(
        private array $filters,
        private $user
    ) {}

    public function query()
    {
        return PeerRecord::with(['faculty', 'broadSubject', 'specificSubject', 'createdBy', 'updatedBy'])
            ->when($this->filters['year'] ?? null, fn($q) => $q->where('year', $this->filters['year']))
            ->when($this->filters['faculty_id'] ?? null, fn($q) => $q->where('faculty_id', $this->filters['faculty_id']))
            ->when($this->filters['peer_type'] ?? null, fn($q) => $q->where('peer_type', $this->filters['peer_type']))
            ->when($this->filters['broad_subject_id'] ?? null, fn($q) => $q->where('broad_subject_id', $this->filters['broad_subject_id']))
            ->when($this->filters['specific_subject_id'] ?? null, fn($q) => $q->where('specific_subject_id', $this->filters['specific_subject_id']))
            ->when($this->filters['status'] ?? null, fn($q) => $q->where('status', $this->filters['status']))
            ->when($this->filters['data_source'] ?? null, fn($q) => $q->where('data_source', $this->filters['data_source']))
            ->when(!$this->user->isAdmin(), fn($q) => $q->where('faculty_id', $this->user->faculty_id));
    }

    public function headings(): array
    {
        return [
            'Year', 'Faculty', 'Peer Type',
            'Title', 'First Name', 'Last Name', 'Full Name',
            'Job Title', 'Department', 'Institution',
            'Country', 'Territory', 'Email',
            'Broad Subject', 'Broad Subject Other', 'Specific Subject', 'Specific Subject Other', 'Phone',
            'Status', 'Notes', 'Revision Note',
            'Data Source', 'Created By', 'Created At', 'Updated By', 'Updated At',
        ];
    }

    public function map($record): array
    {
        return [
            $record->year,
            $record->faculty?->name,
            ucfirst($record->peer_type),
            $record->title,
            $record->first_name,
            $record->last_name,
            $record->full_name,
            $record->job_title,
            $record->department,
            $record->institution,
            $record->country,
            $record->territory,
            $record->email,
            $record->broadSubjectDisplay(''),
            $record->broad_subject_other,
            $record->specificSubjectDisplay(''),
            $record->specific_subject_other,
            $record->phone,
            ucfirst(str_replace('_', ' ', $record->status)),
            $record->notes,
            $record->revision_note,
            $record->dataSourceLabel(),
            $record->createdByDisplayName(),
            $record->created_at?->format('Y-m-d H:i:s'),
            $record->hasBeenUpdated() ? $record->updatedByDisplayName() : '',
            $record->hasBeenUpdated() ? $record->updated_at?->format('Y-m-d H:i:s') : '',
        ];
    }
}
