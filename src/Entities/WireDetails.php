<?php

namespace TomorrowIdeas\Plaid\Entities;

class WireDetails
{
	/**
     * Additional information from the wire originator to the beneficiary
     * (max 140 chars).
	 *
	 * @var string
	 */
	protected $message_to_beneficiary;

	/**
     * The fee amount deducted from the original transfer during a wire
     * return, if applicable.
	 *
	 * @var string
	 */
	protected $wire_return_fee;

	public function __construct(
		string $message_to_beneficiary,
		string $wire_return_fee
	)
	{
		$this->message_to_beneficiary = $message_to_beneficiary;
		$this->wire_return_fee = $wire_return_fee;
	}

	public function toArray(): array
	{
		return [
			"message_to_beneficiary" => $this->message_to_beneficiary,
			"wire_return_fee" => $this->wire_return_fee
		];
	}
}
