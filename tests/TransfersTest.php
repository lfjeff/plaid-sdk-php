<?php

namespace TomorrowIdeas\Plaid\Tests;

use DateTime;
use TomorrowIdeas\Plaid\Entities\AccountHolder;
use TomorrowIdeas\Plaid\Entities\Device;
use TomorrowIdeas\Plaid\Entities\WireDetails;

/**
 * @covers TomorrowIdeas\Plaid\Plaid
 * @covers TomorrowIdeas\Plaid\Resources\AbstractResource
 * @covers TomorrowIdeas\Plaid\Resources\Transfers
 * @covers TomorrowIdeas\Plaid\Entities\AccountHolder
 * @covers TomorrowIdeas\Plaid\Entities\Device
 * @covers TomorrowIdeas\Plaid\Entities\WireDetails
 */
class TransfersTest extends TestCase
{
	public function test_authorization_create(): void
	{
		$response = $this->getPlaidClient()->transfers->authorizationCreate(
			"access_token",
			"type",
			"account_id",
			"network",
			"10.00",
			new AccountHolder("Test Name", "test@example.com"),
            [
                'currency_code' => 'USD',
                'ledger_id' => 'ledger_id',
			    'ach_class' => 'ach_class',
			    'wire_details' => new WireDetails('message_to_beneficiary', 'wire_return_fee'),
			    'device' => new Device('ip_address', 'user_agent'),
			    'idempotency_key' => 'idempotency_key',
			    'user_present' => true,
			    'originator_client_id' => 'originator_client_id',
			    'test_clock_id' => 'test_clock_id',
			    'ruleset_key' => 'ruleset_key',
			]
		);

		$this->assertEquals("POST", $response->method);
		$this->assertEquals("2020-09-14", $response->version);
		$this->assertEquals("application/json", $response->content);
		$this->assertEquals("/transfer/authorization/create", $response->path);
		$this->assertEquals("client_id", $response->params->client_id);
        $this->assertEquals("secret", $response->params->secret);

		$this->assertEquals("access_token", $response->params->access_token);
		$this->assertEquals("type", $response->params->type);
		$this->assertEquals("account_id", $response->params->account_id);
		$this->assertEquals("network", $response->params->network);
		$this->assertEquals("10.00", $response->params->amount);
		$this->assertEquals(
			(object) [
				"legal_name" => "Test Name",
				"email" => "test@example.com"
			],
			$response->params->user
        );

		$this->assertEquals("USD", $response->params->iso_currency_code);
		$this->assertEquals("ledger_id", $response->params->ledger_id);
		$this->assertEquals("ach_class", $response->params->ach_class);
        $this->assertEquals(
            (object) [
                'message_to_beneficiary' => 'message_to_beneficiary',
                'wire_return_fee' => 'wire_return_fee',
            ],
            $response->params->wire_details
        );
        $this->assertEquals(
            (object) [
                'ip_address' => 'ip_address',
                'user_agent' => 'user_agent',
            ],
            $response->params->device
        );
		$this->assertEquals("idempotency_key", $response->params->idempotency_key);
		$this->assertSame(true, $response->params->user_present);
		$this->assertEquals("originator_client_id", $response->params->originator_client_id);
		$this->assertEquals("test_clock_id", $response->params->test_clock_id);
		$this->assertEquals("ruleset_key", $response->params->ruleset_key);
	}

	public function test_authorization_cancel(): void
	{
		$response = $this->getPlaidClient()->transfers->authorizationCancel("authorization_id");

		$this->assertEquals("POST", $response->method);
		$this->assertEquals("2020-09-14", $response->version);
		$this->assertEquals("application/json", $response->content);
		$this->assertEquals("/transfer/authorization/cancel", $response->path);
		$this->assertEquals("client_id", $response->params->client_id);
		$this->assertEquals("secret", $response->params->secret);
		$this->assertEquals("authorization_id", $response->params->authorization_id);
	}

	public function test_get_transfer(): void
	{
		$response = $this->getPlaidClient()->transfers->get(["transfer_id" => "transfer_id"]);

		$this->assertEquals("POST", $response->method);
		$this->assertEquals("2020-09-14", $response->version);
		$this->assertEquals("application/json", $response->content);
		$this->assertEquals("/transfer/get", $response->path);
		$this->assertEquals("client_id", $response->params->client_id);
		$this->assertEquals("secret", $response->params->secret);
        $this->assertEquals("transfer_id", $response->params->transfer_id);


		$response = $this->getPlaidClient()->transfers->get(["authorization_id" => "authorization_id"]);

		$this->assertEquals("POST", $response->method);
		$this->assertEquals("2020-09-14", $response->version);
		$this->assertEquals("application/json", $response->content);
		$this->assertEquals("/transfer/get", $response->path);
		$this->assertEquals("client_id", $response->params->client_id);
		$this->assertEquals("secret", $response->params->secret);
        $this->assertEquals("authorization_id", $response->params->authorization_id);
	}

