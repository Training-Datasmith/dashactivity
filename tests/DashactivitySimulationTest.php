<?php

class DashactivitySimulationTest extends DashactivityTestCase
{
    protected function setUp()
    {
        parent::setUp();
        Configuration::set('PS_DASHBOARD_SIMULATION', 1);
        TestDb::setThrowOnQuery(true);
    }

    public function testSimulationDoesNotQueryTheDatabase()
    {
        $data = $this->hookData();
        $expectedKeys = array(
            'pending_orders', 'return_exchanges', 'abandoned_cart', 'products_out_of_stock',
            'new_messages', 'product_reviews', 'new_customers', 'online_visitor',
            'active_shopping_cart', 'new_registrations', 'total_suscribers', 'visits', 'unique_visitors',
        );
        $this->assertSame($expectedKeys, array_keys($data['data_value']));
        $this->assertArrayHasKey('orders_trends', $data['data_trends']);
        $this->assertArrayHasKey('dash_traffic_source', $data['data_list_small']);
        $this->assertArrayHasKey('dash_trends_chart1', $data['data_chart']);
        $this->assertSame('pie_chart_trends', $data['data_chart']['dash_trends_chart1']['chart_type']);
    }

    public function testSimulationPayloadShapeAndRanges()
    {
        $data = $this->module->hookDashboardData(array(
            'date_from' => '2026-10-01 00:00:00',
            'date_to' => '2026-10-07 23:59:59',
        ));
        $days = (strtotime('2026-10-07 23:59:59') - strtotime('2026-10-01 00:00:00')) / 3600 / 24;
        $this->assertGreaterThanOrEqual(6.9, $days);
        $this->assertLessThanOrEqual(7.1, $days);
        $values = $data['data_value'];
        $expectedKeys = array(
            'pending_orders', 'return_exchanges', 'abandoned_cart', 'products_out_of_stock',
            'new_messages', 'product_reviews', 'new_customers', 'online_visitor',
            'active_shopping_cart', 'new_registrations', 'total_suscribers', 'visits', 'unique_visitors',
        );
        $this->assertSame($expectedKeys, array_keys($values));
        $this->assertGreaterThanOrEqual(10, $values['online_visitor']);
        $this->assertLessThanOrEqual(50, $values['online_visitor']);
        $this->assertSame(round($values['online_visitor'] / 10), $values['active_shopping_cart']);
        $this->assertGreaterThanOrEqual((int) round(200 * $days), $values['visits']);
        $this->assertLessThanOrEqual((int) round(2000 * $days), $values['visits']);
        $this->assertEquals((int) round($values['visits'] * 0.6), $values['unique_visitors']);
    }

    public function testSimulationDemoTrendAndTraffic()
    {
        $data = $this->module->hookDashboardData($this->dashboardParams());
        $this->assertSame('down', $data['data_trends']['orders_trends']['way']);
        $this->assertSame(0.42, $data['data_trends']['orders_trends']['value']);
        $chart = $data['data_chart']['dash_trends_chart1'];
        $listValues = array_values($data['data_list_small']['dash_traffic_source']);
        $this->assertSame('pie_chart_trends', $chart['chart_type']);
        $this->assertSame('prestashop.com', $chart['data'][0]['key']);
        $this->assertSame($listValues[0], $chart['data'][0]['y']);
        $this->assertSame('#1F77B4', $chart['data'][0]['color']);
    }
}
