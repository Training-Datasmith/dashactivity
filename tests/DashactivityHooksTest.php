<?php

class DashactivityHooksTest extends DashactivityTestCase
{
    public function testMediaHookAddsScriptsOnlyOnDashboard()
    {
        $dashboard = new AdminDashboardController();
        Context::setController($dashboard);
        $this->module->hookActionAdminControllerSetMedia();
        $this->assertContains('/modules/dashactivity/views/js/dashactivity.js', $dashboard->js);
        $this->assertContains('/js/date.js', $dashboard->js);

        $orders = new AdminOrdersController();
        Context::setController($orders);
        $this->module->hookActionAdminControllerSetMedia();
        $this->assertSame(array(), $orders->js);
    }

    public function testZoneOneAssignsConfigFormAndStockFlag()
    {
        $this->module->install();
        Configuration::set('PS_STOCK_MANAGEMENT', 1);
        $html = $this->module->hookDashboardZoneOne(array());
        $smarty = Context::getContext()->smarty;
        $this->assertSame(30, $smarty->assigned['DASHACTIVITY_CART_ACTIVE']);
        $this->assertNotEmpty($smarty->assigned['dashactivity_config_form']);
        $this->assertSame('(from %s to %s)', $smarty->assigned['date_subtitle']);
        $this->assertTrue($smarty->assigned['stock_management']);
        $this->assertContains('id="dashactivity"', $html);

        Configuration::set('PS_STOCK_MANAGEMENT', 0);
        Context::getContext()->smarty->reset();
        $this->module->hookDashboardZoneOne(array());
        $this->assertFalse(Context::getContext()->smarty->assigned['stock_management']);
    }
}
