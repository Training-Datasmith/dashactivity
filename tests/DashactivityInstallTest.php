<?php

class DashactivityInstallTest extends DashactivityTestCase
{
    public function testConstructorMetadata()
    {
        $this->assertSame('dashactivity', $this->module->name);
        $this->assertSame('administration', $this->module->tab);
        $this->assertSame('2.1.1', $this->module->version);
        $this->assertSame('PrestaShop', $this->module->author);
        $this->assertSame('1.7.7.0', $this->module->ps_versions_compliancy['min']);
        $this->assertSame('Dashboard Activity', $this->module->displayName);
    }

    public function testInstallWritesDefaultsAndHooks()
    {
        $this->assertTrue($this->module->install());
        $this->assertSame(30, Configuration::get('DASHACTIVITY_CART_ACTIVE'));
        $this->assertSame(24, Configuration::get('DASHACTIVITY_CART_ABANDONED_MIN'));
        $this->assertSame(48, Configuration::get('DASHACTIVITY_CART_ABANDONED_MAX'));
        $this->assertSame(30, Configuration::get('DASHACTIVITY_VISITOR_ONLINE'));
        $this->assertSame(
            array('dashboardZoneOne', 'dashboardData', 'actionAdminControllerSetMedia'),
            Module::$registeredHooks
        );
    }

    public function testInstallReturnsFalseWhenParentInstallFails()
    {
        Module::setParentInstallResult(false);
        $this->assertFalse($this->module->install());
        $this->assertSame(array(), Module::$registeredHooks);
    }
}
