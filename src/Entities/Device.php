<?php

namespace TomorrowIdeas\Plaid\Entities;

class Device
{
	/**
     * The IP address of the device being used to initiate the authorization.
	 *
	 * @var string
	 */
	protected $ip_address;

	/**
     * The user agent of the device being used to initiate the authorization.
	 *
	 * @var string
	 */
	protected $user_agent;

	public function __construct(
		string $ip_address,
		string $user_agent
	)
	{
		$this->ip_address = $ip_address;
		$this->user_agent = $user_agent;
	}

	public function toArray(): array
	{
		return [
			"ip_address" => $this->ip_address,
			"user_agent" => $this->user_agent
		];
	}
}
