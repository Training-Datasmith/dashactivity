<?php

class TemplateContractTest extends DashactivityTestCase
{
    public function testDataValueKeysHaveTemplateSlots()
    {
        $keys = array(
            'pending_orders', 'return_exchanges', 'abandoned_cart', 'products_out_of_stock',
            'new_messages', 'product_reviews', 'new_customers', 'online_visitor',
            'active_shopping_cart', 'new_registrations', 'total_suscribers', 'visits', 'unique_visitors',
        );
        $tpl = file_get_contents(dirname(__DIR__) . '/views/templates/hook/dashboard_zone_one.tpl');
        foreach ($keys as $key) {
            $this->assertContains('id="' . $key . '"', $tpl);
        }
    }
}
