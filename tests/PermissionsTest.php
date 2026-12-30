<?php

declare(strict_types=1);

namespace Gurb\Tests;

use Gurb\Permission;
use Gurb\Permissions;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The permission catalogue — the same assertions as the TypeScript suite.
 *
 * Both SDKs ship the SAME generated JSON, so these tests are deliberately a
 * mirror: if one suite passes and the other fails, the two SDKs have drifted,
 * which is the failure this whole arrangement exists to prevent.
 */
final class PermissionsTest extends TestCase
{
    #[Test]
    public function it_carries_every_permission_the_platform_defines(): void
    {
        self::assertCount(Permissions::total(), Permissions::all());
        self::assertSame(64, Permissions::total());
        self::assertCount(32, Permissions::categories());
    }

    /**
     * A blank label renders as an empty cell, which reads as "this permission
     * does nothing" rather than as a gap. This assertion already caught a real
     * bug: the generator matched single-quoted strings only, and silently
     * dropped seven descriptions written with double quotes because they
     * contain an apostrophe.
     */
    #[Test]
    public function every_row_has_both_languages_with_no_blanks(): void
    {
        $blank = [];
        foreach (Permissions::all() as $p) {
            if ($p['name'] === '' || $p['nameArabic'] === ''
                || $p['description'] === '' || $p['descriptionArabic'] === '') {
                $blank[] = $p['id'];
            }
        }

        self::assertSame([], $blank);
    }

    #[Test]
    public function it_has_no_duplicate_ids_across_categories(): void
    {
        $ids = \array_column(Permissions::all(), 'id');
        self::assertSame(\count($ids), \count(\array_unique($ids)));
    }

    #[Test]
    public function every_id_is_shaped_module_colon_verb(): void
    {
        foreach (Permissions::all() as $p) {
            self::assertMatchesRegularExpression('/^[a-z0-9_]+:[a-z0-9_]+$/', $p['id']);
        }
    }

    // ─── Permission:: constants ──────────────────────────────────────────────

    /** Until 1.12.0 it held names like CREATE_POST, which the server answers with 400. */
    #[Test]
    public function known_permissions_is_exactly_the_catalogue(): void
    {
        self::assertSame(\array_column(Permissions::all(), 'id'), Permission::KNOWN_PERMISSIONS);
    }

    /** @return array{current: array<string, string>, old: array<string, string>} */
    private static function constants(): array
    {
        $out = ['current' => [], 'old' => []];
        foreach ((new \ReflectionClass(Permission::class))->getReflectionConstants() as $constant) {
            if ($constant->getName() === 'KNOWN_PERMISSIONS') {
                continue;
            }
            $deprecated = \str_contains((string) $constant->getDocComment(), '@deprecated');
            $out[$deprecated ? 'old' : 'current'][$constant->getName()] = $constant->getValue();
        }

        return $out;
    }

    #[Test]
    public function every_current_constant_is_an_id_the_catalogue_defines(): void
    {
        self::assertSame(Permission::KNOWN_PERMISSIONS, \array_values(self::constants()['current']));
    }

    /** Every name 1.11 published still loads, so an update never stops a partner's code. */
    #[Test]
    public function every_name_of_1_11_still_exists(): void
    {
        $published = [
            'CREATE_POST', 'EDIT_ANY_POST', 'DELETE_ANY_POST',
            'CREATE_EVENT', 'EDIT_ANY_EVENT', 'DELETE_ANY_EVENT',
            'CREATE_BLOG', 'EDIT_ANY_BLOG', 'DELETE_ANY_BLOG',
            'CREATE_ALBUM', 'EDIT_ANY_ALBUM', 'DELETE_ANY_ALBUM',
            'UPLOAD_MEDIA', 'INVITE_MEMBERS', 'REMOVE_MEMBERS', 'APPROVE_JOIN_REQUESTS',
            'ASSIGN_ROLES', 'MANAGE_PERMISSIONS', 'MODERATE_CONTENT', 'RESTRICT_MEMBERS',
            'VIEW_REPORTS', 'EDIT_COMMUNITY_SETTINGS', 'MANAGE_API_KEYS', 'VIEW_ANALYTICS',
        ];

        self::assertEqualsCanonicalizing($published, \array_keys(self::constants()['old']));
    }

    /** An old name carries a real id only where that id means the same, and never a wider one. */
    #[Test]
    public function an_old_name_never_grants_more_than_it_said(): void
    {
        $old = self::constants()['old'];
        $unchanged = \array_filter($old, static fn (string $value, string $name): bool => $value === $name, \ARRAY_FILTER_USE_BOTH);

        self::assertCount(19, $unchanged);
        self::assertSame([], \array_intersect($unchanged, Permission::KNOWN_PERMISSIONS));

        self::assertSame([
            'CREATE_POST' => 'posts:create',
            'CREATE_EVENT' => 'calendar:create',
            'CREATE_BLOG' => 'blogs:create',
            'CREATE_ALBUM' => 'albums:create',
            'MANAGE_API_KEYS' => 'api_keys:manage',
        ], \array_diff_key($old, $unchanged));
    }

    #[Test]
    public function labels_answer_arabic_by_default_and_english_on_request(): void
    {
        $one = Permissions::find('users:manage');
        self::assertNotNull($one);

        self::assertSame($one['nameArabic'], Permissions::labels()['users:manage']);
        self::assertSame($one['name'], Permissions::labels('en')['users:manage']);
    }

    #[Test]
    public function labels_cover_every_id(): void
    {
        $labels = Permissions::labels();
        foreach (Permissions::all() as $p) {
            self::assertArrayHasKey($p['id'], $labels);
        }
    }

