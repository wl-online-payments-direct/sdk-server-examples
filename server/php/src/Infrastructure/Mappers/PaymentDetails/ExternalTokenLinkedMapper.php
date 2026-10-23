<?php

namespace OnlinePayments\ExampleApp\Infrastructure\Mappers\PaymentDetails;

use OnlinePayments\ExampleApp\Application\Domain\Payments\PaymentDetails\ExternalTokenLinked as ExternalTokenLinkedDto;
use OnlinePayments\Sdk\Domain\ExternalTokenLinked as ExternalTokenLinkedSdk;

final class ExternalTokenLinkedMapper
{
    public static function mapFromSdkResponse(?ExternalTokenLinkedSdk $response): ?ExternalTokenLinkedDto
    {
        if ($response === null) {
            return null;
        }

        $dto = new ExternalTokenLinkedDto();
        $dto->computedToken = $response->ComputedToken ?? null;
        $dto->generatedToken = $response->GeneratedToken ?? null;
        $dto->gtsComputedToken = $response->GTSComputedToken ?? null;

        return $dto;
    }
}
