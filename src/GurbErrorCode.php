<?php

declare(strict_types=1);

namespace Gurb;

/**
 * Stable, machine-readable error codes.
 *
 * Plain string constants rather than a PHP enum: `$e->code()` is compared against
 * literals in host code and appears in logs, and an enum would force every
 * consumer to import this class to write a comparison. The constants are here
 * for discoverability and typo-safety, not as a required vocabulary.
 *
 * Backend messages are English by project convention; consumers own translation.
 */
final class GurbErrorCode
{
    public const INVALID_API_KEY = 'INVALID_API_KEY';
    public const API_KEY_REVOKED = 'API_KEY_REVOKED';
    public const FORBIDDEN_SURFACE = 'FORBIDDEN_SURFACE';
    public const INSUFFICIENT_SCOPE = 'INSUFFICIENT_SCOPE';
    public const FEATURE_NOT_AVAILABLE = 'FEATURE_NOT_AVAILABLE';
    public const NOT_FOUND = 'NOT_FOUND';
    public const RATE_LIMITED = 'RATE_LIMITED';
    public const VALIDATION_ERROR = 'VALIDATION_ERROR';
    /** The categoryId sent for a group is not a category of this community (1.12.0). */
    public const GROUP_CATEGORY_NOT_FOUND = 'GROUP_CATEGORY_NOT_FOUND';

    // Partner Sign-In (1.8.0) — refusals in a community that admits members only through its host site.
    /** The community admits members only through its host site, and this key is not the host's. */
    public const JOIN_THROUGH_HOST_ONLY = 'JOIN_THROUGH_HOST_ONLY';
    /** The host blocked this member (an access event or the nightly snapshot): show "membership inactive". */
    public const HOST_MEMBER_BLOCKED = 'HOST_MEMBER_BLOCKED';
    /** The member was removed or banned in this community. */
    public const MEMBER_NOT_ACTIVE = 'MEMBER_NOT_ACTIVE';
    /** The Gurb account behind this member is deactivated or expired. */
    public const ACCOUNT_NOT_USABLE = 'ACCOUNT_NOT_USABLE';
    /** A competing request claimed the same identity at the same moment — retry once. */
    public const EXTERNAL_IDENTITY_MANUAL_LINK_REQUIRED = 'EXTERNAL_IDENTITY_MANUAL_LINK_REQUIRED';
    /** The identity in the request cannot be acted on (bad externalUserId / email). */
    public const EXTERNAL_IDENTITY_INVALID_INPUT = 'EXTERNAL_IDENTITY_INVALID_INPUT';

    // Event reminders + content invitations (1.9.0). None of these is helped by retrying now.
    /** A manual reminder for this event went out less than 10 minutes ago. */
    public const EVENT_REMINDER_COOLDOWN = 'EVENT_REMINDER_COOLDOWN';
    /** The event is a draft, cancelled or completed. */
    public const EVENT_NOT_REMINDABLE = 'EVENT_NOT_REMINDABLE';
    /** The event has already started. */
    public const EVENT_ALREADY_STARTED = 'EVENT_ALREADY_STARTED';
    /** Nobody is attending the event yet. */
    public const EVENT_REMINDER_NO_RECIPIENTS = 'EVENT_REMINDER_NO_RECIPIENTS';
    /** The key's owner sent 100 invitations in the last 24 hours. */
    public const INVITES_DAILY_LIMIT = 'INVITES_DAILY_LIMIT';
    /** The key's owner is restricted (suspended, or blocked from posting) in this community. */
    public const RESTRICTION_BLOCKED = 'RESTRICTION_BLOCKED';
    /** `channels` on an invitation is empty or holds an unknown value. */
    public const INVITE_CHANNEL_INVALID = 'INVITE_CHANNEL_INVALID';
    /** A reminder's audience is not going / interested / all / members. */
    public const REMINDER_AUDIENCE_INVALID = 'REMINDER_AUDIENCE_INVALID';
    /** audience 'members' with no user ids. */
    public const REMINDER_MEMBERS_REQUIRED = 'REMINDER_MEMBERS_REQUIRED';
    /** More than 200 user ids. */
    public const REMINDER_MEMBERS_TOO_MANY = 'REMINDER_MEMBERS_TOO_MANY';
    /** The reminder message is over 300 characters. */
    public const REMINDER_MESSAGE_TOO_LONG = 'REMINDER_MESSAGE_TOO_LONG';
    /** audience 'all' — the community already sent 3 such reminders in the last 24 hours. */
    public const REMINDER_BROAD_DAILY_LIMIT = 'REMINDER_BROAD_DAILY_LIMIT';

