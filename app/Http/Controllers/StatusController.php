<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function updateStatus(Invoice $invoice, Request $request)
{
    // $this->authorize('manage-invoice');

    $request->validate([
        'status' => 'required|exists:statuses,name',
    ]);

    $statusName = $request->status;

    // Prevent updating if already that status
    if ($invoice->status->name === $statusName) {
        return response()->json([
            'message' => "Invoice is already {$statusName}"
        ], 422);
    }

    $statusId = Status::where('name', $statusName)->value('id');

    $invoice->update([
        'status_id' => $statusId
    ]);

    return response()->json([
        'message' => "Invoice marked as {$statusName}",
        'invoice' => $invoice->load('status')
    ]);
    }

}
