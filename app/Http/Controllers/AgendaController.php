<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Services\AgendaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function __construct(protected AgendaService $agendaService) {}

    public function index(Request $request): View
    {
        return view('agendas.index', [
            'agendas' => $this->agendaService->agendas($request->only(['search', 'status', 'from', 'to']), $request->user()),
        ]);
    }

    public function show(Agenda $agenda): View
    {
        $agenda->load(['leader', 'request.applicant', 'request.meetingType']);
        abort_if(auth()->user()->hasRole('pimpinan') && $agenda->leader_id !== auth()->id(), 403);

        return view('agendas.show', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'agenda_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);
        $this->agendaService->updateAgenda($agenda, $data, $request->user());

        return back()->with('success', 'Agenda berhasil diperbarui.');
    }

    public function status(Request $request, Agenda $agenda): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:selesai,dibatalkan']]);
        $this->agendaService->setExecutionStatus($agenda, $data['status'], $request->user());

        return back()->with('success', 'Status agenda berhasil diperbarui.');
    }
}
