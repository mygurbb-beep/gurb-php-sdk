<?php

declare(strict_types=1);

namespace Gurb;

/**
 * The permission ids the platform defines, as constants.
 *
 * DELIBERATELY NOT AN ENUM, unlike CommunityRole next door. The two look like
 * the same kind of thing and are not:
 *
 *   - Roles are a short, closed set. A new one is rare and worth a release: the
 *     fourth, `DeputyAdmin`, came with 1.12.0.
 *   - Permissions are a *catalogue*. It grows — the platform is at 64 and
 *     counting — and a new one appears whenever a new module ships.
 *
 * If this were an enum, using a permission added last Tuesday would require
 * upgrading the SDK first, and every method here would take an argument that
 * cannot express the value the server is expecting. So permissions are plain
 * strings, and these constants exist for autocomplete and typo-safety, not as a
 * required vocabulary:
 *
 *     $gurb->members->updatePermissions($id, grant: [Permission::AI_ASSISTANT_USE]);
 *     $gurb->members->updatePermissions($id, grant: ['something:new']);  // also fine
 *
 * The server owns the real answer either way and rejects a name it does not
 * recognise, so nothing is lost by being permissive here.
 *
 * `Permissions` (plural) has the labels, the role defaults and which role each
 * permission may be granted to.
 */
final class Permission
{
    // User Management
    public const USERS_MANAGE = 'users:manage';
    public const USERS_MODERATE = 'users:moderate';
    public const MEMBERSHIP_CARDS_MANAGE = 'membership_cards:manage';
    public const MEMBERS_IMPORT = 'members:import';

    // Home Posts
    public const POSTS_MANAGE = 'posts:manage';
    public const POSTS_CREATE = 'posts:create';
    public const POSTS_MODERATE = 'posts:moderate';

    // Group Posts
    public const GROUP_POSTS_MANAGE = 'group_posts:manage';
    public const GROUP_POSTS_CREATE = 'group_posts:create';
    public const GROUP_POSTS_MODERATE = 'group_posts:moderate';

    // Calendar / Events
    public const CALENDAR_MANAGE = 'calendar:manage';
    public const CALENDAR_CREATE = 'calendar:create';
    public const CALENDAR_MODERATE = 'calendar:moderate';

    // Albums
    public const ALBUMS_MANAGE = 'albums:manage';
    public const ALBUMS_CREATE = 'albums:create';
    public const ALBUMS_MODERATE = 'albums:moderate';

    // Blogs
    public const BLOGS_MANAGE = 'blogs:manage';
    public const BLOGS_CREATE = 'blogs:create';
    public const BLOGS_MODERATE = 'blogs:moderate';

    // Groups
    public const GROUPS_MANAGE = 'groups:manage';
    public const GROUPS_CREATE = 'groups:create';
    public const GROUPS_MODERATE = 'groups:moderate';

    // Chat Groups
    public const CHAT_GROUPS_CREATE = 'chat_groups:create';

    // Projects
    public const PROJECTS_MANAGE = 'projects:manage';
    public const PROJECTS_CREATE = 'projects:create';
    public const PROJECTS_MODERATE = 'projects:moderate';
    public const PROJECTS_EDIT = 'projects:edit';

    // Projects 2
    public const PROJECTS2_MANAGE = 'projects2:manage';
    public const PROJECTS2_CREATE = 'projects2:create';
    public const PROJECTS2_MODERATE = 'projects2:moderate';
    public const PROJECTS2_EDIT = 'projects2:edit';

    // Notifications
    public const NOTIFICATIONS_MANAGE = 'notifications:manage';

    // Advertisements
    public const ADS_MANAGE = 'ads:manage';

    // Settings & Customization
    public const SETTINGS_MANAGE = 'settings:manage';
    public const HOMEPAGE_CUSTOMIZE = 'homepage:customize';
    public const LANDING_PAGE_MANAGE = 'landing_page:manage';
    public const JOIN_FORM_MANAGE = 'join_form:manage';
    public const MEMBERSHIP_PACKAGES_MANAGE = 'membership_packages:manage';
    public const MEMBERSHIP_PACKAGES_GRANT_FREE = 'membership_packages:grant_free';

    // Consultants
    public const CONSULTANTS_MANAGE = 'consultants:manage';

    // Tasks
    public const TASKS_MANAGE = 'tasks:manage';

    // Discovery
    public const DISCOVERY_MANAGE = 'discovery:manage';

    // Custom Domain & Email
    public const CUSTOM_DOMAIN_MANAGE = 'custom_domain:manage';
    public const CUSTOM_EMAIL_MANAGE = 'custom_email:manage';

    // Support Chat
    public const SUPPORT_CHAT_RESPOND = 'support_chat:respond';

    // Templates
    public const TEMPLATES_USE = 'templates:use';

    // Family Tree
    public const TREE_MANAGE = 'tree:manage';

