<?php

namespace App\Modules\Clients\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Http\Requests\StoreMeetingRequest;
use App\Modules\Clients\Http\Requests\UpdateMeetingRequest;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\Meeting;
use Illuminate\Http\RedirectResponse;

/**
 * Meeting klien (tab Meeting di workspace, prd.md M5-02).
 */
class MeetingController extends Controller
{
    public function store(Client $client, StoreMeetingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()?->id;

        $client->meetings()->create($data);

        session()->flash('success', 'Meeting berhasil ditambahkan.');

        return redirect()->back();
    }

    public function update(Meeting $meeting, UpdateMeetingRequest $request): RedirectResponse
    {
        $meeting->update($request->validated());

        session()->flash('success', 'Meeting berhasil diperbarui.');

        return redirect()->back();
    }

    public function destroy(Meeting $meeting): RedirectResponse
    {
        $this->authorize('clients.manage');

        $meeting->delete();

        session()->flash('success', 'Meeting berhasil dihapus.');

        return redirect()->back();
    }
}
