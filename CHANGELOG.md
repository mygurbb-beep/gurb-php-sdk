# Changelog

This package tracks [`@gurb/server`](https://github.com/mygurbb-beep/gurb-typescript-sdk)
version for version. The two SDKs are written against one route contract and are meant to be
interchangeable on the wire, so `gurb/sdk` **0.3.0** and `@gurb/server` **0.3.0** speak the same
API — same paths, same request bodies, same local guards, same error codes.

0.4.0 matches `@gurb/server` 0.4.0 on the wire: both community-creation endpoints send exactly
`{"name":…,"slug":…}`, and both SDKs validate the slug locally before sending. The two differ
only in call-site shape, which is language idiom rather than contract —
`create(name:, slug:)` in PHP against `create({ name, slug })` in TypeScript. PHP additionally
reports *which* slug rule failed instead of one combined message, and counts the name limit in
code points rather than UTF-16 units.

> **Known discrepancy — do not publish until this is resolved.** The git tags in this repository
> read `1.0`, `1.1` and `1.2`, and they do not line up with the releases documented below.
>
> - `1.0` and `1.1` predate the alignment above and name the releases documented here as 0.1.0
>   and 0.2.0. A `1.x` tag also promises a stable API that neither SDK is offering yet.
> - **`1.2` points at commit `b9a945b`, the same commit as `1.0`.** That commit is not an ancestor
>   of the current branch and predates every release described here — it has no admin client, no
>   permissions, no bulk membership and none of the 0.3.0 content sections. Anyone resolving
>   `gurb/sdk:1.2` from Packagist would get code older than `1.1`.
>
> The tags want re-cutting as `0.1.0`, `0.2.0` and `0.3.0` against the commits they actually
> describe, before anything is published.

## 1.12.0

Matches `@gurb/server` 1.12.0 on the wire (same paths, bodies, local guards and error codes).

### Added — group categories (feat/group-categories)

- `groups->categories()` — the community's group categories in the admin's order, empty ones included.
- `Group::$categoryId` — `null` means no category.
- `categoryId` in the arrays of `groups->create()` and `groups->update()`; `null` on update takes the group out.
- `GurbErrorCode::GROUP_CATEGORY_NOT_FOUND` (400): the id is not a category of this community.
- Model: `Gurb\Model\GroupCategory`.

### Added — deputy community admin

- `CommunityRole::DeputyAdmin`; `members->setRole()` and `BulkMemberInput` accept it.
- `members->setRole($id, $role, expectedRole: CommunityRole::DeputyAdmin)` — required to move a deputy to another role.
- Error codes `ROLE_CHANGE_CONFIRM_REQUIRED`, `MEMBER_ROLE_CHANGED_MEANWHILE`, `LAST_ADMIN` (409) and
  `OWNER_PROTECTED` (403).

### Added — posts in review and moved content

- Error codes `POST_IN_REVIEW` (409: commenting on or liking a post that waits for review, or deleting
  somebody else's) and `MOVED_CONTENT_NOT_EDITABLE` (403).
- `Tweet::$dateOnly`, `Comment::$dateOnly` and `CommentAuthor::$isCommunity`: `true` only on content moved from
  another platform, `false` everywhere else.

### Changed

- The permission catalogue is regenerated from the platform: 64 permissions (was 48), with the
  `DEPUTY_ADMIN` defaults.
- `MemberPermissions::role()` returns `CommunityRole::Admin` for an admin. The server has always sent
  `COMMUNITY_ADMIN`, so it used to return `null`.
- `Permissions::impliedBy()` / `effectiveFor()`: `manage` covers `create`, `moderate` and `edit`, no longer every
  verb. Otherwise a moderator would appear to hold the admin-only `membership_packages:grant_free`.
- `OWNER_PROTECTED` and `MOVED_CONTENT_NOT_EDITABLE` used to arrive as `FORBIDDEN_SURFACE`, and the four 409
  codes as `UNKNOWN`.

### Fixed — permission names

`Permission::` and the examples used names the server does not know: `updatePermissions()` with one of them
answered 400, and `can()` was always false. There is now one constant per id of the catalogue (64), named after
it: `Permission::POSTS_CREATE` is `posts:create`.

- Five old constants had one exact id. They stay, marked `@deprecated`, and now carry that id, so a grant that
  used to fail can now succeed: `CREATE_POST`, `CREATE_EVENT`, `CREATE_BLOG`, `CREATE_ALBUM`, `MANAGE_API_KEYS`.
- The other nineteen have no exact id. They stay, marked `@deprecated`, with their old value, so existing code
  loads and gets the same 400 as before. They are not pointed at a wider permission on purpose.
- `Permission::KNOWN_PERMISSIONS` holds the 64 ids only, none of the old names.
- An old name written as a string (`'CREATE_POST'`) still gets the 400.

| Old name | Now |
|---|---|
| `CREATE_POST` | `posts:create` |
| `CREATE_EVENT` | `calendar:create` (also manages the event categories) |
| `CREATE_BLOG` | `blogs:create` (also manages the blog categories) |
| `CREATE_ALBUM` | `albums:create` |
| `MANAGE_API_KEYS` | `api_keys:manage` (admins only, cannot be granted) |
| `EDIT_ANY_POST`, `DELETE_ANY_POST` | no exact id. `posts:moderate` edits, deletes **and** hides |
| `EDIT_ANY_EVENT`, `DELETE_ANY_EVENT` | no exact id. `calendar:moderate` edits, deletes **and** hides |
| `EDIT_ANY_BLOG`, `DELETE_ANY_BLOG` | no exact id. `blogs:moderate` edits, deletes, hides **and** manages the sections |
| `EDIT_ANY_ALBUM`, `DELETE_ANY_ALBUM` | no exact id. `albums:moderate` edits, deletes **and** hides |
| `MODERATE_CONTENT` | no exact id. One per section: `posts:moderate`, `group_posts:moderate`, `calendar:moderate`, … |
| `REMOVE_MEMBERS`, `RESTRICT_MEMBERS`, `APPROVE_JOIN_REQUESTS`, `INVITE_MEMBERS`, `VIEW_REPORTS` | no exact id. All of them are part of `users:moderate`, which gives them together |
| `ASSIGN_ROLES`, `MANAGE_PERMISSIONS` | no exact id. Part of `users:manage` (admins only, cannot be granted) |
| `EDIT_COMMUNITY_SETTINGS` | no exact id. `settings:manage` is wider |
| `VIEW_ANALYTICS` | no exact id. `dashboard:view` also shows pending decisions and the subscription state |
| `UPLOAD_MEDIA` | nothing replaces it |

Everything here is live on Gurb production since 2026-12-30.

## 1.11.0

Matches `@gurb/server` 1.11.0 on the wire (same paths, bodies, local guards and error codes).

### Added — partner profile fields (feat/partner-profile-fields)

- `Gurb\Input\MemberProfileInput` (`bio` ≤ 200, `jobTitle` ≤ 200, `company` ≤ 200, `industry` ≤ 200,
  `city` ≤ 100, `phone`, `whatsapp` ≤ 50, `social`) and `Gurb\Input\MemberSocialLinks`
  (`linkedin`, `x`, `instagram`, `facebook`, `youtube`, `tiktok`, `snapchat`, `telegram`, ≤ 500 each).
- `BulkMemberInput` gains `?MemberProfileInput $profile = null`; `GurbClient::createEmbedSession()` gains
  `?MemberProfileInput $profile = null` (last named argument — existing calls are unchanged).
- A `null` argument is omitted (field untouched); `''` clears. A field the member edited in Gurb is kept;
  directory privacy is never written.
- An invalid value fails that bulk ROW with `VALIDATION_ERROR`; on `createEmbedSession` the field is dropped
  and the sign-in goes ahead. No local guard: the server owns the limits.
- `members->bulkUpsert()` with a profile needs `users:manage` on the key.

Requires a Gurb backend with feat/partner-profile-fields deployed. Stacked on 1.10.0 (feat/event-guests),
which is not tagged yet. Do not tag before both are live in production.

## 1.10.0

Matches `@gurb/server` 1.10.0 on the wire (same paths, bodies, local guards and error codes).

### Security — an id can no longer change which route a call reaches

Every id goes into the URL as one encoded path segment, but `rawurlencode` keeps «.»: an id of `..` was
collapsed by the HTTP client into a different route sent with the same key
(`sdk/events/../registrations/…`), and an empty id turned `$client->members->get('')` into the members list. Every
request now refuses a path segment that is empty, `.` or `..` with a local `VALIDATION_ERROR`
(status 0) before anything is sent — one guard for every method, in both SDKs. No route was
reachable this way at the time; an id that merely contains dots (`e.1`, `...`) is unaffected.

### Added — event registration: guests, approval and questions (feat/event-guests)

«تسجيل الزوار في الفعاليات» — the organiser's surface. The visitor's own flow is browser-only on
Gurb's shared event page and is not in this SDK.

- `$gurb->events->listRegistrations($eventId, $status = null)` → `GET /api/sdk/events/{id}/registrations`
  — «طلبات التسجيل»: members and guests (`isGuest`) who registered, their `answers` and the decision.
  `$status`: 'PENDING' (the server's default), 'GOING', 'DECLINED' or 'ALL'. Returns
  `EventRegistrationList` (`items` of `EventRegistration`, `counts` per status).
- `$gurb->events->approveRegistration($eventId, $userId)` →
  `POST /api/sdk/events/{id}/registrations/{userId}/approve` — PENDING → GOING; returns 'GOING'.
- `$gurb->events->declineRegistration($eventId, $userId, $reason = null)` →
  `POST /api/sdk/events/{id}/registrations/{userId}/decline` — PENDING → DECLINED; returns 'DECLINED'.
  No reason, no body.
- `events->create()` / `update()` accept `guestRegistration`, `approvalGuests`, `approvalMembers` and
  `registrationQuestions` (the join-form document, questions only); `Model\Event` gains them as
  nullable properties (null when the response does not carry them).
  `guestRegistration` works on free AND paid events: on a paid one the visitor pays the ticket price
  on the shared page and returns to it with the ticket. Approval stays free-only.
- Local guard (no request sent): an unknown status filter.
- `GurbErrorCode`: `REGISTRATION_NOT_PENDING`, `EVENT_FULL`, `EVENT_NOT_BOOKABLE`,
  `APPROVAL_REQUIRES_FREE_EVENT`,
  `EVENT_REGISTRATION_SETTING_INVALID` (a setting that is not true/false) — none retryable.

Requires a Gurb backend with feat/event-guests deployed — that branch adds the `/api/sdk` routes above
(`src/sdk/routes/event-registrations.sdk.routes.ts`) and the four settings on `POST|PATCH /api/sdk/events`.
Do not tag before it is live in production.

## 1.9.0

Matches `@gurb/server` 1.9.0 on the wire (same paths, bodies, local guards and error codes).

### Added — event reminders and content invitations

- `$gurb->events->sendReminder($eventId, ['email', 'push', 'inApp'])` → `POST /api/sdk/events/{id}/reminders` —
  «إرسال تذكير»: remind the event's attendees now. The key's owner needs `calendar:manage` or
  `calendar:moderate`; one manual reminder per event per 10 minutes. Returns `EventReminderResult`.
- `$gurb->contentInvitations->create($type, $id, $inviteeIds, $message)` → `POST /api/sdk/content-invitations`
  and `->listMine($type, $id)` → `GET /api/sdk/content-invitations/mine` — «دعوة للمشاهدة» for a blog
  post, an album or an event. Needs the item section's manage or moderate permission
  (`INSUFFICIENT_PERMISSION` otherwise). Returns `ContentInvitationsResult` (`invited`, `skipped` with SELF /
  ALREADY_INVITED / UNAVAILABLE).
- Local guards (no request sent): an empty or unknown channel; a section other than blog / album / event.
- `GurbErrorCode`: `EVENT_REMINDER_COOLDOWN`, `EVENT_NOT_REMINDABLE`, `EVENT_ALREADY_STARTED`,
  `EVENT_REMINDER_NO_RECIPIENTS`, `INVITES_DAILY_LIMIT`, `RESTRICTION_BLOCKED` — none retryable.

### Added — reminder audience, invitation channels, four more sections (feat/invite-reminder-audience)

Folded into 1.9.0 because 1.9.0 was never published. Every new argument is optional and last, so a
call written against the first draft behaves the same.

- `sendReminder($eventId, $channels, $audience = 'going', $userIds = [], $message = null)` — 'going'
  (the confirmed), 'interested', 'all' (every approved member) or 'members' (1–200 `$userIds`;
  non-members dropped). `EventReminderResult` gains `audience`.
- `contentInvitations->create(..., $message, $channels = null)` — null → the server's default, push +
  bell. Sections gain 'tweet', 'project', 'project2', 'consultant'. `ContentInvitationsResult` gains
  `channels` and `emailQueued`.
- Local guards: an unknown audience; 'members' without user ids; an empty or unknown invitation channel.
- `GurbErrorCode`: `INVITE_CHANNEL_INVALID`, `REMINDER_AUDIENCE_INVALID`, `REMINDER_MEMBERS_REQUIRED`,
  `REMINDER_MEMBERS_TOO_MANY`, `REMINDER_MESSAGE_TOO_LONG`.

Requires a Gurb backend with feat/remind-invite AND feat/invite-reminder-audience deployed (the second
includes `migrate-widen-content-invitation-types` — without it the four new sections answer 500).

## 1.8.0

Matches `@gurb/server` 1.8.0 on the wire. (`@gurb/embed` 1.8.0 was a browser-only release with nothing
for PHP to match.)

### Added — partner events (Gurb Partner Sign-In, events contract v1)

`GurbPartnerEvents` builds and sends the signed events a **host** site uses to keep a Gurb community in
step with its own members: `accessChanged`, `sessionRevoked`, `memberUpdated`, `memberDeleted`,
`snapshot` (pages of ≤ 500 under one `snapshot_id`) and `ping`. A built `PartnerEvent` is plain data
(`toArray()` / `fromArray()`) for the host's outbox; `send()` re-signs with a fresh timestamp and
returns a `PartnerSendResult` (`delivered` / `rejected` / `retry`) without ever retrying itself.

- Keyed by the community's **events secret** (`whsec_…`); an API key is refused at construction.
  Two secrets during a rotation.
- Standard Webhooks signing with `hash_hmac` — no new dependency; pinned by the same test vector as
  the TypeScript SDK, produced with the `standardwebhooks` library Gurb's receiver verifies with.
- Builders apply the receiver's limits and refuse locally like every other guard:
  `GurbApiException`, `VALIDATION_ERROR`, status 0. Invalid UTF-8 is refused (PHP's form of the
  broken Unicode the TypeScript SDK checks for). Lengths count characters without needing ext-mbstring.

### Added — Partner Sign-In error codes

`GurbErrorCode::JOIN_THROUGH_HOST_ONLY`, `HOST_MEMBER_BLOCKED`, `MEMBER_NOT_ACTIVE`,
`ACCOUNT_NOT_USABLE`, `EXTERNAL_IDENTITY_MANUAL_LINK_REQUIRED`, `EXTERNAL_IDENTITY_INVALID_INPUT`.

### Fixed — a refusal whose code is only in `code` mapped to a generic one

`GurbApiException::fromResponse()` now reads `error`, then `code` — still only ever a code this SDK
knows.

## 1.6.0

Matches `@gurb/server` 1.6.0 on the wire — the first release of the TypeScript SDK
published to npm, and the release that brings the two back into version-for-version step.

### Fixed

- **`buildEmbedUrl()` pointed at a route that does not exist.** It built
  `/embed/{slug}/{section}#t=…`; the page that answers the handshake lives at `/embed` and
  reads a fragment key named `token`. So the URL named a missing route *and* a key nothing
  reads, and a frame built from it stayed blank with nothing in it to explain why.

  `EmbedSnippet::iframe()` on the same object already emitted the correct shape, so the two
  methods disagreed with each other. The tests did not catch it because they asserted the
  string the method produced rather than the shape the page consumes — the only kind of
  assertion that can be both passing and useless.

  ```php
  $gurb->buildEmbedUrl(null, EmbedSection::Tweets, $token);
  // https://mygurb.com/embed#token=…&section=tweets
  ```

  **`$slug` is now nullable and ignored**, kept only so existing call sites keep compiling.
  The token's server-side envelope already carries the communityId, so a slug in the path
  could only agree with it or contradict it, and there is no useful behaviour for the
  contradiction. `section` is omitted entirely for `EmbedSection::Community`, because
  absence means the community home — which is where an arriving member lands anyway.

  The new tests assert the *shape* — path, fragment key, section presence — and are the
  contract with `app/embed/page.tsx` in the Gurb web app and with the identical boundary
  tests in `@gurb/embed` and `@gurb/server`. Changing one requires changing the others in
  the same commit.

### Documentation

- The README claimed **"Tweets, events, blogs and albums are read-only through this SDK"**
  under "What you cannot do, on purpose". That stopped being true in 1.5.0 and is replaced
  by what is genuinely still out: file uploads, and granting an award or assigning a task.
- The `buildEmbedUrl()` example printed the broken URL above.

## 1.5.0

Every section Gurb has, plus the two things that decide who owns what you create.

### Added — the six missing sections

The SDK could read ten sections and write four. It can now write all of them, and reach two it
could not see at all.

- **`groups`, `consultants`, `projects`, `projects2`, `awards`** — `create`, `update`, `delete`.
- **`tasks`** — a whole section that was absent: `list`, `get`, `create`, `update`, `delete`.
- **`comments` and `likes`** — also absent, and the pair that matters most: an integration could
  display a community but nobody could respond to it. Comments hang off `tweets`, `blogs`, `albums`
  and `events`; likes off `tweets`, `blogs` and `albums` (events have no like route in Gurb).
- **Customization** — `community->getSettings()/updateSettings()`, `updateBranding()`,
  `getLegal()/updateLegal()`, plus `sidebar` and `advertisements`.

### Added — who founds a community

- **`communities->create(..., ownerEmail:)`.** By default a community is founded by whoever the key
  belongs to, and a platform key can only be minted by a super admin — so by default it belongs to
  the platform admin rather than to you. Naming yourself by e-mail makes that account the sole
  `COMMUNITY_ADMIN`. An account is created if none exists; an existing one is reused and never
  modified.
- **`$admin->me()`** — who this key acts for. Call it before anything irreversible: if
  `actsForIssuer` is true, everything you create will belong to somebody else.

### Added — embedding

- **`EmbedSection::Community`** — the community page itself in a frame, navigation and all, rather
  than a single chrome-less pane. Heights now default per shape: 900px for a community, 600px for a
  pane, because a community at 600px shows a navigation bar and little else in the moment before
  anything resizes, and that moment is when someone decides the integration is broken.
- **`EmbedSnippet::iframe()`** — a plain frame with no loader script, no CDN and nothing to load,
  for pages where a third-party script is unwelcome or a CSP forbids one. `render()` and
  `renderAsync()` are unchanged and still the right choice when you want auto-resize or a token
  fetched after page load.

### Behaviour worth knowing before you integrate

Every write uses **the same permission Gurb's own web app checks** — never stricter, never looser —
so the requirements differ per section and cannot be unified. A community admin who grants
`blogs:create` in the dashboard expects it to mean the same thing through an integration.

- **A plain member holds none of them.** `MEMBER` is an empty permission set in Gurb and publishing
  is a capability an admin grants, so a key whose owner was granted nothing reads everything and
  publishes nothing. That is correct, not a misconfiguration.
- **Comments and likes need no permission at all** — membership is the gate. They are the exception
  because they are what an ordinary member does.
- **Update and delete check authorship first.** Your key may always edit what it published and needs
  `*:manage` or `*:moderate` for anyone else's.
- **Feature gates are not permissions.** A plan lacking a section answers `403
  FEATURE_NOT_AVAILABLE` on every call to it, reads included. No grant fixes an entitlement.
- **Projects write `name` and read `title`.** Reading a project and posting it straight back fails.
- **`POST /tasks` does not accept `status`** — every task starts `PENDING` — and the date field is
  `dueAt`.
- **Settings updates must send only the keys you mean to change.** The server merges deeply for
  `pageVisibility` only; any other key you include replaces its counterpart wholesale. Never
  round-trip a read blob.
- **Uploads are still unsupported everywhere.** An album is created empty, a tweet carries no
  attachment. They need storage-budget accounting this surface does not implement, and shipping them
  without it would let a community exceed the storage its plan pays for.

### Not exposed, deliberately

Granting an award (it writes recipient rows and publishes every recipient's identity in a webhook),
task assignment (its notification fan-out lives outside the service, and one call can address the
whole community), project requests (a different table with a different authorization model), and the
platform's own footer, help and legal pages (public tables with no community column — a community
key writing them would be a cross-tenant write).

## 0.5.0

Matches `@gurb/server` 0.5.0 on the wire. The server side of bulk membership and
embed sessions, and a way to create the account that owns a community.

### Added

- **`AdminCommunitiesResource::create()` takes an optional third argument,
  `?ExternalOwner $owner`.** A person your identity provider vouches for founds
  the community, instead of the credential that made the call.

  ```php
  $community = $admin->communities->create(
      name: 'نادي القراءة',
      slug: 'book-club',
      owner: new ExternalOwner(
          provider: 'okta',
          externalUserId: $oktaSub,
          email: $email,
          emailVerified: true,
      ),
  );

  if ($community->owner?->linkedExistingAccount()) {
      // An account that already had a history is now reachable through Okta.
      // Gurb has e-mailed its owner. If you did not expect this, investigate.
  }
  ```

  `ExternalOwner::$emailVerified` has **no default**, deliberately: it decides
  whether an incoming identity may join an account that already exists, and a
  default would let a caller reach that branch without having thought about it.
  Say `false` if unsure — the cost is a refusal, not a takeover.

- `Gurb\Model\CommunityOwner`, reachable as `Community::$owner`, with
  `linkedExistingAccount()` and `createdNewAccount()`.

- **`MembersResource::bulkUpsert()` and `GurbClient::createEmbedSession()` now
  have endpoints behind them.** Both were published in 0.2.0 against a server
  that did not implement them. No call-site changes — they simply stop 404ing.

### Same rules as the TypeScript SDK

Identity binds on **(namespace, externalUserId)**, never on e-mail. Only
`create(owner:)` can attach to a pre-existing Gurb account, and only under four
conditions the server enforces; `bulkUpsert()` and `createEmbedSession()` carry
no provider and never can. Banned members are refused; members who LEFT are
re-admitted (and admin removal also records `LEFT`, so ban rather than remove
when it must stick); `role` applies on creation only; bulk imports fire no
webhook and send no notifications. The full list is in `@gurb/server`'s
CHANGELOG for 0.5.0 — the two SDKs describe one contract and neither is
authoritative over the other.

## 0.4.0

Community creation narrowed to what the endpoint actually honours.

### Changed

- **BREAKING — `AdminCommunitiesResource::create()` has a new signature.**

  ```php
  // before
  $admin->communities->create(new CreateCommunityInput(name: 'مجتمع', slug: 'club', type: 'PUBLIC'));
  // after
  $admin->communities->create(name: 'مجتمع', slug: 'club');
  ```

  Two arguments, both required, and the request body is now exactly
  `{"name":…,"slug":…}`. `POST /api/admin/sdk/communities` decides visibility itself
  (PRIVATE) and takes the owner from the credential, so `description`, `type` and
  `ownerUserId` are no longer sent — and are no longer accepted, rather than accepted
  and discarded. A parameter that is silently dropped is worse than one that does not
  exist: a caller who passes `type: 'PUBLIC'`, gets a private community and no error
  has been lied to by an API that looked like it was listening.

  There is no deprecation period because there is no compatible middle: the old
  signature took one object, the new one takes two scalars, so every call site is a
  compile-time failure rather than a silent behaviour change. That is the intended
  outcome.

### Added

- Client-side validation of both fields, raising the usual local-validation failure
  (`VALIDATION_ERROR`, status `0`, nothing sent) with a message that **names the rule**:
  - `slug` — lowercase letters, digits and hyphens only; 3–50 characters; no leading or
    trailing hyphen; no consecutive hyphens. An uppercase slug is told the lowercase form
    it should have used, because that is the mistake people actually make.
  - `name` — required, not whitespace-only, valid UTF-8, at most 100 characters **counted
    as characters and not bytes**. `strlen('نادي')` is 8, not 4; measuring bytes would
    reject an ordinary 60-character Arabic name for being "over 100", a limit that
    misfires only in the language the product is used in.
- `AdminCommunitiesResource::SLUG_MIN_LENGTH`, `SLUG_MAX_LENGTH` and `NAME_MAX_LENGTH`,
  so callers can pre-validate a form against the same numbers instead of copying them.

### Fixed

- **Malformed UTF-8 in any request body escaped the SDK as a raw `JsonException`.**
  `Internal\Requester` encodes with `JSON_THROW_ON_ERROR` and nothing caught it, so a
  latin-1 display name pulled from an old table into a 500-row `bulkUpsert` took the batch
  down with an exception outside the one type this library asks you to catch. It is now a
  `GurbApiException` — `VALIDATION_ERROR`, status `0`, nothing sent — with a message naming
  the usual cause. Found while mutation-testing the new name validation, and it predates
  this release; every write path was affected, not just community creation.

- **BREAKING — `CreateCommunityInput` lost `description`, `type` and `ownerUserId`**, and now
  carries a name and a slug only. It feeds `$gurb->requestCommunityCreation()`, so
  `POST /api/sdk/community-requests` narrowed with the direct-creation path rather than
  drifting apart from it. Both community-creation endpoints now take the same two fields.

  `CommunityRequest::$description` is **kept** on the way back. A response field is not a
  request field: requests filed before this release carry a description and the server
  still returns it, so removing it from the model would discard data that exists.

### Known risk

The slug rules are a client-side copy of a server-side rule, and a copy is wrong the moment
the original relaxes. If the platform ever widens what a slug may contain — underscores,
unicode, shorter minimums — this SDK will refuse slugs the platform would accept, and no
server-side change can fix it. Widen it here in the same release. The trade was taken
because a URL grammar changes about as often as URLs do, and the alternative is a
round-trip to learn you typed a capital letter.

## 0.3.0

Every content section the platform serves.

### Added

- `$gurb->groups`, `$gurb->consultants`, `$gurb->projects`, `$gurb->projects2` and
  `$gurb->awards`, alongside the existing `blogs` listing — eleven sections in total,
  matching the backend's public `/api/sdk` surface. All paginate with
  `list(page:, limit:)` and return `Paginated` exactly as the older sections do.
- Value objects `Group`, `Consultant`, `Project` and `Award`.
- `Gurb\Resource\Projects2Resource` beside `ProjectsResource`. **`projects2` is a
  parallel module, not a newer version** — a community may run either or both, and
  nothing in a response says which. Both endpoints are exposed rather than the SDK
  guessing, because a client that silently read only one would return an empty list
  for half the platform and it would look like "no projects" rather than "wrong
  module". If you do not know which a community uses, read both and merge; they
  publish the same `Project` shape.

### Notes on two fields that are always null

- **`Consultant::$title`** has no backing column. The underlying table models an
  offered *service*, not a person — which is also why `specialties` comes from a
  relation rather than a field. The field stays in the shape so the contract need not
  change when a title column arrives. This SDK will not invent a source for it:
  falling back to `displayName` would produce a value that looks authored and is not.
- **`Award::$awardedAt`** is null because `awards` is the *catalogue* of medals a
  community defines. When a medal was granted belongs to the grant
  (`award_recipients`), not to the definition. Real timestamps need a separate
  `awards/{id}/recipients` resource, which would publish member identities and so was
  not added silently.

Both decode to `null` and never to `''`, and there are tests pinning that: `""` reads
as "there is a value and it is blank" where `null` reads as "there is nothing here",
and a consumer checking `!== null` branches differently on each.

`Group::$isPrivate` is published as a field rather than filtered on: an SDK caller acts
for the community and may legitimately list its private groups. Filtering would have
made the field a constant `false` — and would have handed back half a list with nothing
in the response to say so. Deciding what to render is the caller's job.

### Changed

- `Internal\Decode::bool()` has its first caller (`Group::$isPrivate`); it was
  previously unreferenced. It defaults to `true` there, because every fallback in this
  SDK errs safely and for visibility "safe" means closed.

## 0.2.0

Administration, permissions and bulk membership.

### Added

- **`GurbAdminClient`** — platform administration behind a separate credential
  (`gurb_sa_<id>_<secret>`). Create communities, decide on requests, mint and revoke
  community keys. Deliberately a separate class rather than extra methods on `GurbClient`:
  `communities->create()` should not be something you reach by autocompleting from a client
  you built for reading a feed.
- **Community creation by approval** — `GurbClient::requestCommunityCreation()` and
  `CommunityResource::requestCreation()` file a request; a platform admin approves or rejects it.
  A rejection reason is required. `CommunityRequestsResource` reads back the verdict.
- **Per-member permissions** — `members->getPermissions()`, `members->updatePermissions()`
  (grants and revocations in one request), `members->setRole()`, `members->remove()`.
- **Bulk membership** — `members->bulkUpsert()`, matched on `externalUserId` so a re-run is
  a sync rather than a duplicate import. Row failures are reported in `BulkMemberResult::$failed`,
  not thrown. `MembersResource::BULK_MEMBER_LIMIT` is public so callers can chunk against it.
- New value types: `CommunityRequest`, `MemberPermissions`, `ApiKeySummary`, `ApiKeyWithSecret`,
  `BulkFailure`, `BulkMemberResult`.
- New inputs: `CreateCommunityInput`, `BulkMemberInput`.
- New enums: `CommunityRole` (no `SuperAdmin` case, so no API call can ask for a platform role),
  `CommunityRequestStatus`, `ApiKeyScope`. `Permission` is deliberately a class of string
  constants rather than an enum — the platform's catalogue grows, and using a permission added
  last week must not require upgrading this package first.
- `GurbApiException::localValidation()`, so every guard that fires before an HTTP call produces
  one identical shape: `VALIDATION_ERROR`, status `0`, not retryable.
- `LICENSE` (MIT).

### Changed

- The two credential shapes are now mutually exclusive and each client rejects the other's key
  **at construction**, with a message naming the mistake rather than a generic "malformed key".
  `ApiKey::assertValid()` gained `assertValidAdmin()` beside it; the single pattern of 0.1.0 became
  two that cannot both match one string.
- `Internal\Requester` carries `PATCH` and `DELETE` alongside `GET` and `POST`. Nothing else about
  it forked: the same header, the same error mapping, the same envelope unwrapping. A verb is not
  a reason to duplicate a transport.
- `Internal\Requester` now also **owns the choice of default transport**, instead of each client
  constructing its own. That mirrors the TypeScript SDK, where `Transport` owns both
  `options.fetch ?? globalThis.fetch` and the check that one exists. Two clients picking their own
  default is how the community and admin surfaces start behaving differently — and a difference in
  how a request is authenticated is a security difference, not a style difference.
- `GurbClient` no longer keeps its own copy of the base URL; `buildEmbedUrl()` and
  `embedSnippet()` read it from the requester, so a trailing slash is normalised in one place.

### Fixed

- **A missing `ext-curl` escaped the SDK as a raw `TransportException`.** `CurlHttpClient` was
  constructed by the client itself, before any `Requester` existed to catch it, so an app on a
  machine without curl met an uncaught `RuntimeException` — despite `TransportException` being
  documented as never escaping and the README promising "exactly one thing to catch". It is now a
  `GurbApiException` with `code() === 'NETWORK_ERROR'` and `status() === 0`, which is the answer
  the TypeScript SDK gives when there is no `fetch`.
- **A whitespace-only response body decoded to an empty payload instead of failing.** The
  emptiness check trimmed first, so a blank page from a proxy or a WAF produced a `Community` with
  an empty id and a `PRIVATE` visibility it had never asserted. The TypeScript SDK reads
  `text.length > 0 ? JSON.parse(text) : {}` — `""` is an empty payload and `"  "` is a parse
  failure — and PHP now agrees. A truly empty body is still fine, which is what a `DELETE` returns.

## 0.1.0

Initial release: typed community client and embed handoff.

- `GurbClient` with `community->get()` and paginated `tweets`, `events`, `blogs`, `albums`,
  `members`. No method takes a `$communityId` — the key is the scope.
- `Paginated`, iterable and countable, over the
  `{ items, page, limit, total, hasMore }` envelope.
- `createEmbedSession()` and `buildEmbedUrl()`, which puts the single-use token in the URL
  **fragment** so it never reaches an access log or a `Referer` header. There is no `$role`
  parameter and no field for one on the wire: a leaked key can create fake members, never
  moderators.
- `Embed\EmbedSnippet` — the PHP half of `@gurb/embed`, printing the `<script>` and
  `GurbEmbed.mount({...})` block. It refuses to render anything starting with `gurb_`, and encodes
  with `JSON_HEX_TAG`/`HEX_AMP`/`HEX_APOS`/`HEX_QUOT` so a slug or token cannot close the script
  block and inject markup. (The TypeScript repo shipped the equivalent XSS in its example mock and
  fixed it in 0.2.0; this SDK never had the defect.)
- `GurbApiException` with stable `code()`, `status()`, `requestId()` and `isRetryable()`.
  Unrecognised backend error strings never become a `code()`.
- `Http\HttpClient` as a one-method interface, with `CurlHttpClient` by default and
  `Psr18HttpClient` as an optional adapter — so installing this SDK drags no HTTP stack into your
  dependency tree.
