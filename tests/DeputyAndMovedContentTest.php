<?php

declare(strict_types=1);

namespace Gurb\Tests;

use Gurb\CommentParent;
use Gurb\CommunityRole;
use Gurb\GurbApiException;
use Gurb\GurbClient;
use Gurb\GurbErrorCode;
use Gurb\Tests\Support\StubHttpClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Deputy admin, review and moved content (1.12.0) — the same assertions as the
 * TypeScript suite's block of the same name.
 */
final class DeputyAndMovedContentTest extends TestCase
{
    private const KEY = 'gurb_a1b2c3d4e5f6_' . 'xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx';

    /** @param array<string, mixed> $data */
    private function clientReturning(array $data, ?StubHttpClient &$http = null): GurbClient
    {
        $http = StubHttpClient::json(200, ['success' => true, 'data' => $data]);

        return new GurbClient(self::KEY, 'https://x.test', $http);
    }

    #[Test]
    public function set_role_sends_the_role_alone_and_expected_role_only_when_given(): void
    {
        $client = $this->clientReturning(['memberId' => 'mem_1', 'role' => 'DEPUTY_ADMIN'], $http);

        $member = $client->members->setRole('mem_1', CommunityRole::DeputyAdmin);
        self::assertSame('DEPUTY_ADMIN', $member->role);
        self::assertSame('PATCH', $http->lastCall()->method);
        self::assertSame('https://x.test/api/sdk/members/mem_1/role', $http->lastCall()->url);
        self::assertSame('{"role":"DEPUTY_ADMIN"}', $http->lastCall()->body);

        $client->members->setRole('mem_1', CommunityRole::Member, expectedRole: CommunityRole::DeputyAdmin);
        self::assertSame('{"role":"MEMBER","expectedRole":"DEPUTY_ADMIN"}', $http->lastCall()->body);
    }

    /** @return iterable<string, array{int, string, string}> */
    public static function newRefusals(): iterable
    {
        $cases = [
            [400, GurbErrorCode::GROUP_CATEGORY_NOT_FOUND],
            [409, GurbErrorCode::ROLE_CHANGE_CONFIRM_REQUIRED],
            [409, GurbErrorCode::MEMBER_ROLE_CHANGED_MEANWHILE],
            [403, GurbErrorCode::OWNER_PROTECTED],
            [409, GurbErrorCode::LAST_ADMIN],
            [409, GurbErrorCode::POST_IN_REVIEW],
            [403, GurbErrorCode::MOVED_CONTENT_NOT_EDITABLE],
        ];
        foreach ($cases as [$status, $code]) {
            foreach (['error', 'code'] as $field) {
                yield "{$code} in {$field}" => [$status, $code, $field];
            }
        }
    }

    #[Test]
    #[DataProvider('newRefusals')]
    public function each_new_refusal_has_its_own_code_and_is_not_retryable(int $status, string $code, string $field): void
    {
        $http = StubHttpClient::json($status, ['success' => false, $field => $code, 'message' => 'refused']);
        $client = new GurbClient(self::KEY, 'https://x.test', $http);

        try {
            $client->members->setRole('mem_1', CommunityRole::Member);
            self::fail('Expected a GurbApiException.');
        } catch (GurbApiException $e) {
            self::assertSame($code, $e->code());
            self::assertSame($status, $e->status());
            self::assertSame('refused', $e->getMessage());
            self::assertFalse($e->isRetryable());
        }
    }

    #[Test]
    public function an_admin_reads_as_community_admin_and_role_gives_the_enum(): void
    {
        $read = fn (string $role): ?CommunityRole => $this
            ->clientReturning(['memberId' => 'mem_1', 'userId' => 'usr_1', 'role' => $role])
            ->members->getPermissions('mem_1')->role();

        self::assertSame(CommunityRole::Admin, $read('COMMUNITY_ADMIN'));
        self::assertSame(CommunityRole::DeputyAdmin, $read('DEPUTY_ADMIN'));
        self::assertSame(CommunityRole::Moderator, $read('MODERATOR'));
        // Platform staff, and any role newer than this SDK: null, never an exception.
        self::assertNull($read('SUPER_ADMIN'));
    }

    #[Test]
    public function a_moved_post_says_date_only_and_an_ordinary_one_does_not(): void
    {
        $tweets = $this->clientReturning([
            'items' => [['id' => 't1', 'dateOnly' => true], ['id' => 't2']],
            'total' => 2,
        ])->tweets->list()->items;

        self::assertTrue($tweets[0]->dateOnly);
        self::assertFalse($tweets[1]->dateOnly);
    }

    #[Test]
    public function a_moved_comment_can_belong_to_the_community_itself(): void
    {
        $comments = $this->clientReturning([
            'items' => [
                [
                    'id' => 'c1',
                    'dateOnly' => true,
                    'author' => ['userId' => null, 'memberId' => null, 'displayName' => 'النخلة', 'isCommunity' => true],
                ],
                ['id' => 'c2', 'author' => ['userId' => 'usr_1', 'memberId' => 'mem_1', 'displayName' => 'عضو']],
            ],
            'total' => 2,
        ])->comments->list(CommentParent::Tweets, 't1')->items;

        self::assertTrue($comments[0]->dateOnly);
        self::assertTrue($comments[0]->author->isCommunity);
        self::assertNull($comments[0]->author->userId);
        self::assertNull($comments[0]->author->memberId);

        self::assertFalse($comments[1]->dateOnly);
        self::assertFalse($comments[1]->author->isCommunity);
    }
}
