<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Event;
use App\Models\SavedItem;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class EventController extends Controller
{
    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private const MAX_SIZE     = 5 * 1024 * 1024; // 5 MB (matches create-event form hint)
    private const UPLOAD_DIR   = 'uploads/events';

    public function index(Request $request): Response
    {
        $upcomingEvents = [];
        $today          = date('Y-m-d');
        $userId         = (int) (auth()->id() ?? 0);

        try {
            $stmt = Database::getInstance()->getPdo()->prepare(
                "SELECT * FROM events
                  WHERE event_date >= :today
                    AND (is_discoverable = 1 OR user_id = :uid)
                  ORDER BY event_date ASC, event_time ASC, id ASC"
            );
            $stmt->execute([':today' => $today, ':uid' => $userId]);
            $upcomingEvents = Event::hydrateAll($stmt->fetchAll(\PDO::FETCH_ASSOC));
        } catch (\Throwable $e) {
            // graceful fallback
        }

        $partitioned   = self::partitionEvents($upcomingEvents, $today);
        $savedEventIds = SavedItem::savedIdsForUser($userId, 'event');

        $totalGoing = 0;
        foreach ($upcomingEvents as $ev) {
            $totalGoing += (int) ($ev->attendees_count ?? 0);
        }

        return $this->view('events.index', [
            'title'               => 'Upcoming Events – Vicinity',
            'events'              => $upcomingEvents,
            'featuredEvents'      => $partitioned['featured'],
            'nextSevenDaysEvents' => $partitioned['next_seven_days'],
            'allWeekByDay'        => $partitioned['all_week_by_day'],
            'totalGoing'          => $totalGoing,
            'today'               => $today,
            'savedEventIds'       => $savedEventIds,
        ]);
    }

    /**
     * Partition upcoming events (>= $today, sorted chronologically) into:
     * - featured: events 0..3 days away; if none exist, falls back to the closest upcoming events.
     * - next_seven_days: remaining events up to 7 days after the featured window anchor.
     * - all_week_by_day: all upcoming events within the 7-day window from $today, grouped by date.
     *
     * @param Event[] $upcomingEvents
     * @return array{featured: Event[], next_seven_days: Event[], all_week_by_day: array<string, Event[]>}
     */
    public static function partitionEvents(array $upcomingEvents, string $today): array
    {
        $todayTs = strtotime($today);

        $upcoming = array_values(array_filter(
            $upcomingEvents,
            fn(Event $ev) => !empty($ev->event_date) && $ev->event_date >= $today
        ));

        usort($upcoming, function (Event $a, Event $b): int {
            $cmp = strcmp((string) $a->event_date, (string) $b->event_date);
            if ($cmp !== 0) {
                return $cmp;
            }
            $timeCmp = strcmp((string) ($a->event_time ?? ''), (string) ($b->event_time ?? ''));
            return $timeCmp !== 0 ? $timeCmp : ((int) $a->id <=> (int) $b->id);
        });

        // 1. Big featured cards: events happening within 0..3 days of today
        $soon = [];
        foreach ($upcoming as $ev) {
            $diffDays = (int) floor((strtotime((string) $ev->event_date) - $todayTs) / 86400);
            if ($diffDays >= 0 && $diffDays <= 3) {
                $soon[] = $ev;
            }
        }

        if (!empty($soon)) {
            $featured = array_slice($soon, 0, 4);
            $lastFeaturedDate = (string) end($featured)->event_date;
            $weekEnd = date('Y-m-d', strtotime('+7 days', strtotime($lastFeaturedDate)));
        } elseif (!empty($upcoming)) {
            $firstDate = (string) $upcoming[0]->event_date;
            $fallbackCutoff = date('Y-m-d', strtotime('+2 days', strtotime($firstDate)));
            $featured = [];
            foreach ($upcoming as $ev) {
                if ((string) $ev->event_date <= $fallbackCutoff && count($featured) < 2) {
                    $featured[] = $ev;
                }
            }
            $lastFeaturedDate = (string) end($featured)->event_date;
            $weekEnd = date('Y-m-d', strtotime('+7 days', strtotime($lastFeaturedDate)));
        } else {
            $featured = [];
            $weekEnd  = date('Y-m-d', strtotime('+7 days', $todayTs));
        }

        $featuredIds = [];
        foreach ($featured as $ev) {
            $featuredIds[(int) $ev->id] = true;
        }

        // 2. Next 7 days list: events after the featured cards up through $weekEnd
        $nextSevenDays = [];
        foreach ($upcoming as $ev) {
            $eid = (int) $ev->id;
            if (isset($featuredIds[$eid])) {
                continue;
            }
            if ((string) $ev->event_date <= $weekEnd) {
                $nextSevenDays[] = $ev;
            }
        }

        // 3. All Events tab: day-by-day grouped events for up to 7 days from today
        $sevenDayCap = date('Y-m-d', strtotime('+7 days', $todayTs));
        $allWeekByDay = [];
        foreach ($upcoming as $ev) {
            $d = (string) $ev->event_date;
            if ($d >= $today && $d <= $sevenDayCap) {
                $allWeekByDay[$d][] = $ev;
            }
        }

        return [
            'featured'        => $featured,
            'next_seven_days' => $nextSevenDays,
            'all_week_by_day' => $allWeekByDay,
        ];
    }

    public function create(): Response
    {
        return $this->view('events.create', [
            'title' => 'Create a Local Event – Vicinity',
        ]);
    }

    public function store(Request $request): Response
    {
        $userId = auth()->id();
        if (!$userId) {
            session()->flash('error', 'You must be logged in to create an event.');
            return $this->redirect('/login');
        }

        $errors = $this->validate([
            'title'       => 'required|min:3|max:150',
            'category'    => 'required',
            'description' => 'required|min:5',
            'event_date'  => 'required',
            'event_time'  => 'required',
            'venue'       => 'required|max:150',
            'location'    => 'required|max:255',
            'online_link' => 'url',
        ]);

        // Normalize and validate additional fields/settings
        $isOnline = strtolower(trim((string) ($request->post('is_online') ?? 'no')));
        if (!in_array($isOnline, ['no', 'yes', 'hybrid'], true)) {
            $isOnline = 'no';
        }

        $costType = strtolower(trim((string) ($request->post('eventCost') ?? 'free')));
        if (!in_array($costType, ['free', 'paid', 'donation'], true)) {
            $costType = 'free';
        }

        $endDate = trim((string) ($request->post('end_date') ?? ''));
        $eventDate = trim((string) ($request->post('event_date') ?? ''));
        if ($endDate !== '' && $eventDate !== '' && $endDate < $eventDate) {
            $errors['end_date'][] = 'End date cannot be earlier than the start date.';
        }

        $maxAttendeesRaw = trim((string) ($request->post('max_attendees') ?? ''));
        $maxAttendees    = null;
        if ($maxAttendeesRaw !== '') {
            if (!ctype_digit($maxAttendeesRaw) || (int) $maxAttendeesRaw < 1) {
                $errors['max_attendees'][] = 'Max attendees must be a positive whole number.';
            } else {
                $maxAttendees = (int) $maxAttendeesRaw;
            }
        }

        $costAmountRaw = trim((string) ($request->post('cost_amount') ?? ''));
        $costAmount    = null;
        if ($costType === 'paid') {
            if ($costAmountRaw === '' || !is_numeric($costAmountRaw) || (float) $costAmountRaw < 0) {
                $errors['cost_amount'][] = 'Please enter a valid price amount for a paid event.';
            } else {
                $costAmount = round((float) $costAmountRaw, 2);
            }
        }

        if (!empty($errors)) {
            session()->flash('errors', $errors);
            foreach ([
                'title', 'category', 'description', 'event_date', 'event_time',
                'end_date', 'end_time', 'venue', 'location', 'is_online',
                'online_link', 'max_attendees', 'eventCost', 'cost_amount',
            ] as $field) {
                session()->flash('_old_' . $field, $request->post($field));
            }
            session()->flash('error', 'Please check the highlighted fields and try again.');
            return $this->back();
        }

        $uploadedBanner = $this->handleUpload('cover_image', (int) $userId);
        $bannerUrl      = trim((string) ($request->post('banner') ?? ''));
        $banner         = $uploadedBanner ?: ($bannerUrl !== '' ? $bannerUrl : null);

        $rsvpRequired   = $request->post('rsvpRequired') ? 1 : 0;
        $isDiscoverable = $request->post('eventVisibility') ? 1 : 0;
        $isRecurring    = $request->post('eventRecurring') ? 1 : 0;

        try {
            $event = Event::create([
                'user_id'         => (int) $userId,
                'title'           => trim((string) $request->post('title')),
                'category'        => trim((string) $request->post('category')),
                'description'     => trim((string) $request->post('description')),
                'event_date'      => $eventDate,
                'event_time'      => trim((string) $request->post('event_time')),
                'end_date'        => $endDate !== '' ? $endDate : null,
                'end_time'        => trim((string) ($request->post('end_time') ?? '')) ?: null,
                'venue'           => trim((string) $request->post('venue')),
                'location'        => trim((string) $request->post('location')),
                'is_online'       => $isOnline,
                'online_link'     => trim((string) ($request->post('online_link') ?? '')) ?: null,
                'banner'          => $banner,
                'attendees_count' => 1,
                'rsvp_required'   => $rsvpRequired,
                'max_attendees'   => $maxAttendees,
                'cost_type'       => $costType,
                'cost_amount'     => $costAmount,
                'is_discoverable' => $isDiscoverable,
                'is_recurring'    => $isRecurring,
            ]);

            session()->flash('success', 'Event published successfully!');
            return $this->redirect('/events?event=' . (int) $event->id);
        } catch (\Throwable $e) {
            error_log('Create event error: ' . $e->getMessage());
            session()->flash('error', 'Failed to create event. Please try again.');
            foreach ([
                'title', 'category', 'description', 'event_date', 'event_time',
                'end_date', 'end_time', 'venue', 'location', 'is_online',
                'online_link', 'max_attendees', 'eventCost', 'cost_amount',
            ] as $field) {
                session()->flash('_old_' . $field, $request->post($field));
            }
            return $this->back();
        }
    }

    private function handleUpload(string $field, int $userId): ?string
    {
        if (!isset($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES[$field];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        if (($file['size'] ?? 0) > self::MAX_SIZE) {
            session()->flash('error', 'Cover image is too large. Maximum size is 5 MB.');
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? finfo_file($finfo, $file['tmp_name']) : null;
        if ($finfo) {
            finfo_close($finfo);
        }

        if (!$mime || !in_array($mime, self::ALLOWED_MIME, true)) {
            session()->flash('error', 'Cover image must be a JPG, PNG, GIF, or WebP file.');
            return null;
        }

        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'jpg',
        };

        $filename   = 'event_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        $destPath = $uploadRoot . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return null;
        }

        return '/' . self::UPLOAD_DIR . '/' . $filename;
    }
}