    // Help Center
    public const HELP_CENTER_ACCESS = 'help_center:access';

    // AI Assistant
    public const AI_ASSISTANT_USE = 'ai_assistant:use';

    // Activity Heatmap
    public const ACTIVITY_HEATMAP_VIEW = 'activity_heatmap:view';

    // Awards
    public const AWARDS_MANAGE = 'awards:manage';
    public const AWARDS_MODERATE = 'awards:moderate';

    // Certificates
    public const CERTIFICATES_MANAGE = 'certificates:manage';
    public const CERTIFICATES_MODERATE = 'certificates:moderate';

    // Webhooks
    public const WEBHOOKS_MANAGE = 'webhooks:manage';

    // App Store
    public const APP_STORE_MANAGE = 'app_store:manage';

    // API Keys
    public const API_KEYS_MANAGE = 'api_keys:manage';

    // WhatsApp Gurb
    public const OKTA_CONNECT_ACCESS = 'okta_connect:access';

    // Community Dashboard
    public const DASHBOARD_VIEW = 'dashboard:view';

    // Billing
    public const BILLING_MANAGE = 'billing:manage';

    // Finance
    public const FINANCE_VIEW = 'finance:view';
    public const FINANCE_SETTINGS = 'finance:settings';
    public const FINANCE_PAID_EVENTS = 'finance:paid_events';
    public const FINANCE_PAYOUT = 'finance:payout';

    // ─── Old names, before 1.12.0 ────────────────────────────────────────────
    //
    // The server never knew the old values ('CREATE_POST', …) and answered 400.
    // These five have one exact id, so the constant stays and now carries it.

    /** @deprecated since 1.12.0, use POSTS_CREATE. */
    public const CREATE_POST = self::POSTS_CREATE;
    /** @deprecated since 1.12.0, use CALENDAR_CREATE. */
    public const CREATE_EVENT = self::CALENDAR_CREATE;
    /** @deprecated since 1.12.0, use BLOGS_CREATE. */
    public const CREATE_BLOG = self::BLOGS_CREATE;
    /** @deprecated since 1.12.0, use ALBUMS_CREATE. */
    public const CREATE_ALBUM = self::ALBUMS_CREATE;
    /** @deprecated since 1.12.0, use API_KEYS_MANAGE. */
    public const MANAGE_API_KEYS = self::API_KEYS_MANAGE;

    // These nineteen have no exact id. They keep the old value so that code using
    // them still loads: a grant answers 400 and can() is false, as before 1.12.0.
    // Never point one at a wider id, that would grant more than the name says.

    /** @deprecated since 1.12.0, the server does not know it: POSTS_MODERATE is wider: it edits, deletes and hides. */
    public const EDIT_ANY_POST = 'EDIT_ANY_POST';
    /** @deprecated since 1.12.0, the server does not know it: POSTS_MODERATE is wider: it edits, deletes and hides. */
    public const DELETE_ANY_POST = 'DELETE_ANY_POST';
    /** @deprecated since 1.12.0, the server does not know it: CALENDAR_MODERATE is wider: it edits, deletes and hides. */
    public const EDIT_ANY_EVENT = 'EDIT_ANY_EVENT';
    /** @deprecated since 1.12.0, the server does not know it: CALENDAR_MODERATE is wider: it edits, deletes and hides. */
    public const DELETE_ANY_EVENT = 'DELETE_ANY_EVENT';
    /** @deprecated since 1.12.0, the server does not know it: BLOGS_MODERATE is wider: it edits, deletes, hides and manages the sections. */
    public const EDIT_ANY_BLOG = 'EDIT_ANY_BLOG';
    /** @deprecated since 1.12.0, the server does not know it: BLOGS_MODERATE is wider: it edits, deletes, hides and manages the sections. */
    public const DELETE_ANY_BLOG = 'DELETE_ANY_BLOG';
    /** @deprecated since 1.12.0, the server does not know it: ALBUMS_MODERATE is wider: it edits, deletes and hides. */
    public const EDIT_ANY_ALBUM = 'EDIT_ANY_ALBUM';
    /** @deprecated since 1.12.0, the server does not know it: ALBUMS_MODERATE is wider: it edits, deletes and hides. */
    public const DELETE_ANY_ALBUM = 'DELETE_ANY_ALBUM';
    /** @deprecated since 1.12.0, the server does not know it: nothing replaces it. */
    public const UPLOAD_MEDIA = 'UPLOAD_MEDIA';
    /** @deprecated since 1.12.0, the server does not know it: USERS_MODERATE is wider: it holds all of member management. */
    public const INVITE_MEMBERS = 'INVITE_MEMBERS';
    /** @deprecated since 1.12.0, the server does not know it: USERS_MODERATE is wider: it holds all of member management. */
    public const REMOVE_MEMBERS = 'REMOVE_MEMBERS';
    /** @deprecated since 1.12.0, the server does not know it: USERS_MODERATE is wider: it holds all of member management. */
    public const APPROVE_JOIN_REQUESTS = 'APPROVE_JOIN_REQUESTS';
    /** @deprecated since 1.12.0, the server does not know it: part of USERS_MANAGE, which cannot be granted. */
    public const ASSIGN_ROLES = 'ASSIGN_ROLES';
    /** @deprecated since 1.12.0, the server does not know it: part of USERS_MANAGE, which cannot be granted. */
    public const MANAGE_PERMISSIONS = 'MANAGE_PERMISSIONS';
    /** @deprecated since 1.12.0, the server does not know it: one per section: POSTS_MODERATE, CALENDAR_MODERATE, … */
    public const MODERATE_CONTENT = 'MODERATE_CONTENT';
    /** @deprecated since 1.12.0, the server does not know it: USERS_MODERATE is wider: it holds all of member management. */
    public const RESTRICT_MEMBERS = 'RESTRICT_MEMBERS';
    /** @deprecated since 1.12.0, the server does not know it: USERS_MODERATE is wider: it holds all of member management. */
    public const VIEW_REPORTS = 'VIEW_REPORTS';
    /** @deprecated since 1.12.0, the server does not know it: SETTINGS_MANAGE is wider. */
    public const EDIT_COMMUNITY_SETTINGS = 'EDIT_COMMUNITY_SETTINGS';
    /** @deprecated since 1.12.0, the server does not know it: DASHBOARD_VIEW is wider: it also shows pending decisions and the subscription. */
    public const VIEW_ANALYTICS = 'VIEW_ANALYTICS';

