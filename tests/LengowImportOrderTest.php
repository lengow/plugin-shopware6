<?php declare(strict_types=1);

namespace Lengow\Connector\tests;

use Lengow\Connector\Components\LengowMarketplace;
use Lengow\Connector\Exception\LengowException;
use Lengow\Connector\Service\LengowConfiguration;
use Lengow\Connector\Service\LengowImportOrder;
use Lengow\Connector\Service\LengowLog;
use Lengow\Connector\Service\LengowOrder;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use Shopware\Core\Checkout\Cart\Cart;
use Shopware\Core\Checkout\Cart\Price\Struct\CartPrice;
use Shopware\Core\System\SalesChannel\SalesChannelContext;

class LengowImportOrderTest extends TestCase
{
    public function testUnmappedCartLineKeepsItsShopwarePrice(): void
    {
        $lengowLog = $this->createMock(LengowLog::class);
        $lengowLog->expects(self::once())
            ->method('encodeMessage')
            ->with('log.import.unmapped_cart_line', [
                'product_id' => 'auxiliary-product',
                'line_item_type' => 'custom',
            ])
            ->willReturn('unmapped cart line');
        $lengowLog->expects(self::once())
            ->method('write')
            ->with(LengowLog::CODE_IMPORT, 'unmapped cart line', false, 'marketplace-sku');

        $order = $this->createImportOrder($lengowLog);
        $price = new \stdClass();
        $orderData = [
            'lineItems' => [[
                'productId' => 'auxiliary-product',
                'type' => 'custom',
                'price' => $price,
            ]],
        ];

        $result = $this->invokeChangeProductPrice($order, $orderData, []);

        self::assertSame($price, $result['lineItems'][0]['price']);
    }

    public function testCartLineWithoutProductIdUsesActionableLogContext(): void
    {
        $lengowLog = $this->createMock(LengowLog::class);
        $lengowLog->expects(self::once())
            ->method('encodeMessage')
            ->with('log.import.unmapped_cart_line', [
                'product_id' => 'unknown',
                'line_item_type' => 'custom',
            ])
            ->willReturn('unmapped cart line');
        $lengowLog->expects(self::once())
            ->method('write')
            ->with(LengowLog::CODE_IMPORT, 'unmapped cart line', false, 'marketplace-sku');

        $order = $this->createImportOrder($lengowLog);
        $price = new \stdClass();
        $orderData = [
            'lineItems' => [[
                'type' => 'custom',
                'price' => $price,
            ]],
        ];

        $result = $this->invokeChangeProductPrice($order, $orderData, []);

        self::assertSame($price, $result['lineItems'][0]['price']);
    }

    public function testMappedCartLineWithInvalidMarketplacePriceStillFails(): void
    {
        $lengowLog = $this->createMock(LengowLog::class);
        $lengowLog->expects(self::once())
            ->method('encodeMessage')
            ->with('lengow_log.exception.price_unit_not_valid', [
                'product_id' => 'marketplace-product',
            ])
            ->willReturn('invalid marketplace price');

        $order = $this->createImportOrder($lengowLog);

        $this->expectException(LengowException::class);
        $this->expectExceptionMessage('invalid marketplace price');

        $this->invokeChangeProductPrice(
            $order,
            [
                'lineItems' => [[
                    'productId' => 'marketplace-product',
                    'price' => null,
                ]],
            ],
            [
                'marketplace-product' => [
                    'quantity' => 1,
                ],
            ]
        );
    }

    public function testB2bOrderWithMarketplaceTaxKeepsVat(): void
    {
        $order = $this->createVatOrder(true, ['is_business' => true], [$this->createLine('10.62')]);

        self::assertFalse($this->isSetTaxFree($order));
    }

    public function testB2bOrderSumsTaxOfSeveralLines(): void
    {
        $order = $this->createVatOrder(
            true,
            ['is_business' => true],
            [$this->createLine('0.00'), $this->createLine('3.50'), $this->createLine(null)]
        );

        self::assertFalse($this->isSetTaxFree($order));
    }

    public function testB2bOrderWithNumericTaxKeepsVat(): void
    {
        $order = $this->createVatOrder(true, ['is_business' => true], [$this->createLine(10.62)]);

        self::assertFalse($this->isSetTaxFree($order));
    }

    public function testB2bOrderKeepingVatIsLogged(): void
    {
        $lengowLog = $this->createMock(LengowLog::class);
        $lengowLog->expects(self::once())
            ->method('encodeMessage')
            ->with('log.import.b2b_order_keeps_vat', ['tax' => 10.62])
            ->willReturn('b2b order keeps vat');
        $lengowLog->expects(self::once())
            ->method('write')
            ->with(LengowLog::CODE_IMPORT, 'b2b order keeps vat', false, 'marketplace-sku');
        $order = $this->createVatOrder(true, ['is_business' => true], [$this->createLine('10.62')], $lengowLog);

        self::assertFalse($this->isSetTaxFree($order));
    }

