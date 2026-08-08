<?php

namespace App\Exceptions;

/**
 * Thrown when a third-party HTTP API (Overpass, OSRM, payment gateway, ...)
 * fails or returns an unexpected response. Kept distinct from a generic
 * \Exception so callers can catch it specifically and decide on a fallback,
 * instead of masking unrelated bugs.
 */
class ExternalServiceException extends \Exception
{
}
