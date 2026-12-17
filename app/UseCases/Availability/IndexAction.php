<?php

declare(strict_types=1);

namespace App\UseCases\Availability;

use App\Models\CoachAvailability;
use App\Models\User;
use App\Services\GoogleCalendarService;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
//use Illuminate\Database\Eloquent\Collection;

/**
 * コーチ本人の面談可能時間枠(`CoachAvailability`)一覧を取得するユースケース。
 *
 * 編集 UI で使う前提のため SoftDelete 済の行は含めず、曜日 → 開始時刻の順で並べる。
 * 同一コーチ × 同曜日に時刻範囲が重複する複数枠(例: 午前 / 午後)も許容して取得する。
 */
final class IndexAction
{
    /**
     * @return Collection<int, CoachAvailability>
     */
    public function __construct(
        private readonly GoogleCalendarService $googleCalendarService,
    ) {}

    public function __invoke(User $coach, GoogleCalendarService $googleCalendarService): Collection
    {
        $availabilities = CoachAvailability::query()
            ->where('coach_id', $coach->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        if ($coach->googleCredential) {
            $weekStart = Carbon::now()->startOfWeek(Carbon::SUNDAY); // 日曜始まりの場合は startOfWeek(Carbon::SUNDAY)
            $weekEnd   = $weekStart->copy()->addDays(7)->endOfDay();

            $googleEvents = $googleCalendarService->getEvents($coach, $weekStart, $weekEnd);
            $googleItems  = $this->convertGoogleEventsToAvailabilities($googleEvents, $weekStart);

            $availabilities = $this->mergeAvailabilities($availabilities, $googleItems);
        }

        return $availabilities;
    }

    private function convertGoogleEventsToAvailabilities(array $googleEvents, Carbon $weekStart): Collection
    {
        $items = collect();

        foreach ($googleEvents as $event) {
            if ($event->getTransparency() === 'transparent') {
                continue;
            }

            $startStr = $event->start->dateTime ?? $event->start->date;
            $endStr   = $event->end->dateTime ?? $event->end->date;

            $eventStart = Carbon::parse($startStr)->timezone('Asia/Tokyo');
            $eventEnd   = Carbon::parse($endStr)->timezone('Asia/Tokyo');

            for ($i = 0; $i < 7; $i++) {
                $dayStart = $weekStart->copy()->addDays($i)->startOfDay();
                $dayEnd   = $dayStart->copy()->endOfDay();

                if ($eventStart < $dayEnd && $eventEnd > $dayStart) {
                    $clampedStart = $eventStart->max($dayStart)->format('H:i:s');
                    $clampedEnd   = $eventEnd->greaterThanOrEqualTo($dayEnd) ? '23:59:59' : $eventEnd->format('H:i:s');

                    // Blade側の $row->day_of_week, $row->start_time 等と互換性を持たせる
                    $items->push((new CoachAvailability())->forceFill ([
                        'id'          => -1, // DBレコードではないため null
                        'day_of_week' => $dayStart->dayOfWeek,
                        'start_time'  => $clampedStart,
                        'end_time'    => $clampedEnd,
                        'is_active'   => false, // 予約不可枠として扱う
                    ]));
                }
            }
        }

        return $items;
    }

    private function mergeAvailabilities(Collection $dbItems, Collection $googleItems): Collection
    {
        $result = collect();

        // 曜日ごとに処理
        for ($dow = 0; $dow <= 6; $dow++) {
            $dayDb     = $dbItems->where('day_of_week', $dow)->values();
            $dayGoogle = $googleItems->where('day_of_week', $dow)->values();

            // Google予定がない曜日はDBの枠をそのまま使う
            if ($dayGoogle->isEmpty()) {
                $result = $result->merge($dayDb);
                continue;
            }

            $slots = $dayDb->map(fn ($item) => (new CoachAvailability())->forceFill ([
                'id'          => $item->id,
                'day_of_week' => $item->day_of_week,
                'start_time'  => Carbon::parse($item->start_time)->format('H:i:s'),
                'end_time'    => Carbon::parse($item->end_time)->format('H:i:s'),
                'is_active'   => (bool) $item->is_active,
            ]))->all();

            // Google予定の時間帯で既存枠を切り分ける
            foreach ($dayGoogle as $g) {
                $nextSlots = [];
                foreach ($slots as $slot) {
                    // 重なっていない場合はそのまま
                    if ($g->end_time <= $slot->start_time || $g->start_time >= $slot->end_time) {
                        $nextSlots[] = $slot;
                        continue;
                    }

                    // Google予定より前の部分
                    if ($slot->start_time < $g->start_time) {
                        $nextSlots[] = (new CoachAvailability())->forceFill ([
                            'id'          => $slot->id,
                            'day_of_week' => $dow,
                            'start_time'  => $slot->start_time,
                            'end_time'    => $g->start_time,
                            'is_active'   => $slot->is_active,
                        ]);
                    }

                    // Google予定より後の部分
                    if ($slot->end_time > $g->end_time) {
                        $nextSlots[] = (new CoachAvailability())->forceFill ([
                            'id'          => $slot->id,
                            'day_of_week' => $dow,
                            'start_time'  => $g->end_time,
                            'end_time'    => $slot->end_time,
                            'is_active'   => $slot->is_active,
                        ]);
                    }
                }
                // Google予定本体（is_active = false）を追加
                $nextSlots[] = $g;
                $slots = $nextSlots;
            }

            $result = $result->merge($slots);
        }

        return $result;
    }

    /*
    private function buildBlocksByDayFromGoogle(array $googleEvents, Carbon $weekStart): array
    {
        $blocksByDay = [];

        foreach ($googleEvents as $event) {
            // 「空き時間（transparent）」設定の予定を除外する場合
            if ($event->getTransparency() === 'transparent') {
                continue;
            }

            $startStr = $event->start->dateTime ?? $event->start->date;
            $endStr   = $event->end->dateTime ?? $event->end->date;

            $eventStart = Carbon::parse($startStr)->timezone('Asia/Tokyo');
            $eventEnd   = Carbon::parse($endStr)->timezone('Asia/Tokyo');

            for ($i = 0; $i < 7; $i++) {
                $dayStart = $weekStart->copy()->addDays($i)->startOfDay();
                $dayEnd   = $dayStart->copy()->endOfDay();
                $dow      = $dayStart->dayOfWeek; // 0(日)〜6(土) ※1(月)〜7(日)なら dayOfWeekIso

                if ($eventStart < $dayEnd && $eventEnd > $dayStart) {
                    $clampedStart = $eventStart->max($dayStart)->format('H:i');
                    $clampedEnd   = $eventEnd->greaterThanOrEqualTo($dayEnd) ? '24:00' : $eventEnd->format('H:i');

                    $blocksByDay[$dow][] = [
                        'ids'       => [],
                        'start'     => $clampedStart,
                        'end'       => $clampedEnd,
                        'is_active' => false,
                        'title'     => $event->getSummary() ?? '（タイトルなし）',
                    ];
                }
            }
        }

        // 曜日ごとに開始時間順にソート
        foreach ($blocksByDay as $dow => &$blocks) {
            usort($blocks, fn ($x, $y) => strcmp($x['start'], $y['start']));
        }
        unset($blocks);

        return $blocksByDay;
    }
    */
}