    // ─── manage subsumes create and moderate ─────────────────────────────────

    /**
     * THE RULE THAT MAKES RAW COUNTS LIE.
     *
     * A COMMUNITY_ADMIN is granted `posts:manage`; a MODERATOR is granted
     * `posts:create` AND `posts:moderate`. Counted naively the moderator looks
     * more powerful, and any screen comparing roles by list length tells the
     * reader the opposite of the truth.
     */
    #[Test]
    public function the_admin_resolves_to_more_capability_than_the_moderator(): void
    {
        $admin = Permissions::effectiveFor('COMMUNITY_ADMIN');
        $mod = Permissions::effectiveFor('MODERATOR');

        // Once `manage` is expanded, the admin is genuinely broader — even
        // though the STORED lists say the opposite (45 against 47). That raw
        // comparison is pinned in the TypeScript suite, which reads the stored
        // arrays directly; here the expansion is what is under test.
        self::assertGreaterThan(\count($mod), \count($admin));
    }

    #[Test]
    public function manage_grants_create_and_moderate(): void
    {
        self::assertTrue(Permissions::impliedBy(['posts:manage'], 'posts:create'));
        self::assertTrue(Permissions::impliedBy(['posts:manage'], 'posts:moderate'));
    }

    #[Test]
    public function create_never_implies_manage(): void
    {
        self::assertFalse(Permissions::impliedBy(['posts:create'], 'posts:manage'));
    }

    #[Test]
    public function implication_never_leaks_across_modules(): void
    {
        self::assertFalse(Permissions::impliedBy(['posts:manage'], 'blogs:create'));
    }

    #[Test]
    public function the_admin_gains_create_permissions_it_was_never_granted_directly(): void
    {
        self::assertContains('posts:create', Permissions::effectiveFor('COMMUNITY_ADMIN'));
    }

    /** A gift of a paid package stays with the admins: the server answers a moderator 403. */
    #[Test]
    public function manage_covers_create_moderate_and_edit_only(): void
    {
        self::assertTrue(Permissions::impliedBy(['projects:manage'], 'projects:edit'));
        self::assertFalse(Permissions::impliedBy(['membership_packages:manage'], 'membership_packages:grant_free'));

        self::assertContains('membership_packages:manage', Permissions::effectiveFor('MODERATOR'));
        self::assertNotContains('membership_packages:grant_free', Permissions::effectiveFor('MODERATOR'));
        self::assertContains('membership_packages:grant_free', Permissions::effectiveFor('COMMUNITY_ADMIN'));
    }

    /** The deputy differs from the admin by RANK, not by permission. */
    #[Test]
    public function the_deputy_holds_exactly_what_the_admin_holds(): void
    {
        self::assertNotEmpty(Permissions::effectiveFor('DEPUTY_ADMIN'));
        self::assertSame(Permissions::effectiveFor('COMMUNITY_ADMIN'), Permissions::effectiveFor('DEPUTY_ADMIN'));
    }

    /** Not a bug and not a gap — every capability is granted individually. */
    #[Test]
    public function a_plain_member_holds_nothing_at_all(): void
    {
        self::assertSame([], Permissions::effectiveFor('MEMBER'));
    }

    // ─── what an admin may grant ─────────────────────────────────────────────

    #[Test]
    public function a_moderator_may_be_granted_a_real_subset(): void
    {
        $assignable = Permissions::assignableTo('MODERATOR');

        self::assertNotEmpty($assignable);
        self::assertLessThan(Permissions::total(), \count($assignable));
    }

    #[Test]
    public function an_admin_only_permission_is_offered_to_nobody(): void
    {
        $moderator = \array_column(Permissions::assignableTo('MODERATOR'), 'id');
        $member = \array_column(Permissions::assignableTo('MEMBER'), 'id');

        foreach (Permissions::all() as $p) {
            if ($p['assignableTo'] === []) {
                self::assertNotContains($p['id'], $moderator);
                self::assertNotContains($p['id'], $member);
            }
        }
    }

    // ─── forRole — one call for a whole screen ───────────────────────────────

    #[Test]
    public function for_role_returns_every_category_in_platform_order_with_labels(): void
    {
        $view = Permissions::forRole('MODERATOR');
        $first = Permissions::categories()[0];

        self::assertCount(32, $view);
        self::assertSame($first['nameArabic'], $view[0]['label']);
        self::assertSame($first['name'], Permissions::forRole('MODERATOR', 'en')[0]['label']);
    }

    #[Test]
    public function for_role_marks_held_rows_from_the_expanded_set(): void
    {
        $flat = [];
        foreach (Permissions::forRole('COMMUNITY_ADMIN') as $c) {
            foreach ($c['permissions'] as $p) {
                $flat[$p['id']] = $p['held'];
            }
        }

        // Never granted directly; held because `posts:manage` implies it.
        self::assertTrue($flat['posts:create']);
    }

    #[Test]
    public function for_role_marks_nothing_held_for_a_plain_member(): void
    {
        foreach (Permissions::forRole('MEMBER') as $c) {
            foreach ($c['permissions'] as $p) {
                self::assertFalse($p['held'], $p['id'] . ' should not be held');
            }
        }
    }

    #[Test]
    public function for_role_never_loses_a_permission(): void
    {
        $count = 0;
        foreach (Permissions::forRole('MEMBER') as $c) {
            $count += \count($c['permissions']);
        }

        self::assertSame(Permissions::total(), $count);
    }

    #[Test]
    public function it_records_where_the_snapshot_came_from(): void
    {
        self::assertStringContainsString('permissions', Permissions::source());
    }
}
