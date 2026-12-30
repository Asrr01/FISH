<?php

namespace App\Filament\Resources\MaintenanceLogs\Pages;

use App\Filament\Resources\MaintenanceLogs\MaintenanceLogResource;
use App\Models\MaintenanceLog;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMaintenanceLogs extends ListRecords
{
    protected static string $resource = MaintenanceLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Export CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(function () {
                    $logs = MaintenanceLog::with(['device', 'technician', 'ticket'])
                        ->latest('created_at')
                        ->get();

                    return response()->streamDownload(function () use ($logs): void {
                        $out = fopen('php://output', 'w');
                        if ($out === false) {
                            return;
                        }
                        fwrite($out, "\xEF\xBB\xBF");
                        fputcsv($out, [
                            'Log Number', 'Workstation', 'Ticket', 'Technician',
                            'Status', 'Action Taken', 'Parts Replaced',
                            'Resolution Notes', 'Closed At', 'Created At',
                        ]);

                        foreach ($logs as $log) {
                            fputcsv($out, [
                                $log->log_number,
                                $log->device?->asset_tag ?? '',
                                $log->ticket?->tracking_code ?? '',
                                $log->technician?->full_name ?? '',
                                $log->status,
                                $log->action_taken ?? '',
                                $log->parts_replaced ?? '',
                                $log->resolution_notes ?? '',
                                $log->closed_at?->toDateTimeString() ?? '',
                                $log->created_at?->toDateTimeString() ?? '',
                            ]);
                        }

                        fclose($out);
                    }, 'fish-maintenance-logs-'.now()->format('Y-m-d').'.csv', [
                        'Content-Type' => 'text/csv',
                    ]);
                }),
            CreateAction::make(),
        ];
    }
}