	public function test_list_transfers(): void
	{
		$response = $this->getPlaidClient()->transfers->list([
			'start_date' => new DateTime("2019-01-01", new \DateTimeZone('UTC')),
			'end_date' => new DateTime("2019-01-31", new \DateTimeZone('UTC')),
			'count' => 100,
			'offset' => 500,
			'originator_client_id' => 'originator_client_id',
			'funding_account_id' => 'funding_account_id',
		]);

		$this->assertEquals("POST", $response->method);
		$this->assertEquals("2020-09-14", $response->version);
		$this->assertEquals("application/json", $response->content);
		$this->assertEquals("/transfer/list", $response->path);
		$this->assertEquals("client_id", $response->params->client_id);
		$this->assertEquals("secret", $response->params->secret);
		$this->assertEquals("2019-01-01T00:00:00+00:00", $response->params->start_date);
		$this->assertEquals("2019-01-31T00:00:00+00:00", $response->params->end_date);
		$this->assertEquals(100, $response->params->count);
		$this->assertEquals(500, $response->params->offset);
		$this->assertEquals("originator_client_id", $response->params->originator_client_id);
		$this->assertEquals("funding_account_id", $response->params->funding_account_id);
	}

    /* jjj
	public function test_get_event_list(): void
	{
		$response = $this->getPlaidClient()->bank_transfers->listEvents(
			new DateTime("2019-01-01"),
			new DateTime("2019-01-31"),
			"bank_transfer_id",
			"account_id",
			"bank_transfer_type",
			["type1"],
			100,
			500,
			"asc",
			"origination_account_id"
		);

		$this->assertEquals("POST", $response->method);
		$this->assertEquals("2020-09-14", $response->version);
		$this->assertEquals("application/json", $response->content);
		$this->assertEquals("/bank_transfer/event/list", $response->path);
		$this->assertEquals("client_id", $response->params->client_id);
		$this->assertEquals("secret", $response->params->secret);
		$this->assertEquals("2019-01-01T00:00:00+00:00", $response->params->start_date);
		$this->assertEquals("2019-01-31T00:00:00+00:00", $response->params->end_date);
		$this->assertEquals("bank_transfer_id", $response->params->bank_transfer_id);
		$this->assertEquals("account_id", $response->params->account_id);
		$this->assertEquals("bank_transfer_type", $response->params->bank_transfer_type);
		$this->assertEquals(100, $response->params->count);
		$this->assertEquals(500, $response->params->offset);
		$this->assertEquals("asc", $response->params->direction);
		$this->assertEquals("origination_account_id", $response->params->origination_account_id);
	}

	public function test_sync_events(): void
	{
		$response = $this->getPlaidClient()->bank_transfers->syncEvents("after_id", 100);

		$this->assertEquals("POST", $response->method);
		$this->assertEquals("2020-09-14", $response->version);
		$this->assertEquals("application/json", $response->content);
		$this->assertEquals("/bank_transfer/event/sync", $response->path);
		$this->assertEquals("client_id", $response->params->client_id);
		$this->assertEquals("secret", $response->params->secret);
		$this->assertEquals("after_id", $response->params->after_id);
		$this->assertEquals(100, $response->params->count);
	}

	public function test_migrate_account(): void
	{
		$response = $this->getPlaidClient()->bank_transfers->migrateAccount(
			"account_number",
			"routing_number",
			"account_type"
		);

		$this->assertEquals("POST", $response->method);
		$this->assertEquals("2020-09-14", $response->version);
		$this->assertEquals("application/json", $response->content);
		$this->assertEquals("/bank_transfer/migrate_account", $response->path);
		$this->assertEquals("client_id", $response->params->client_id);
		$this->assertEquals("secret", $response->params->secret);
		$this->assertEquals("account_number", $response->params->account_number);
		$this->assertEquals("routing_number", $response->params->routing_number);
		$this->assertEquals("account_type", $response->params->account_type);
	}

	public function test_get_account_balance(): void
	{
		$response = $this->getPlaidClient()->bank_transfers->getOriginationAccountBalance("origination_account_id");

		$this->assertEquals("POST", $response->method);
		$this->assertEquals("2020-09-14", $response->version);
		$this->assertEquals("application/json", $response->content);
		$this->assertEquals("/bank_transfer/balance/get", $response->path);
		$this->assertEquals("client_id", $response->params->client_id);
		$this->assertEquals("secret", $response->params->secret);
		$this->assertEquals("origination_account_id", $response->params->origination_account_id);
    }
*/
}
