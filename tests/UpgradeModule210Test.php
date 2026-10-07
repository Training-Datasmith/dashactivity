<?php

class UpgradeModule210Test extends DashactivityTestCase
{
    public function testUpgradeUnregistersObsoleteHooks()
    {
        $this->assertTrue(upgrade_module_2_1_0($this->module));
        $this->assertSame(
            array(
                'actionObjectOrderAddAfter',
                'actionObjectCustomerAddAfter',
                'actionObjectCustomerMessageAddAfter',
                'actionObjectCustomerThreadAddAfter',
                'actionObjectOrderReturnAddAfter',
            ),
            Module::$unregisteredHooks
        );
    }

    public function testUpgradeStopsOnFirstFailure()
    {
        Module::setUnregisterHookResult('actionObjectOrderAddAfter', false);
        $this->assertFalse(upgrade_module_2_1_0($this->module));
        $this->assertSame(array(), Module::$unregisteredHooks);
    }
}
