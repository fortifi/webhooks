<?php
namespace Fortifi\Webhooks\Payloads\Customer;

class CustomerAnonymizedWHP extends CustomerWHP
{
  public $externalReference;
  public $accountType;
  public $accountStatus;
}
