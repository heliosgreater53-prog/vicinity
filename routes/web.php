<?php

declare(strict_types=1);

/** @var Core\Router $router */

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\BusinessController;
use App\Controllers\BusinessReviewController;
use App\Controllers\CommunityController;
use App\Controllers\EventController;
use App\Controllers\GroupController;
use App\Controllers\HomeController;
use App\Controllers\MessageShareController;
use App\Controllers\NewsController;
use App\Controllers\NotificationController;
use App\Controllers\PageController;
use App\Controllers\PeopleController;
use App\Controllers\PointsController;
use App\Controllers\PostController;
use App\Controllers\PulseController;
use App\Controllers\SavedController;
use App\Controllers\SearchController;
use App\Controllers\SettingsController;
use App\Controllers\StoreController;
use App\Controllers\VerificationController;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\GuestMiddleware;

// -----------------------------------------------------------------------------
// Public & Informational
// -----------------------------------------------------------------------------
$router->get('/', [PageController::class, 'landing'])->name('landing');
$router->get('/welcome', [PageController::class, 'landing']);
$router->get('/about', [PageController::class, 'about'])->name('about');

// -----------------------------------------------------------------------------
// Home Feed (authenticated)
// -----------------------------------------------------------------------------
$router->get('/home', [HomeController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('home');

// -----------------------------------------------------------------------------
// Authentication
// -----------------------------------------------------------------------------
$router->get('/login', [AuthController::class, 'login'])
    ->middleware('GuestMiddleware')
    ->name('login');

$router->post('/login', [AuthController::class, 'attemptLogin'])
    ->middleware('CsrfMiddleware');

$router->get('/signup', [AuthController::class, 'signup'])
    ->middleware('GuestMiddleware')
    ->name('signup');

$router->post('/signup', [AuthController::class, 'register'])
    ->middleware('CsrfMiddleware');

$router->get('/logout', [AuthController::class, 'logout'])->name('logout');
$router->post('/logout', [AuthController::class, 'logout']);

// -----------------------------------------------------------------------------
// Businesses
// -----------------------------------------------------------------------------
$router->get('/businesses', [BusinessController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('businesses.index');
$router->get('/businesses/create', [BusinessController::class, 'create'])
    ->middleware('AuthMiddleware')
    ->name('businesses.create');
$router->post('/businesses', [BusinessController::class, 'store'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware')
    ->name('businesses.store');
$router->post('/businesses/:id/update', [BusinessController::class, 'update'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware')
    ->name('businesses.update');
$router->post('/api/businesses/:id/follow', [BusinessController::class, 'toggleFollow'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/businesses/:id', [BusinessController::class, 'detail'])
    ->middleware('AuthMiddleware')
    ->name('businesses.detail');

// -----------------------------------------------------------------------------
// Global Search Page & Live Suggest API
// -----------------------------------------------------------------------------
$router->get('/search', [SearchController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('search.index');
$router->get('/api/search', [SearchController::class, 'suggest'])
    ->middleware('AuthMiddleware');

// -----------------------------------------------------------------------------
// Group API (JSON) – literal-path routes MUST come before /:id wildcard
// -----------------------------------------------------------------------------
$router->get('/api/groups/mine', [GroupController::class, 'mine'])
    ->middleware('AuthMiddleware');
$router->post('/api/groups/heartbeat', [GroupController::class, 'heartbeat'])
    ->middleware('AuthMiddleware');
$router->get('/api/groups/:id', [GroupController::class, 'show'])
    ->middleware('AuthMiddleware');
$router->get('/api/groups/:id/members', [GroupController::class, 'members'])
    ->middleware('AuthMiddleware');
$router->get('/api/groups/:id/messages', [GroupController::class, 'messages'])
    ->middleware('AuthMiddleware');
$router->post('/api/groups/:id/messages', [GroupController::class, 'sendMessage'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/groups/:id/join', [GroupController::class, 'join'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/groups/:id/leave', [GroupController::class, 'leave'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// Group moderation & invitations (JSON)
$router->post('/api/groups/:id/members/:uid/mute', [GroupController::class, 'muteMember'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/groups/:id/members/:uid/unmute', [GroupController::class, 'unmuteMember'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/groups/:id/members/:uid/ban', [GroupController::class, 'banMember'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/groups/:id/members/:uid/unban', [GroupController::class, 'unbanMember'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/api/groups/:id/invite-candidates', [GroupController::class, 'inviteCandidates'])
    ->middleware('AuthMiddleware');
$router->post('/api/groups/:id/invite', [GroupController::class, 'invite'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

$router->get('/api/invitations', [GroupController::class, 'invitations'])
    ->middleware('AuthMiddleware');
$router->post('/api/invitations/:id/accept', [GroupController::class, 'acceptInvitation'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/invitations/:id/decline', [GroupController::class, 'declineInvitation'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// Communities / Neighborhood Groups
// -----------------------------------------------------------------------------
$router->get('/community', [CommunityController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('community.index');
$router->get('/community/create', [CommunityController::class, 'create'])
    ->middleware('AuthMiddleware')
    ->name('community.create');
$router->post('/community', [CommunityController::class, 'store'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware')
    ->name('community.store');

// -----------------------------------------------------------------------------
// Events
// -----------------------------------------------------------------------------
$router->get('/events', [EventController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('events.index');
$router->get('/events/create', [EventController::class, 'create'])
    ->middleware('AuthMiddleware')
    ->name('events.create');
$router->post('/events', [EventController::class, 'store'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware')
    ->name('events.store');
$router->get('/events/:id/ics', [EventController::class, 'exportIcs'])
    ->middleware('AuthMiddleware')
    ->name('events.ics');

// Events RSVP & Details API (JSON)
$router->post('/api/events/:id/rsvp', [EventController::class, 'toggleRsvp'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/api/events/:id/details', [EventController::class, 'details'])
    ->middleware('AuthMiddleware');

// -----------------------------------------------------------------------------
// Posts
// -----------------------------------------------------------------------------
$router->get('/posts/create', [PostController::class, 'create'])
    ->middleware('AuthMiddleware')
    ->name('posts.create');
$router->post('/posts', [PostController::class, 'store'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware')
    ->name('posts.store');

// Post Upload & Interactions API (JSON)
$router->post('/api/posts/upload-media', [PostController::class, 'uploadMedia'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/api/posts/:id/comments', [PostController::class, 'comments'])
    ->middleware('AuthMiddleware');
$router->post('/api/posts/:id/comments', [PostController::class, 'storeComment'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/posts/:id/react', [PostController::class, 'react'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/posts/:id/pin', [PostController::class, 'togglePin'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/posts/:id/report', [PostController::class, 'report'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/posts/:id/edit', [PostController::class, 'updatePost'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/posts/:id/delete', [PostController::class, 'deletePost'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// User Profile, Saved & Notifications
// -----------------------------------------------------------------------------
$router->get('/saved', [SavedController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('saved.index');
$router->post('/api/saved/toggle', [SavedController::class, 'toggle'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/settings', [SettingsController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('settings.index');
$router->post('/settings', [SettingsController::class, 'update'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware')
    ->name('settings.update');

$router->post('/settings/password', [SettingsController::class, 'updatePassword'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware')
    ->name('settings.password');

// Real-time Settings API (JSON)
$router->post('/api/settings/profile', [SettingsController::class, 'apiUpdateProfile'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/settings/password', [SettingsController::class, 'apiUpdatePassword'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/settings/avatar', [SettingsController::class, 'apiUploadAvatar'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/settings/avatar/remove', [SettingsController::class, 'apiRemoveAvatar'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/settings/preferences', [SettingsController::class, 'apiSavePreferences'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/settings/community', [SettingsController::class, 'apiChangeCommunity'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/api/settings/block-candidates', [SettingsController::class, 'apiBlockCandidates'])
    ->middleware('AuthMiddleware');
$router->post('/api/settings/blocked-users', [SettingsController::class, 'apiUpdateBlockedUsers'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/settings/muted-keywords', [SettingsController::class, 'apiUpdateMutedKeywords'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/settings/connected-apps/revoke', [SettingsController::class, 'apiRevokeApp'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/api/settings/export-data', [SettingsController::class, 'apiExportData'])
    ->middleware('AuthMiddleware');
$router->post('/api/settings/delete-account', [SettingsController::class, 'apiDeleteAccount'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

$router->get('/notifications', [NotificationController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('notifications.index');
$router->post('/notifications/read-all', [NotificationController::class, 'markAllRead'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// Real-time Notifications API (JSON)
$router->get('/api/notifications/feed', [NotificationController::class, 'feed'])
    ->middleware('AuthMiddleware');
$router->post('/api/notifications/read-all', [NotificationController::class, 'apiMarkAllRead'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/notifications/clear', [NotificationController::class, 'clearAll'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/notifications/:id/read', [NotificationController::class, 'markRead'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/notifications/:id/toggle', [NotificationController::class, 'toggleRead'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// People, Friends & Real-Time Messenger
// -----------------------------------------------------------------------------
$router->get('/people', [PeopleController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('people.index');
$router->get('/people/:id', [PeopleController::class, 'profile'])
    ->middleware('AuthMiddleware')
    ->name('people.show');

$router->get('/api/people/state', [PeopleController::class, 'state'])
    ->middleware('AuthMiddleware');
$router->post('/api/people/requests/:id/accept', [PeopleController::class, 'acceptRequest'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/people/requests/:id/decline', [PeopleController::class, 'declineRequest'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/people/:id/add', [PeopleController::class, 'addFriend'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/people/:id/cancel', [PeopleController::class, 'cancelRequest'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/people/:id/unfriend', [PeopleController::class, 'unfriend'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/people/:id/block', [PeopleController::class, 'block'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// Real-time Direct Messenger API (JSON) — literal routes MUST come before /:id wildcard
$router->get('/api/messages/contacts', [PeopleController::class, 'messagesContacts'])
    ->middleware('AuthMiddleware');
$router->post('/api/messages/upload', [MessageShareController::class, 'uploadAttachment'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/messages/typing', [MessageShareController::class, 'setTyping'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/api/messages/:id', [PeopleController::class, 'conversation'])
    ->middleware('AuthMiddleware');
$router->post('/api/messages/:id', [PeopleController::class, 'sendDirectMessage'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// Business Reviews & Real Verification
// -----------------------------------------------------------------------------
$router->get('/api/businesses/:id/reviews', [BusinessReviewController::class, 'index'])
    ->middleware('AuthMiddleware');
$router->post('/api/businesses/:id/reviews', [BusinessReviewController::class, 'store'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/businesses/:id/reviews/:reviewId/reply', [BusinessReviewController::class, 'reply'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/businesses/:id/reviews/:reviewId/delete', [BusinessReviewController::class, 'destroy'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

$router->get('/verification', [VerificationController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('verification.index');
$router->post('/api/verification/request', [VerificationController::class, 'submit'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/verification/:id/review', [VerificationController::class, 'review'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// Neighborhood Store (Buy / Sell / Swap / Free)
// -----------------------------------------------------------------------------
$router->get('/store', [StoreController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('store.index');
$router->get('/store/create', [StoreController::class, 'create'])
    ->middleware('AuthMiddleware')
    ->name('store.create');
$router->post('/store', [StoreController::class, 'store'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware')
    ->name('store.store');
$router->get('/store/:id', [StoreController::class, 'detail'])
    ->middleware('AuthMiddleware')
    ->name('store.detail');
$router->post('/api/store/:id/buy', [StoreController::class, 'buy'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/store/:id/status', [StoreController::class, 'updateStatus'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/store/:id/edit', [StoreController::class, 'updateItem'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/store/:id/offer', [StoreController::class, 'submitOffer'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/store/offers/:id/respond', [StoreController::class, 'respondOffer'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/store/:id/delete', [StoreController::class, 'destroy'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// Store Giveaways API
$router->get('/api/store/giveaways', [StoreController::class, 'feedGiveaways'])
    ->middleware('AuthMiddleware');
$router->post('/api/store/giveaways', [StoreController::class, 'storeGiveaway'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/store/giveaways/:id/join', [StoreController::class, 'joinGiveaway'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/store/giveaways/:id/draw', [StoreController::class, 'drawGiveaway'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/store/giveaways/:id/winner', [StoreController::class, 'pickWinner'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/store/giveaways/:id/end', [StoreController::class, 'endGiveaway'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// Local News & Reports (reworked from Pulse)
// -----------------------------------------------------------------------------
$router->get('/news', [NewsController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('news.index');
$router->get('/pulse', [NewsController::class, 'index'])
    ->middleware('AuthMiddleware');
$router->get('/api/news/feed', [NewsController::class, 'feed'])
    ->middleware('AuthMiddleware');
$router->get('/api/news/:id', [NewsController::class, 'show'])
    ->middleware('AuthMiddleware');
$router->post('/api/news', [NewsController::class, 'store'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/news/:id/update', [NewsController::class, 'update'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/news/:id/delete', [NewsController::class, 'destroy'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/news/:id/helpful', [NewsController::class, 'toggleHelpful'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/api/pulse/feed', [PulseController::class, 'feed'])
    ->middleware('AuthMiddleware');
$router->post('/api/pulse/alerts', [PulseController::class, 'store'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/pulse/alerts/:id/confirm', [PulseController::class, 'confirm'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/pulse/alerts/:id/resolve', [PulseController::class, 'resolve'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// Post Polls & Threaded Comment Interactions
// -----------------------------------------------------------------------------
$router->post('/api/polls/:id/vote', [PostController::class, 'votePoll'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/comments/:id/like', [PostController::class, 'likeComment'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/comments/:id/edit', [PostController::class, 'editComment'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/comments/:id/delete', [PostController::class, 'deleteComment'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// Custom Saved Collections API
// -----------------------------------------------------------------------------
$router->get('/api/saved/collections', [SavedController::class, 'listCollections'])
    ->middleware('AuthMiddleware');
$router->post('/api/saved/collections', [SavedController::class, 'createCollection'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/saved/collections/:id/delete', [SavedController::class, 'deleteCollection'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/saved/assign', [SavedController::class, 'assignCollection'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// Rich Messaging Enhancements (Reactions, Edit, Delete)
// Note: /api/messages/upload and /api/messages/typing are registered above /:id
// -----------------------------------------------------------------------------
$router->post('/api/messages/:id/react', [MessageShareController::class, 'reactDm'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/messages/:id/edit', [MessageShareController::class, 'editDm'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/messages/:id/delete', [MessageShareController::class, 'deleteDm'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/groups/messages/:id/react', [MessageShareController::class, 'reactGroup'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/groups/messages/:id/edit', [MessageShareController::class, 'editGroup'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/groups/messages/:id/delete', [MessageShareController::class, 'deleteGroup'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');

// -----------------------------------------------------------------------------
// Legal, Support & Live Platform Stats
// -----------------------------------------------------------------------------
$router->get('/api/stats/live', [PageController::class, 'statsApi']);
$router->get('/api/leaderboard/weekly', [HomeController::class, 'leaderboard'])
    ->middleware('AuthMiddleware');

// -----------------------------------------------------------------------------
// Vicinity Points & Point Shop
// -----------------------------------------------------------------------------
$router->get('/points', [PointsController::class, 'index'])
    ->middleware('AuthMiddleware')
    ->name('points.index');
$router->get('/api/points/summary', [PointsController::class, 'summaryApi'])
    ->middleware('AuthMiddleware');
$router->post('/api/points/redeem', [PointsController::class, 'redeem'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/points/flair', [PointsController::class, 'equipFlair'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
$router->get('/terms', [PageController::class, 'terms'])->name('terms');
$router->get('/privacy', [PageController::class, 'privacy'])->name('privacy');
$router->get('/guidelines', [PageController::class, 'guidelines'])->name('guidelines');
$router->get('/help', [PageController::class, 'help'])->name('help');
$router->get('/contact', [PageController::class, 'contact'])->name('contact');
$router->get('/report-bug', [PageController::class, 'reportBug'])->name('report-bug');
$router->post('/api/support/submit', [PageController::class, 'submitSupport']);

// -----------------------------------------------------------------------------
// Admin Dashboard & Moderation APIs
// -----------------------------------------------------------------------------
$router->get('/admin', [AdminController::class, 'index'])
    ->middleware('AdminMiddleware')
    ->name('admin.index');
$router->post('/api/admin/reports/:id/resolve', [AdminController::class, 'resolveReport'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/news/:id/action', [AdminController::class, 'moderateNews'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/pulse/:id/action', [AdminController::class, 'moderatePulse'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/store/:id/action', [AdminController::class, 'moderateStore'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/giveaways/:id/action', [AdminController::class, 'moderateGiveaway'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/verifications/:id/review', [AdminController::class, 'reviewVerification'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/users/:id/role', [AdminController::class, 'updateUserRole'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/users/:id/verify', [AdminController::class, 'toggleUserVerified'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/users/:id/suspend', [AdminController::class, 'suspendUser'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/users/:id/points', [AdminController::class, 'adjustUserPoints'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/perks/save', [AdminController::class, 'savePerk'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/perks/:id/toggle', [AdminController::class, 'togglePerk'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/redemptions/:id/fulfill', [AdminController::class, 'fulfillRedemption'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/tickets/:id/update', [AdminController::class, 'updateTicket'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
$router->post('/api/admin/announcements', [AdminController::class, 'broadcast'])
    ->middleware('AdminMiddleware')
    ->middleware('CsrfMiddleware');
