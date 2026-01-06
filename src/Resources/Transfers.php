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
        $resolver->setAllowedTypes('currency_code', 'string');

        $resolver->setAllowedTypes('ledger_id', ['null', 'string']);
        $resolver->setAllowedTypes('ach_class', ['null', 'string']);
        $resolver->setAllowedTypes('wire_details', ['null', WireDetails::class]);
        $resolver->setAllowedTypes('device', ['null', Device::class]);
        $resolver->setAllowedTypes('idempotency_key', ['null', 'string']);
        $resolver->setAllowedTypes('user_present', ['null', 'bool']);
        $resolver->setAllowedTypes('originator_client_id', ['null', 'string']);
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

        $optionsKeys = $resolver->getDefinedOptions();
        $this->deleteArrayValue($optionsKeys, 'currency_code');

        $this->buildParamsFromOptions($params, $options, $optionsKeys);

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

        $optionsKeys = $resolver->getDefinedOptions();
        $this->buildParamsFromOptions($params, $options, $optionsKeys);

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

        $optionsKeys = $resolver->getDefinedOptions();
        $this->buildParamsFromOptions($params, $options, $optionsKeys);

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
        $resolver->setAllowedTypes('transfer_id', ['null', 'string']);
        $resolver->setAllowedTypes('authorization_id', ['null', 'string']);
        $options = $resolver->resolve($options);

		$params = [];

        $optionsKeys = $resolver->getDefinedOptions();
        $this->buildParamsFromOptions($params, $options, $optionsKeys);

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

        $params = [];

        $optionsKeys = $resolver->getDefinedOptions();
        $this->buildParamsFromOptions($params, $options, $optionsKeys);

		return $this->sendRequest(
			"post",
			"transfer/list",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Get list of transfer events.
	 *
	 * @param array $options
	 * @return object
     */
	public function listEvents(array $options = []): object
    {
        $resolver = new OptionsResolver();
        $resolver->setDefaults([
            'start_date' => null,
            'end_date' => null,
            'transfer_id' => null,
            'account_id' => null,
            'transfer_type' => null,
            'event_types' => null,
            'sweep_id' => null,
            'count' => 25,
            'offset' => 0,
            'originator_client_id' => null,
            'funding_account_id' => null,
        ]);
        $resolver->setAllowedTypes('start_date', ['null', \DateTimeInterface::class]);
        $resolver->setAllowedTypes('end_date', ['null', \DateTimeInterface::class]);
        $resolver->setAllowedTypes('transfer_id', ['null', 'string']);
        $resolver->setAllowedTypes('account_id', ['null', 'string']);
        $resolver->setAllowedTypes('transfer_type', ['null', 'string']);
        $resolver->setAllowedTypes('event_types', ['null', 'string[]']);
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
            'transfer_id',
            'account_id',
            'transfer_type',
            'event_types',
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
			"transfer/event/list",
			$this->paramsWithClientCredentials($params)
		);
	}

	/**
	 * Sync transfer events.
	 *
	 * @param string $after_id
	 * @param integer $count
	 * @return object
	 */
	public function syncEvents(string $after_id, int $count = 100): object
	{
		$params = [
			'after_id' => $after_id,
            'count' => $count,
        ];

		return $this->sendRequest(
			"post",
			"transfer/event/sync",
			$this->paramsWithClientCredentials($params)
		);
	}


	/**
	 * Fetches a sweep corresponding to the given sweep_id.
	 *
	 * @param string $after_id
	 * @param integer $count
	 * @return object
	 */
	public function sweepGet(string $sweep_id): object
	{
		$params = [
			'sweep_id' => $sweep_id,
        ];

		return $this->sendRequest(
			"post",
			"transfer/sweep/get",
			$this->paramsWithClientCredentials($params)
		);
	}


	/**
	 * Fetch sweeps matching the given filters.
	 *
	 * @param array $options
	 * @return object
     */
	public function sweepList(array $options = []): object
    {
        $resolver = new OptionsResolver();
        $resolver->setDefaults([
            'start_date' => null,
            'end_date' => null,
            'count' => 25,
            'offset' => 0,
            'amount' => null,
            'status' => null,
            'originator_client_id' => null,
            'funding_account_id' => null,
            'transfer_id' => null,
            'trigger' => null,
        ]);
        $resolver->setAllowedTypes('start_date', ['null', \DateTimeInterface::class]);
        $resolver->setAllowedTypes('end_date', ['null', \DateTimeInterface::class]);
        $resolver->setAllowedTypes('count', 'int');
        $resolver->setAllowedTypes('offset', 'int');
        $resolver->setAllowedTypes('amount', ['null', 'string']);
        $resolver->setAllowedTypes('status', ['null', 'string']);
        $resolver->setAllowedTypes('originator_client_id', ['null', 'string']);
        $resolver->setAllowedTypes('funding_account_id', ['null', 'string']);
        $resolver->setAllowedTypes('transfer_id', ['null', 'string']);
        $resolver->setAllowedTypes('trigger', ['null', 'string']);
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
            'amount',
            'status',
            'originator_client_id',
            'funding_account_id',
            'transfer_id',
            'trigger',
        ];

        foreach ($optionsKeys as $key) {
            $params[$key] = $options[$key];
        }

		return $this->sendRequest(
			"post",
			"transfer/sweep/list",
			$this->paramsWithClientCredentials($params)
		);
	}

    private function buildParamsFromOptions(array &$params, array $options, array $optionsKeys): void
    {
        foreach ($optionsKeys as $key) {
            if ($options[$key]) {
                if (is_object($options[$key]) && method_exists($options[$key], 'toArray')) {
                    $params[$key] = $options[$key]->toArray();
                } elseif ($options[$key] instanceof \DateTimeInterface) {
                    $params[$key] = $options[$key]->setTimezone(new \DateTimeZone('UTC'))->format(DATE_RFC3339);
                } else {
                    $params[$key] = $options[$key];
                }
            }
        }
    }

    private function deleteArrayValue(array &$array, $value): void
    {
        $index = array_search($value, $array);
        unset($array[$index]);
    }
}
