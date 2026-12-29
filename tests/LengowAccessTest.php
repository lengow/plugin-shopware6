<?php declare(strict_types=1);

namespace Lengow\Connector\tests;

use Lengow\Connector\Service\LengowAccess;
use Lengow\Connector\Service\LengowConfiguration;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class LengowAccessTest extends TestCase
{
    public function testIpBypassIsDisabledWhenIpAuthorisationIsOff(): void
    {
        $access = $this->createProbe(false, true, false);

        self::assertFalse($access->checkWebserviceAccess('invalid-token'));
    }

    public function testTokenIsStillAcceptedWhenIpAuthorisationIsOff(): void
    {
        $access = $this->createProbe(false, false, true);

        self::assertTrue($access->checkWebserviceAccess('valid-token'));
    }

    public function testIpAccessStillWorksWhenIpAuthorisationIsOn(): void
    {
        $access = $this->createProbe(true, true, false);

        self::assertTrue($access->checkWebserviceAccess('invalid-token'));
    }

    public function testTokenIsAcceptedWhenIpAuthorisationIsOnAndIpIsNotAllowed(): void
    {
        $access = $this->createProbe(true, false, true);

        self::assertTrue($access->checkWebserviceAccess('valid-token'));
    }

    public function testMissingTokenIsRejectedWithoutTypeErrorWhenIpAuthorisationIsOff(): void
    {
        $access = $this->createProbe(false, false, false);

        self::assertFalse($access->checkWebserviceAccess(null));
        self::assertFalse($access->checkWebserviceAccess(''));
    }

    public function testHardcodedIpsAreNotReturnedWhenIpAuthorisationIsOff(): void
    {
        $access = $this->createProbe(false, false, false);

        self::assertSame([], $access->getAuthorizedIps());
    }

    private function createProbe(bool $ipEnabled, bool $ipAllowed, bool $tokenValid): LengowAccess
    {
        $probe = new class extends LengowAccess {
            public bool $ipAllowed = false;
            public bool $tokenValid = false;

            public function __construct()
            {
            }

            public function checkIp(string $ip): bool
            {
                return $this->ipAllowed;
            }

            public function checkToken(string $token, ?string $salesChannelId = null): bool
            {
                return $this->tokenValid;
            }
        };

        $reflection = new ReflectionClass($probe);
        $parent = $reflection->getParentClass();
        self::assertNotFalse($parent);

        $configuration = new class ($ipEnabled) {
            public function __construct(private bool $ipEnabled)
            {
            }

            public function get(string $key): mixed
            {
                if ($key === LengowConfiguration::AUTHORIZED_IP_ENABLED) {
                    return $this->ipEnabled;
                }

                if ($key === LengowConfiguration::AUTHORIZED_IPS) {
                    return [];
                }

                return null;
            }
        };

        $requestStack = new class {
            public function getCurrentRequest(): object
            {
                return new class {
                    public function getClientIp(): string
                    {
                        return '10.0.4.150';
                    }
                };
            }
        };

        foreach (['lengowConfiguration' => $configuration, 'requestStack' => $requestStack] as $propertyName => $value) {
            $property = $parent->getProperty($propertyName);
            $property->setAccessible(true);
            $property->setValue($probe, $value);
        }

        $probe->ipAllowed = $ipAllowed;
        $probe->tokenValid = $tokenValid;

        return $probe;
    }
}
