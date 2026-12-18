<?php

// Integration tests for mailchimp/marketing-sdk.
//
// These tests install the archived package (see ../run.sh) and make real
// requests to https://api.mailchimp.com. They run in order because later steps
// use IDs from earlier ones, and they clean up the member and contact they
// create.

declare(strict_types=1);

namespace Mailchimp\IntegrationTests;

use Mailchimp\Audiences\Requests\CreateAudienceContactRequest;
use Mailchimp\Audiences\Requests\PatchAudienceContactRequest;
use Mailchimp\Audiences\Types\CreateAudienceContactRequestEmailChannel;
use Mailchimp\Audiences\Types\CreateAudienceContactRequestEmailChannelMarketingConsent;
use Mailchimp\Batches\Requests\ListBatchesRequest;
use Mailchimp\Ecommerce\Requests\ListStoresEcommerceRequest;
use Mailchimp\Lists\Requests\CreateListsRequest;
use Mailchimp\Lists\Requests\CreateMemberListsRequest;
use Mailchimp\Lists\Requests\ListListsRequest;
use Mailchimp\Lists\Types\CreateListsRequestCampaignDefaults;
use Mailchimp\Lists\Types\CreateListsRequestContact;
use Mailchimp\MailchimpClient;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Throwable;

#[TestDox('Mailchimp Marketing API')]
final class IntegrationTest extends TestCase
{
    private static MailchimpClient $client;
    private static string $baseEmail;
    private static string $runId;
    private static string $memberEmail;
    private static string $contactEmail;

    // An audience's ID is the same as its list's ID.
    private static ?string $listId = null;
    private static ?string $contactId = null;
    private static bool $memberCreated = false;
    private static bool $memberDeleted = false;
    private static bool $contactForgotten = false;

    public static function setUpBeforeClass(): void
    {
        $token = getenv('MAILCHIMP_MARKETING_INTEGRATION_TEST_TOKEN') ?: '';
        $baseEmail = getenv('MAILCHIMP_MARKETING_INTEGRATION_TEST_EMAIL') ?: '';
        if ($token === '' || $baseEmail === '') {
            throw new RuntimeException('MAILCHIMP_MARKETING_INTEGRATION_TEST_TOKEN and MAILCHIMP_MARKETING_INTEGRATION_TEST_EMAIL must be set');
        }

        self::$client = new MailchimpClient(token: $token);
        self::$baseEmail = $baseEmail;

        // Tag each run's addresses so parallel or repeated runs never collide.
        $githubRunId = getenv('GITHUB_RUN_ID') ?: '';
        self::$runId = $githubRunId !== ''
            ? $githubRunId . '-' . (getenv('GITHUB_RUN_ATTEMPT') ?: '1')
            : (string) (int) floor(microtime(true) * 1000);
        self::$memberEmail = self::taggedEmail('member');
        self::$contactEmail = self::taggedEmail('contact');

        fwrite(STDOUT, 'Member: ' . self::$memberEmail . PHP_EOL);
        fwrite(STDOUT, 'Contact: ' . self::$contactEmail . PHP_EOL);
    }

    // If a step fails partway through, still remove what this run created.
    public static function tearDownAfterClass(): void
    {
        if (self::$contactId !== null && !self::$contactForgotten) {
            try {
                self::$client->audiences->postAudiencesContactsActionsForget(self::$listId, self::$contactId);
            } catch (Throwable $error) {
                fwrite(STDERR, "Cleanup: forgetting the contact failed: {$error->getMessage()}" . PHP_EOL);
            }
        }
        if (self::$memberCreated && !self::$memberDeleted) {
            try {
                self::$client->lists->createMemberActionDeletePermanent(self::$listId, self::subscriberHash(self::$memberEmail));
            } catch (Throwable $error) {
                fwrite(STDERR, "Cleanup: deleting the member failed: {$error->getMessage()}" . PHP_EOL);
            }
        }
    }

    private static function taggedEmail(string $tag): string
    {
        [$local, $domain] = explode('@', self::$baseEmail, 2);
        $runId = self::$runId;
        return strtolower("{$local}+php-{$tag}-{$runId}@{$domain}");
    }

    private static function subscriberHash(string $email): string
    {
        return md5(strtolower($email));
    }

    #[TestDox('GET /3.0/ping')]
    public function testPing(): void
    {
        $response = self::$client->ping->list();
        $this->assertNotEmpty($response?->healthStatus, 'ping returned no health_status');
    }

