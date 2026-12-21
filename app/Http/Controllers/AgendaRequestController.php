<?php

namespace App\Http\Controllers;

use App\Models\AgendaRequest;
use App\Services\AgendaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AgendaRequestController extends Controller
{
    public function __construct(protected AgendaService $agendaService) {}


    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status']);

        if ($request->routeIs('agenda-requests.inbox')) {
            $request->validate([
                'month' => ['nullable', 'date_format:Y-m'],
            ]);

            $filters['month'] = $request->query('month');
        }

        return view($this->indexView($request), [
            'requests' => $this->agendaService->requests(
                $filters,
                $request->user()
            ),
            'isInbox' => $request->routeIs('agenda-requests.inbox'),
        ]);
    }



    public function printInbox(Request $request): View
    {
        $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        return view('staff.agenda-request.print', [
            'requests' => $this->agendaService->inboxReport(
                $request->only(['search', 'status', 'month'])
            ),
        ]);
    }


    public function create(): View
    {
        return view('pemohon.agenda-request.form', $this->formData());
    }

    public function show(Request $request, AgendaRequest $agendaRequest): View
    {
        $view = ($request->user()->hasRole('superadmin') && $request->routeIs('agenda-requests.show'))
            || ($request->user()->can('agenda_requests.own.view')
                && ! $request->user()->can('agenda_requests.inbox.view')
                && ! $request->user()->can('agenda_requests.approval.view'))
            ? 'pemohon.agenda-request.show'
            : 'staff.agenda-request.show';

        $detail = $this->agendaService->requestDetail(
            $agendaRequest,
            $request->user()
        );

        return view($view, [
            'agendaRequest' => $detail,
            'locations' => $view === 'staff.agenda-request.show'
                && $request->routeIs('agenda-requests.inbox.show')
                && $detail->status === 'menunggu_verifikasi_staff'
                ? $this->agendaService->locations()
                : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->agendaService->createRequest($request->user(), $this->validated($request));

        return redirect()->route('agenda-requests.index')->with('success', 'Permohonan agenda berhasil diajukan.');
    }

    public function edit(AgendaRequest $agendaRequest): View
    {
        $agendaRequest = $this->agendaService->requestDetail($agendaRequest, auth()->user());

        return view('pemohon.agenda-request.form', $this->formData($agendaRequest));
    }

    public function update(Request $request, AgendaRequest $agendaRequest): RedirectResponse
    {
        $this->agendaService->updateRequest($agendaRequest, $request->user(), $this->validated($request));

        return redirect()->route('agenda-requests.index')->with('success', 'Permohonan agenda berhasil diperbarui.');
    }

    public function destroy(Request $request, AgendaRequest $agendaRequest): RedirectResponse
    {
        $this->agendaService->deleteRequest($agendaRequest, $request->user());

        return redirect()->route('agenda-requests.index')->with('success', 'Permohonan agenda berhasil dihapus.');
    }

    public function forward(Request $request, AgendaRequest $agendaRequest): RedirectResponse
    {
        $data = $request->validate([
            'location_id' => [
                'required',
                'integer',
                Rule::exists('locations', 'id')->where('is_active', true),
            ],
        ]);

        $this->agendaService->forward(
            $agendaRequest,
            $request->user(),
            (int) $data['location_id']
        );

        return back()->with('success', 'Permohonan diteruskan kepada pimpinan.');
    }

    public function rejectStaff(Request $request, AgendaRequest $agendaRequest): RedirectResponse
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:2000']]);
        $this->agendaService->reject($agendaRequest, $request->user(), $data['rejection_reason'], 'menunggu_verifikasi_staff');

        return back()->with('success', 'Permohonan ditolak.');
    }

    public function approve(Request $request, AgendaRequest $agendaRequest): RedirectResponse
    {
        $this->agendaService->approve($agendaRequest, $request->user());

        return redirect()->route('agendas.index')->with('success', 'Permohonan disetujui dan agenda dibuat.');
    }

    public function rejectLeader(Request $request, AgendaRequest $agendaRequest): RedirectResponse
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:2000']]);
        $this->agendaService->reject($agendaRequest, $request->user(), $data['rejection_reason'], 'menunggu_persetujuan_pimpinan');

        return back()->with('success', 'Permohonan ditolak.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'phone' => ['required', 'string', 'regex:/^08[0-9]{8,11}$/'],
            'institution' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'meeting_type_id' => ['required', 'exists:meeting_types,id'],
            'location_id' => ['prohibited'],
            'location' => ['prohibited'],
            'leader_id' => ['required', Rule::exists('master_pimpinans', 'user_id')],
            'description' => ['nullable', 'string', 'max:5000'],
            'purpose' => ['required', 'string', 'max:5000'],
            'agenda_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i', 'after_or_equal:07:00', 'before_or_equal:20:00'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time', 'before_or_equal:20:00'],
        ]);
    }

    private function formData(?AgendaRequest $agendaRequest = null): array
    {
        return [
            'agendaRequest' => $agendaRequest,
            'leaders' => $this->agendaService->leaders(),
            'meetingTypes' => $this->agendaService->meetingTypes(),
        ];
    }

    private function indexView(Request $request): string
    {
        if ($request->routeIs('agenda-requests.inbox')) {
            return 'staff.agenda-request.index';
        }
        if (
            $request->user()->hasRole('superadmin')
            || ($request->user()->can('agenda_requests.own.view')
                && ! $request->user()->can('agenda_requests.inbox.view')
                && ! $request->user()->can('agenda_requests.approval.view'))
        ) {
            return 'pemohon.agenda-request.index';
        }

        return $request->routeIs('agenda-requests.inbox')
            ? 'staff.agenda-request.index'
            : 'pimpinan.agenda-request.index';
    }
}
