<?php

declare(strict_types=1);

/** @var Core\Router $router */

use App\Controllers\AuthController;
use App\Controllers\BusinessController;
use App\Controllers\CommunityController;
use App\Controllers\EventController;
use App\Controllers\GroupController;
use App\Controllers\HomeController;
use App\Controllers\NotificationController;
use App\Controllers\PageController;
use App\Controllers\PeopleController;
use App\Controllers\PostController;
use App\Controllers\SavedController;
use App\Controllers\SearchController;
use App\Controllers\SettingsController;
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
// Global Search API (JSON)
// -----------------------------------------------------------------------------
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

// Real-time Direct Messenger API (JSON)
$router->get('/api/messages/contacts', [PeopleController::class, 'messagesContacts'])
    ->middleware('AuthMiddleware');
$router->get('/api/messages/:id', [PeopleController::class, 'conversation'])
    ->middleware('AuthMiddleware');
$router->post('/api/messages/:id', [PeopleController::class, 'sendDirectMessage'])
    ->middleware('AuthMiddleware')
    ->middleware('CsrfMiddleware');