    #[TestDox('GET /3.0/lists, creating a list if there are none')]
    public function testGetOrCreateList(): void
    {
        $page = self::$client->lists->list(new ListListsRequest(['count' => 1]))->getPages()->current();
        $first = $page?->getItems()[0] ?? null;

        if ($first?->id) {
            self::$listId = $first->id;
            $this->addToAssertionCount(1);
            return;
        }

        [$local, $domain] = explode('@', self::$baseEmail, 2);
        $created = self::$client->lists->create(new CreateListsRequest([
            'name' => 'SDK integration tests',
            'contact' => new CreateListsRequestContact([
                'company' => 'Mailchimp',
                'address1' => '405 N Angier Ave NE',
                'city' => 'Atlanta',
                'state' => 'GA',
                'zip' => '30308',
                'country' => 'US',
            ]),
            'permissionReminder' => 'You are receiving this because this address is used for SDK integration tests.',
            'campaignDefaults' => new CreateListsRequestCampaignDefaults([
                'fromName' => 'Mailchimp SDK integration tests',
                'fromEmail' => "{$local}@{$domain}",
                'subject' => 'SDK integration tests',
                'language' => 'en',
            ]),
            'emailTypeOption' => false,
        ]));
        $this->assertNotEmpty($created?->id, 'creating a list returned no id');
        self::$listId = $created->id;
    }

    #[TestDox('GET /3.0/lists/{list_id}')]
    public function testGetList(): void
    {
        $list = self::$client->lists->get(self::$listId);
        $this->assertSame(self::$listId, $list?->id);
    }

    #[TestDox('POST /3.0/lists/{list_id}/members')]
    public function testCreateMember(): void
    {
        $member = self::$client->lists->createMember(self::$listId, new CreateMemberListsRequest([
            'emailAddress' => self::$memberEmail,
            'status' => 'subscribed',
        ]));
        self::$memberCreated = true;
        $this->assertSame(self::$memberEmail, strtolower($member?->emailAddress ?? ''));
        $this->assertSame('subscribed', $member?->status);
    }

    #[TestDox('POST /3.0/audiences/{audience_id}/contacts')]
    public function testCreateContact(): void
    {
        $contact = self::$client->audiences->createAudienceContact(self::$listId, new CreateAudienceContactRequest([
            'emailChannel' => new CreateAudienceContactRequestEmailChannel([
                'email' => self::$contactEmail,
                'marketingConsent' => new CreateAudienceContactRequestEmailChannelMarketingConsent([
                    'status' => 'confirmed',
                ]),
            ]),
        ]));
        $this->assertNotEmpty($contact?->id, 'creating a contact returned no id');
        self::$contactId = $contact->id;
    }

    #[TestDox('GET /3.0/audiences/{audience_id}/contacts/{contact_id} has source API - Generic')]
    public function testGetContact(): void
    {
        $contact = self::$client->audiences->getAudienceContact(self::$listId, self::$contactId);
        $this->assertSame(self::$contactId, $contact?->id);
        $this->assertSame('API - Generic', $contact?->source?->name);
    }

    #[TestDox('PATCH /3.0/audiences/{audience_id}/contacts/{contact_id} sets FNAME')]
    public function testPatchContact(): void
    {
        $contact = self::$client->audiences->patchAudienceContact(self::$listId, self::$contactId, new PatchAudienceContactRequest([
            'mergeFields' => ['FNAME' => 'Freddie'],
        ]));
        $this->assertSame('Freddie', $contact?->mergeFields['FNAME'] ?? null);
    }

    #[TestDox('POST /3.0/audiences/{audience_id}/contacts/{contact_id}/actions/forget')]
    public function testForgetContact(): void
    {
        self::$client->audiences->postAudiencesContactsActionsForget(self::$listId, self::$contactId);
        self::$contactForgotten = true;
        $this->addToAssertionCount(1);
    }

    #[TestDox('POST /3.0/lists/{list_id}/members/{subscriber_hash}/actions/delete-permanent')]
    public function testDeleteMember(): void
    {
        self::$client->lists->createMemberActionDeletePermanent(self::$listId, self::subscriberHash(self::$memberEmail));
        self::$memberDeleted = true;
        $this->addToAssertionCount(1);
    }

    #[TestDox('GET /3.0/batches')]
    public function testListBatches(): void
    {
        $page = self::$client->batches->list(new ListBatchesRequest(['count' => 1]))->getPages()->current();
        $this->assertIsArray($page?->getItems());
    }

    #[TestDox('GET /3.0/ecommerce/stores')]
    public function testListStores(): void
    {
        $page = self::$client->ecommerce->listStores(new ListStoresEcommerceRequest(['count' => 1]))->getPages()->current();
        $this->assertIsArray($page?->getItems());
    }
}
