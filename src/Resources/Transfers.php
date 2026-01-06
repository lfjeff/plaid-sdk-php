<?php

namespace TomorrowIdeas\Plaid\Resources;

use DateTime;
use Symfony\Component\OptionsResolver\OptionsResolver;
use TomorrowIdeas\Plaid\Entities\AccountHolder;
use TomorrowIdeas\Plaid\Entities\Device;
use TomorrowIdeas\Plaid\Entities\WireDetails;
use TomorrowIdeas\Plaid\PlaidRequestException;

class Transfers extends AbstractResource
{
	/**
	 * Create a new transfer authorization.
	 *
	 * @param string $access_token
	 * @param string $type
	 * @param string $account_id
	 * @param string $network
	 * @param string $amount
	 * @param AccountHolder $account_holder
	 * @param array $options
	 * @throws PlaidRequestException
	 * @return object
	 */
	public function authorizationCreate(
		string $access_token,
		string $type,
		string $account_id,
		string $network,
		string $amount,
		AccountHolder $account_holder,
		array $options = []): object
    {
        $resolver = new OptionsResolver();
        $resolver->setDefaults([
            'currency_code' => 'USD',

            'ledger_id' => null,
            'ach_class' => null,
            'wire_details' => null,
            'device' => null,
            'idempotency_key' => null,
            'user_present' => null,
            'originator_client_id' => null,
            'test_clock_id' => null,
            'ruleset_key' => null,
        ]);
        $resolver->setAllowedTypes('currency_code', ['null', Device::class]);

        $resolver->setAllowedTypes('ledger_id', ['null', 'string']);
        $resolver->setAllowedTypes('ach_class', ['null', 'string']);
        $resolver->setAllowedTypes('wire_details', ['null', WireDetails::class]);
        $resolver->setAllowedTypes('device', ['null', Device::class]);
        $resolver->setAllowedTypes('idempotency_key', ['null', 'string']);
        $resolver->setAllowedTypes('user_present', ['null', 'bool']);
        $resolver->setAllowedTypes('test_clock_id', ['null', 'string']);
        $resolver->setAllowedTypes('ruleset_key', ['null', 'string']);

        $options = $resolver->resolve($options);

		$params = [
			"access_token" => $access_token,
			"type" => $type,
			"account_id" => $account_id,
			"network" => $network,
			"amount" => $amount,
			"user" => $account_holder->toArray(),
			"iso_currency_code" => $options['currency_code'],
		];

        $optionsKeys = [
            'ledger_id',
            'ach_class',
            'wire_details',
            'device',
            'idempotency_key',
            'user_present',
            'test_clock_id',
            'ruleset_key',
        ];

        foreach ($optionsKeys as $key) {
            $params[$key] = $options[$key];
        }

		return $this->sendRequest(
			"post",
			"transfer/authorization/create",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Cancel a new transfer authorization.
	 *
	 * @param string $authorization_id
	 * @throws PlaidRequestException
	 * @return object
	 */
	public function authorizationCancel(string $authorization_id): object
    {
        $params = [
            'authorization_id' => $authorization_id,
        ];

		return $this->sendRequest(
			"post",
			"transfer/authorization/cancel",
			$this->paramsWithClientCredentials($params)
		);
	}


	/**
	 * Create a new transfer.
	 *
	 * @param string $access_token
	 * @param string $account_id
	 * @param string $authorization_id
	 * @param string $amount
	 * @param string $description
	 * @param array $options
	 * @throws PlaidRequestException
	 * @return object
	 */
	public function create(
		string $access_token,
		string $account_id,
		string $amount,
		string $description,
		array $options = []): object
    {
        $resolver = new OptionsResolver();
        $resolver->setDefaults([
            'metadata' => [],
            'test_clock_id' => null,
            'facilitator_fee' => null,
        ]);
        $resolver->setAllowedTypes('metadata', 'string[]');
        $resolver->setAllowedTypes('test_clock_id', ['null', 'string']);
        $resolver->setAllowedTypes('facilitator_fee', ['null', 'string']);

        $options = $resolver->resolve($options);

		$params = [
			"access_token" => $access_token,
			"account_id" => $account_id,
			"amount" => $amount,
			"description" => $description,
		];

        $optionsKeys = [
            'metadata',
            'test_clock_id',
            'facilitator_fee',
        ];

        foreach ($optionsKeys as $key) {
            $params[$key] = $options[$key];
        }

		return $this->sendRequest(
			"post",
			"transfer/create",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Cancel a transfer.
	 *
	 * @param string $transfer_id
	 * @return object
	 */
	public function cancel(string $transfer_id, array $options = []): object
    {
        $resolver = new OptionsResolver();
        $resolver->setDefaults([
            'reason_code' => null,
        ]);
        $resolver->setAllowedTypes('reason_code', 'string');
        $options = $resolver->resolve($options);

		$params = [
			"transfer_id" => $transfer_id
        ];

        $optionsKeys = [
            'reason_code',
        ];

        foreach ($optionsKeys as $key) {
            $params[$key] = $options[$key];
        }

		return $this->sendRequest(
			"post",
			"transfer/cancel",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
     * Get details about a transfer.
     *
     * One of transfer_id or authorization_id must be specified, but not both.
	 *
	 * @param array $options
	 * @return object
	 */
	public function get(array $options = []): object
    {
        $resolver = new OptionsResolver();
        $resolver->setDefaults([
            'transfer_id' => null,
            'authorization_id' => null,
        ]);
        $resolver->setAllowedTypes('transfer_id', 'string');
        $resolver->setAllowedTypes('authorization_id', 'string');
        $options = $resolver->resolve($options);

		$params = [];

        $optionsKeys = [
            'transfer_id',
            'authorization_id',
        ];

        foreach ($optionsKeys as $key) {
            $params[$key] = $options[$key];
        }

		return $this->sendRequest(
			"post",
			"transfer/get",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Get list of transfers.
	 *
	 * @param array $options
	 * @return object
	 */
	public function list(array $options = []): object
    {
        $resolver = new OptionsResolver();
        $resolver->setDefaults([
            'start_date' => null,
            'end_date' => null,
            'count' => 25,
            'offset' => 0,
            'originator_client_id' => null,
            'funding_account_id' => null,
        ]);
        $resolver->setAllowedTypes('start_date', ['null', \DateTimeInterface::class]);
        $resolver->setAllowedTypes('end_date', ['null', \DateTimeInterface::class]);
        $resolver->setAllowedTypes('count', 'int');
        $resolver->setAllowedTypes('offset', 'int');
        $resolver->setAllowedTypes('originator_client_id', ['null', 'string']);
        $resolver->setAllowedTypes('funding_account_id', ['null', 'string']);
        $options = $resolver->resolve($options);

        if ($options['start_date']) {
            $options['start_date'] = $options['start_date']->format(DATE_RFC3339);
        }

        if ($options['end_date']) {
            $options['end_date'] = $options['end_date']->format(DATE_RFC3339);
        }

        $params = [];

        $optionsKeys = [
            'start_date',
            'end_date',
            'count',
            'offset',
            'originator_client_id',
            'funding_account_id',
        ];

        foreach ($optionsKeys as $key) {
            $params[$key] = $options[$key];
        }

		return $this->sendRequest(
			"post",
			"transfer/list",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Get list of bank transfer events.
	 *
	 * @param DateTime|null $start_date
	 * @param DateTime|null $end_date
	 * @param string|null $bank_transfer_id
	 * @param string|null $account_id
	 * @param string|null $bank_transfer_type
	 * @param array<string> $event_type
	 * @param integer|null $count
	 * @param integer|null $offset
	 * @param string|null $direction
	 * @param string|null $origination_account_id
	 * @return object
	 */
	public function listEvents(
		?DateTime $start_date = null,
		?DateTime $end_date = null,
		?string $bank_transfer_id = null,
		?string $account_id = null,
		?string $bank_transfer_type = null,
		array $event_type = [],
		?int $count = null,
		?int $offset = null,
		?string $direction = null,
		?string $origination_account_id = null): object
	{
		$params = [];

		if( $start_date ){
			$params["start_date"] = $start_date->format("c");
		}

		if( $end_date ){
			$params["end_date"] = $end_date->format("c");
		}

		if( $bank_transfer_id ){
			$params["bank_transfer_id"] = $bank_transfer_id;
		}

		if( $account_id ){
			$params["account_id"] = $account_id;
		}

		if( $bank_transfer_type ){
			$params["bank_transfer_type"] = $bank_transfer_type;
		}

		if( $event_type ){
			$params["event_type"] = $event_type;
		}

		if( $count ){
			$params["count"] = $count;
		}

		if( $offset ){
			$params["offset"] = $offset;
		}

		if( $direction ){
			$params["direction"] = $direction;
		}

		if( $origination_account_id ){
			$params["origination_account_id"] = $origination_account_id;
		}

		return $this->sendRequest(
			"post",
			"bank_transfer/event/list",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Sync bank transfer events.
	 *
	 * @param string $after_id
	 * @param integer|null $count
	 * @return object
	 */
	public function syncEvents(string $after_id, ?int $count = null): object
	{
		$params = [
			"after_id" => $after_id
		];

		if( $count ){
			$params["count"] = $count;
		}

		return $this->sendRequest(
			"post",
			"bank_transfer/event/sync",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Migrate an account.
	 *
	 * @param string $account_number
	 * @param string $routing_number
	 * @param string $account_type
	 * @return object
	 */
	public function migrateAccount(
		string $account_number,
		string $routing_number,
		string $account_type): object
	{
		$params = [
			"account_number" => $account_number,
			"routing_number" => $routing_number,
			"account_type" => $account_type
		];

		return $this->sendRequest(
			"post",
			"bank_transfer/migrate_account",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Get the origination account balance.
	 *
	 * @param string|null $origination_account_id
	 * @return object
	 */
	public function getOriginationAccountBalance(string $origination_account_id = null): object
	{
		$params = [];

		if( $origination_account_id ){
			$params["origination_account_id"] = $origination_account_id;
		}

		return $this->sendRequest(
			"post",
			"bank_transfer/balance/get",
			$this->paramsWithClientCredentials($params)
		);
	}
}
