<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Services\AgendaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function __construct(protected AgendaService $agendaService) {}

    public function index(Request $request): View
    {
        return view($this->agendaView($request, 'index'), [
            'agendas' => $this->agendaService->agendas($request->only(['search', 'status', 'from', 'to']), $request->user()),
        ]);
    }

    public function display(): View
    {
        return view('display.agendas', [
            'agendas' => $this->agendaService->publicAgendas(),
        ]);
    }

    public function show(Request $request, Agenda $agenda): View
    {
        $agenda->load([
            'leader',
            'request.applicant',
            'request.meetingType'
        ]);

        abort_if(
            $request->user()->can('agenda_requests.approval.view')
                && ! $request->user()->can('agendas.edit')
                && $agenda->leader_id !== $request->user()->id,
            403
        );

        return view($this->agendaView($request, 'show'), [
            'agenda' => $agenda,

            'locations' => $request->user()->can('agendas.edit')
                && $agenda->execution_status === 'terjadwal'
                ? $this->agendaService->locations()
                : collect(),
        ]);
    }

    public function history(Request $request): View
    {
        $filters = $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        return view('superadmin.agendas.history', [
            'riwayatList' => $this->agendaService->agendaHistory($request->user(), $filters['month'] ?? null),
        ]);
    }

    public function printHistory(Request $request): View
    {
        $filters = $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        return view('superadmin.agendas.print-history', [
            'riwayatList' => $this->agendaService->agendaReport($filters['month'] ?? null),
        ]);
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'location_id' => [
                'required',
                'integer',
                Rule::exists('locations', 'id')->where('is_active', true),
            ],

            'agenda_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i', 'after_or_equal:07:00', 'before_or_equal:20:00'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time', 'before_or_equal:20:00'],
        ]);

        $this->agendaService->updateAgenda(
            $agenda,
            $data,
            $request->user()
        );

        return back()->with('success', 'Agenda berhasil diperbarui.');
    }

    public function status(Request $request, Agenda $agenda): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:selesai,dibatalkan']]);
        $this->agendaService->setExecutionStatus($agenda, $data['status'], $request->user());

        return back()->with('success', 'Status agenda berhasil diperbarui.');
    }

    private function agendaView(Request $request, string $page): string
    {
        return $request->user()->can('agenda_requests.approval.view')
            && ! $request->user()->can('agendas.edit')
            ? "pimpinan.agendas.{$page}"
            : "staff.agendas.{$page}";
    }
}