    // Event registrations (1.10.0). None of these is helped by retrying now.
    /** The registration is not waiting for a decision (already approved, declined or cancelled). */
    public const REGISTRATION_NOT_PENDING = 'REGISTRATION_NOT_PENDING';
    /** Approving it would exceed the event's capacity (or jump the waitlist). */
    public const EVENT_FULL = 'EVENT_FULL';
    /** The event is not open for booking (draft, cancelled or ended). */
    public const EVENT_NOT_BOOKABLE = 'EVENT_NOT_BOOKABLE';
    /** 'approvalGuests' / 'approvalMembers' => true on a paid event. */
    public const APPROVAL_REQUIRES_FREE_EVENT = 'APPROVAL_REQUIRES_FREE_EVENT';
    /** A registration setting that is not true/false (e.g. 'approvalGuests' => 'yes'). */
    public const EVENT_REGISTRATION_SETTING_INVALID = 'EVENT_REGISTRATION_SETTING_INVALID';

    // Roles, review and moved content (1.12.0).
    /** The member is a deputy admin: send `expectedRole: CommunityRole::DeputyAdmin` to confirm the change. */
    public const ROLE_CHANGE_CONFIRM_REQUIRED = 'ROLE_CHANGE_CONFIRM_REQUIRED';
    /** Somebody else changed this member's role during the call — read the member again, then retry. */
    public const MEMBER_ROLE_CHANGED_MEANWHILE = 'MEMBER_ROLE_CHANGED_MEANWHILE';
    /** Only the community's founder can change the founder's role. */
    public const OWNER_PROTECTED = 'OWNER_PROTECTED';
    /** The community's only admin cannot be demoted — promote another member first. */
    public const LAST_ADMIN = 'LAST_ADMIN';
    /** The post is in review: no comments or likes yet, and only its author may delete it. */
    public const POST_IN_REVIEW = 'POST_IN_REVIEW';
    /** Moved from another platform, and the key's owner may not create such content today. */
    public const MOVED_CONTENT_NOT_EDITABLE = 'MOVED_CONTENT_NOT_EDITABLE';

    public const NETWORK_ERROR = 'NETWORK_ERROR';
    public const UNKNOWN = 'UNKNOWN';

    /**
     * Codes the backend is allowed to declare in its `error` field.
     *
     * NETWORK_ERROR and UNKNOWN are absent on purpose: those are produced by
     * this SDK, never received from the server.
     *
     * @var list<string>
     */
    public const DECLARABLE_BY_BACKEND = [
        self::INVALID_API_KEY,
        self::API_KEY_REVOKED,
        self::FORBIDDEN_SURFACE,
        self::INSUFFICIENT_SCOPE,
        self::FEATURE_NOT_AVAILABLE,
        self::NOT_FOUND,
        self::RATE_LIMITED,
        self::VALIDATION_ERROR,
        self::GROUP_CATEGORY_NOT_FOUND,
        self::JOIN_THROUGH_HOST_ONLY,
        self::HOST_MEMBER_BLOCKED,
        self::MEMBER_NOT_ACTIVE,
        self::ACCOUNT_NOT_USABLE,
        self::EXTERNAL_IDENTITY_MANUAL_LINK_REQUIRED,
        self::EXTERNAL_IDENTITY_INVALID_INPUT,
        self::EVENT_REMINDER_COOLDOWN,
        self::EVENT_NOT_REMINDABLE,
        self::EVENT_ALREADY_STARTED,
        self::EVENT_REMINDER_NO_RECIPIENTS,
        self::INVITES_DAILY_LIMIT,
        self::RESTRICTION_BLOCKED,
        self::INVITE_CHANNEL_INVALID,
        self::REMINDER_AUDIENCE_INVALID,
        self::REMINDER_MEMBERS_REQUIRED,
        self::REMINDER_MEMBERS_TOO_MANY,
        self::REMINDER_MESSAGE_TOO_LONG,
        self::REMINDER_BROAD_DAILY_LIMIT,
        self::REGISTRATION_NOT_PENDING,
        self::EVENT_FULL,
        self::EVENT_NOT_BOOKABLE,
        self::APPROVAL_REQUIRES_FREE_EVENT,
        self::EVENT_REGISTRATION_SETTING_INVALID,
        self::ROLE_CHANGE_CONFIRM_REQUIRED,
        self::MEMBER_ROLE_CHANGED_MEANWHILE,
        self::OWNER_PROTECTED,
        self::LAST_ADMIN,
        self::POST_IN_REVIEW,
        self::MOVED_CONTENT_NOT_EDITABLE,
    ];

    private function __construct()
    {
    }
}
