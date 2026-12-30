<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContactReason\Test\Unit\Model;

use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\ContactReason\Model\Reasons;
use Infrangible\Core\Helper\Stores;
use PHPUnit\Framework\TestCase;

/**
 * Tests how the reasons are read from the configuration.
 */
class ReasonsTest extends TestCase
{
    private const SETTING = '{"_1":{"label":" Returns ","recipients":"a@example.com, b@example.com,","template":"7"},' .
        '"_2":{"label":"Other","recipients":""},"_3":{"label":""},"_4":"broken"}';

    /**
     * Checks the values of the reasons and that rows without a name are left out.
     *
     * @return void
     */
    public function testList(): void
    {
        $list = $this->getReasons(self::SETTING)->getList();

        $this->assertCount(2, $list);
        $this->assertSame('_1', $list[ 0 ]->id);
        $this->assertSame('Returns', $list[ 0 ]->label);
        $this->assertSame(['a@example.com', 'b@example.com'], $list[ 0 ]->getRecipients());
        $this->assertSame('7', $list[ 0 ]->templateId);
        $this->assertSame([], $list[ 1 ]->getRecipients());
        $this->assertSame(Reasons::DEFAULT_TEMPLATE, $list[ 1 ]->templateId);
    }

    /**
     * Checks that only existing reasons are found.
     *
     * @return void
     */
    public function testFind(): void
    {
        $reasons = $this->getReasons(self::SETTING);

        $this->assertSame('Other', $reasons->find('_2')?->label);
        $this->assertNull($reasons->find('_3'));
        $this->assertNull($reasons->find('_9'));
    }

    /**
     * Checks that a reason is never required if there are none.
     *
     * @return void
     */
    public function testRequired(): void
    {
        $this->assertTrue($this->getReasons(self::SETTING)->isRequired());
        $this->assertFalse($this->getReasons(self::SETTING, false)->isRequired());
        $this->assertFalse($this->getReasons(null)->isRequired());
        $this->assertFalse($this->getReasons('[]')->isRequired());
    }

    /**
     * Creates the object with the given settings.
     *
     * @param string|null $setting
     * @param bool $isRequired
     *
     * @return Reasons
     */
    private function getReasons(?string $setting, bool $isRequired = true): Reasons
    {
        $stores = $this->createStub(Stores::class);
        $stores->method('getStoreConfig')->willReturn($setting);
        $stores->method('getStoreConfigFlag')->willReturn($isRequired);

        return new Reasons($stores, new Variables(), new Json());
    }
}