    /**
     * Every id in the catalogue this release ships, in the platform's order.
     *
     * For reference and for building a picker UI — NOT for validating input.
     * Checking a caller's permission against this list would reintroduce exactly
     * the coupling the class comment argues against: a permission the server
     * accepts would be refused locally because this SDK is a version behind.
     *
     * @var list<string>
     */
    public const KNOWN_PERMISSIONS = [
        self::USERS_MANAGE,
        self::USERS_MODERATE,
        self::MEMBERSHIP_CARDS_MANAGE,
        self::MEMBERS_IMPORT,
        self::POSTS_MANAGE,
        self::POSTS_CREATE,
        self::POSTS_MODERATE,
        self::GROUP_POSTS_MANAGE,
        self::GROUP_POSTS_CREATE,
        self::GROUP_POSTS_MODERATE,
        self::CALENDAR_MANAGE,
        self::CALENDAR_CREATE,
        self::CALENDAR_MODERATE,
        self::ALBUMS_MANAGE,
        self::ALBUMS_CREATE,
        self::ALBUMS_MODERATE,
        self::BLOGS_MANAGE,
        self::BLOGS_CREATE,
        self::BLOGS_MODERATE,
        self::GROUPS_MANAGE,
        self::GROUPS_CREATE,
        self::GROUPS_MODERATE,
        self::CHAT_GROUPS_CREATE,
        self::PROJECTS_MANAGE,
        self::PROJECTS_CREATE,
        self::PROJECTS_MODERATE,
        self::PROJECTS_EDIT,
        self::PROJECTS2_MANAGE,
        self::PROJECTS2_CREATE,
        self::PROJECTS2_MODERATE,
        self::PROJECTS2_EDIT,
        self::NOTIFICATIONS_MANAGE,
        self::ADS_MANAGE,
        self::SETTINGS_MANAGE,
        self::HOMEPAGE_CUSTOMIZE,
        self::LANDING_PAGE_MANAGE,
        self::JOIN_FORM_MANAGE,
        self::MEMBERSHIP_PACKAGES_MANAGE,
        self::MEMBERSHIP_PACKAGES_GRANT_FREE,
        self::CONSULTANTS_MANAGE,
        self::TASKS_MANAGE,
        self::DISCOVERY_MANAGE,
        self::CUSTOM_DOMAIN_MANAGE,
        self::CUSTOM_EMAIL_MANAGE,
        self::SUPPORT_CHAT_RESPOND,
        self::TEMPLATES_USE,
        self::TREE_MANAGE,
        self::HELP_CENTER_ACCESS,
        self::AI_ASSISTANT_USE,
        self::ACTIVITY_HEATMAP_VIEW,
        self::AWARDS_MANAGE,
        self::AWARDS_MODERATE,
        self::CERTIFICATES_MANAGE,
        self::CERTIFICATES_MODERATE,
        self::WEBHOOKS_MANAGE,
        self::APP_STORE_MANAGE,
        self::API_KEYS_MANAGE,
        self::OKTA_CONNECT_ACCESS,
        self::DASHBOARD_VIEW,
        self::BILLING_MANAGE,
        self::FINANCE_VIEW,
        self::FINANCE_SETTINGS,
        self::FINANCE_PAID_EVENTS,
        self::FINANCE_PAYOUT,
    ];

    private function __construct()
    {
    }
}
