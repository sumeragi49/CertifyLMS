<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\MeetingPack;
use App\Models\Payment;
use App\UseCases\MeetingTransaction\CreateAction;
use App\UseCases\MeetingTransaction\IndexAction;
use App\UseCases\MeetingTransaction\RecordTransactionAction;
use App\UseCases\MeetingTransaction\StoreAction;
use App\UseCases\MeetingTransaction\SuccessAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class MeetingTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, IndexAction $action): View
    {
        $this->authorize('viewAny', Payment::class);

        $result = $action($request->user());

        return view('meeting-quota.checkout-select', [
            'plans' => $result['plans'],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, CreateAction $action): RedirectResponse
    {
        $user = $request->user();

        $plan = MeetingPack::findOrFail($request->input('meeting_pack_id'));

        $planUrl = $action($user, $plan);

        return redirect()->away($planUrl);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request, StoreAction $action): RedirectResponse {}

    /**
     * Display the specified resource.
     */
    public function success(Request $request, SuccessAction $action): View
    {
        $result = $action($request->user());

        return view('meeting-quota.success', [
            'payment' => $result['payment'],
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function webhook(Request $request, RecordTransactionAction $action): Response
    {
        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature'),
                config('services.stripe.webhook_secret')
            );
        } catch (UnexpectedValueException|SignatureVerificationException $e) {
            return response('Invalid webhook', 400);
        }

        $action($event);

        return response('Webhook Handled', 200);
    }
}