    public function testB2bOrderWithTaxSummingToZeroIsTaxFree(): void
    {
        $order = $this->createVatOrder(
            true,
            ['is_business' => true],
            [$this->createLine('0.10'), $this->createLine('0.20'), $this->createLine('-0.30')]
        );

        self::assertTrue($this->isSetTaxFree($order));
    }

    public function testB2bOrderWithZeroTaxIsTaxFree(): void
    {
        $order = $this->createVatOrder(true, ['is_business' => true], [$this->createLine('0.00')]);

        self::assertTrue($this->isSetTaxFree($order));
    }

    public function testB2bOrderWithoutTaxDataKeepsOptionBehavior(): void
    {
        $order = $this->createVatOrder(true, ['is_business' => true], [$this->createLine(null)]);

        self::assertTrue($this->isSetTaxFree($order));
    }

    public function testB2bOrderIgnoresTaxOfCanceledLines(): void
    {
        $order = $this->createVatOrder(
            true,
            ['is_business' => true],
            [$this->createLine('0.00'), $this->createLine('5.00', 'Canceled')]
        );

        self::assertTrue($this->isSetTaxFree($order));
    }

    public function testB2bOrderWithOptionOffKeepsVat(): void
    {
        $order = $this->createVatOrder(false, ['is_business' => true], [$this->createLine('0.00')]);

        self::assertFalse($this->isSetTaxFree($order));
    }

    public function testB2cOrderKeepsVat(): void
    {
        $order = $this->createVatOrder(true, [], [$this->createLine('0.00')]);

        self::assertFalse($this->isSetTaxFree($order));
    }

    private function createImportOrder(LengowLog $lengowLog): LengowImportOrder
    {
        $reflection = new ReflectionClass(LengowImportOrder::class);
        /** @var LengowImportOrder $order */
        $order = $reflection->newInstanceWithoutConstructor();

        $this->setProperty($reflection, $order, 'lengowLog', $lengowLog);
        $this->setProperty($reflection, $order, 'logOutput', false);
        $this->setProperty($reflection, $order, 'marketplaceSku', 'marketplace-sku');

        return $order;
    }

    private function invokeChangeProductPrice(LengowImportOrder $order, array $orderData, array $products): array
    {
        $method = new ReflectionMethod(LengowImportOrder::class, 'changeProductPrice');
        $method->setAccessible(true);

        /** @var SalesChannelContext $salesChannelContext */
        $salesChannelContext = (new ReflectionClass(SalesChannelContext::class))->newInstanceWithoutConstructor();

        return $method->invoke($order, $orderData, $products, $salesChannelContext);
    }

    private function createVatOrder(
        bool $optionEnabled,
        array $orderTypes,
        array $cartLines,
        ?LengowLog $lengowLog = null
    ): LengowImportOrder {
        $reflection = new ReflectionClass(LengowImportOrder::class);
        $order = $this->createImportOrder($lengowLog ?? $this->createMock(LengowLog::class));
        $configuration = $this->createMock(LengowConfiguration::class);
        $configuration->method('get')
            ->with(LengowConfiguration::B2B_WITHOUT_TAX_ENABLED)
            ->willReturn($optionEnabled);
        $marketplace = $this->createMock(LengowMarketplace::class);
        $marketplace->method('getStateLengow')->willReturnCallback(
            static fn (string $state): string => $state === 'Canceled'
                ? LengowOrder::STATE_CANCELED
                : LengowOrder::STATE_SHIPPED
        );

        $this->setProperty($reflection, $order, 'lengowConfiguration', $configuration);
        $this->setProperty($reflection, $order, 'lengowMarketplace', $marketplace);
        $this->setProperty($reflection, $order, 'orderTypes', $orderTypes);
        $this->setProperty($reflection, $order, 'orderData', (object) ['processing_fee' => 0, 'shipping' => 0]);
        $this->setProperty($reflection, $order, 'packageData', (object) ['cart' => $cartLines]);
        $this->setProperty($reflection, $order, 'firstPackage', true);

        $method = new ReflectionMethod(LengowImportOrder::class, 'loadOrderAmount');
        $method->setAccessible(true);
        $method->invoke($order);

        return $order;
    }

    private function createLine(string|float|null $tax, string $status = 'Shipped'): object
    {
        return (object) ['marketplace_status' => $status, 'quantity' => 1, 'amount' => 50.0, 'tax' => $tax];
    }

    private function isSetTaxFree(LengowImportOrder $order): bool
    {
        $taxFree = false;
        $cart = $this->createMock(Cart::class);
        $cart->method('setPrice')->willReturnCallback(
            static function (CartPrice $price) use (&$taxFree): void {
                $taxFree = $price->getTaxStatus() === CartPrice::TAX_STATE_FREE;
            }
        );
        $method = new ReflectionMethod(LengowImportOrder::class, 'setOrderVatMode');
        $method->setAccessible(true);
        $method->invoke($order, $cart);

        return $taxFree;
    }

    private function setProperty(ReflectionClass $reflection, LengowImportOrder $order, string $name, mixed $value): void
    {
        $property = $reflection->getProperty($name);
        $property->setAccessible(true);
        $property->setValue($order, $value);
    }
}
