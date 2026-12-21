<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AiChatMessageStatus;
use App\Http\Requests\AiConversation\UpdateRequest;
use App\Http\Requests\AiMessage\MessageStoreRequest;
use App\Http\Requests\AiMessage\StoreRequest;
use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\User;
use App\Services\AiChatService;
use App\UseCases\AiChat\DestroyAction;
use App\UseCases\AiChat\IndexAction;
use App\UseCases\AiChat\MessageStoreAction;
use App\UseCases\AiChat\ShowAction;
use App\UseCases\AiChat\StoreAction;
use App\UseCases\AiChat\UpdateAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class AiChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, IndexAction $action): View
    {
        $user = auth()->user();

        $this->authorize('viewAny', AiConversation::class);

        $data = $action($request->user());

        if (! $data['conversation']) {
            return view('ai-chat.empty-state');
        }

        return view('ai-chat.show', [
            'conversation' => $data['conversation'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        MessageStoreRequest $request,
        StoreAction $action,
        AiChatService $aiChatService
    ): RedirectResponse {
        $validated = $request->validated();

        ['conversation' => $conversation, 'userMessage' => $userMessage] = $action($request->user(), $validated);

        try {
            $aiResponse = $aiChatService->sendMessage(
                userMessage: $validated['message']
            );

            DB::transaction(function () use ($userMessage, $conversation, $aiResponse) {
                $userMessage->update([
                    'status' => AiChatMessageStatus::Completed->value,
                ]);

                AiMessage::create([
                    'ai_conversation_id' => $conversation->id,
                    'content' => $aiResponse['reply'],
                    'role' => 'model',
                    'status' => AiChatMessageStatus::Completed->value,
                ]);
            });
        } catch (Throwable $e) {
            Log::error('Gemini Chat Error: '.$e->getMessage(), [
                'exception' => $e,
            ]);

            $userMessage->update([
                'status' => AiChatMessageStatus::Error->value,
            ]);

            return redirect()->route('ai-chat.index')->with('error', '応答に失敗しました。');
        }

        return redirect()
            ->route('ai-chat.conversations.show', $conversation)
            ->with('success', 'チャットを作成しました。');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user, AiConversation $conversation, ShowAction $action): View
    {
        $this->authorize('view', $conversation);

        return view('ai-chat.show', [
            'conversation' => $action($conversation),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, AiConversation $conversation, UpdateAction $action): RedirectResponse
    {
        $action($conversation, $request->validated());

        return redirect()
            ->route('ai-chat.conversations.show', $conversation)
            ->with('success', 'チャットを更新しました。');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AiConversation $conversation, DestroyAction $action): RedirectResponse
    {
        $user = auth()->user();

        $this->authorize('delete', $conversation);

        $action($conversation);

        $secondConversation = AiConversation::query()
            ->with('user', 'enrollment', 'section', 'messages')
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        return redirect()
            ->route('ai-chat.index')
            ->with('success', 'チャットを削除しました。');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function messageStore(
        AiConversation $conversation,
        StoreRequest $request,
        MessageStoreAction $action,
        AiChatService $aiChatService
    ): RedirectResponse {
        $user = auth()->user();

        $validated = $request->validated();

        ['userMessage' => $userMessage] = $action($conversation, $validated);

        try {
            $aiResponse = $aiChatService->sendMessage(
                userMessage: $validated['content']
            );

            DB::transaction(function () use ($userMessage, $conversation, $aiResponse) {
                $userMessage->update([
                    'status' => AiChatMessageStatus::Completed->value,
                ]);

                AiMessage::create([
                    'ai_conversation_id' => $conversation->id,
                    'content' => $aiResponse['reply'],
                    'role' => 'model',
                    'status' => AiChatMessageStatus::Completed->value,
                ]);
            });
        } catch (Throwable $e) {
            Log::error('Gemini Chat Error: '.$e->getMessage(), [
                'exception' => $e,
            ]);

            $userMessage->update([
                'status' => AiChatMessageStatus::Error->value,
            ]);

            return redirect()->route('ai-chat.index')->with('error', '応答に失敗しました。');
        }

        return redirect()
            ->route('ai-chat.conversations.show', $conversation)
            ->with('success', 'メッセージを作成しました。');
    }
}
