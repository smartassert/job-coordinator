<?php

declare(strict_types=1);

namespace App\Tests\Functional\Services;

use App\Enum\RemoteEventType;
use App\Services\NotifyUrlFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class NotifyUrlFactoryTest extends WebTestCase
{
    private NotifyUrlFactory $factory;

    protected function setUp(): void
    {
        parent::setUp();

        $factory = self::getContainer()->get(NotifyUrlFactory::class);
        \assert($factory instanceof NotifyUrlFactory);
        $this->factory = $factory;
    }

    #[DataProvider('urlIsNonEmptyStringDataProvider')]
    public function testGeneratedUrl(RemoteEventType $remoteEventType): void
    {
        $selfUrl = self::getContainer()->getParameter('self_url');
        self::assertIsString($selfUrl);
        self::assertNotEmpty($selfUrl);

        $url = $this->factory->create($remoteEventType);
        self::assertStringStartsWith($selfUrl, $url);

        self::assertSame($selfUrl . '/notify/' . $remoteEventType->value, $url);
    }

    /**
     * @return array<mixed>
     */
    public static function urlIsNonEmptyStringDataProvider(): array
    {
        $dataSets = [];

        foreach (RemoteEventType::cases() as $remoteEventType) {
            $dataSets[$remoteEventType->value] = [
                'remoteEventType' => $remoteEventType,
            ];
        }

        return $dataSets;
    }
}
