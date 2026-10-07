<?php

class DashactivityLiveKpiTest extends DashactivityTestCase
{
    protected function setUp()
    {
        parent::setUp();
        $this->module->install();
        Configuration::set('PS_DASHBOARD_SIMULATION', 0);
        AdminStatsController::setPendingMessages(7);
    }

    private function pdo()
    {
        return $GLOBALS['masterDb'];
    }

    public function testDatePaddingIncludesEndOfDayOnly()
    {
        $pdo = $this->pdo();
        $pdo->truncateAll();
        $pdo->execSql("INSERT INTO ps_guest (id_guest, id_customer) VALUES (1, NULL), (2, NULL), (3, NULL)");
        $pdo->execSql("INSERT INTO ps_connections (id_guest, date_add, id_shop) VALUES
            (1, '2026-10-07 23:59:59', 1),
            (2, '2026-10-08 00:00:00', 1)");
        $data = $this->module->hookDashboardData($this->dashboardParams('2026-10-07', '2026-10-07'));
        $this->assertSame(1, $data['data_value']['visits']);

        $dataFull = $this->module->hookDashboardData(array(
            'date_from' => '2026-10-07 12:00:00',
            'date_to' => '2026-10-07 18:00:00',
        ));
        $this->assertSame(0, $dataFull['data_value']['visits']);
    }

    public function testVisitsAndUniqueVisitors()
    {
        $pdo = $this->pdo();
        $pdo->execSql("INSERT INTO ps_guest (id_guest, id_customer) VALUES (1, NULL), (2, NULL), (3, NULL), (4, NULL)");
        $pdo->execSql("INSERT INTO ps_connections (id_guest, date_add, id_shop) VALUES
            (1, '2026-10-03 10:00:00', 1),
            (1, '2026-10-04 10:00:00', 1),
            (2, '2026-10-05 10:00:00', 1),
            (3, '2026-10-06 10:00:00', 1),
            (4, '2026-09-20 10:00:00', 1),
            (1, '2026-10-03 10:00:00', 2)");
        $data = $this->hookData();
        $this->assertSame(4, $data['data_value']['visits']);
        $this->assertSame(3, $data['data_value']['unique_visitors']);
    }

    public function testVisitsStayZeroWhenGetRowFails()
    {
        TestDb::setForceGetRowFalse(true);
        $data = $this->hookData();
        $this->assertSame(0, $data['data_value']['visits']);
        $this->assertSame(0, $data['data_value']['unique_visitors']);
    }

    public function testPendingOrdersArePaidUnshippedRegardlessOfDate()
    {
        $pdo = $this->pdo();
        $pdo->execSql("INSERT INTO ps_order_state (id_order_state, paid, shipped) VALUES (1, 1, 0), (2, 1, 1), (3, 0, 0)");
        $pdo->execSql("INSERT INTO ps_cart (id_cart, date_upd, id_shop) VALUES (10, NOW(), 1), (11, NOW(), 1), (12, NOW(), 1)");
        $pdo->execSql("INSERT INTO ps_orders (id_order, id_cart, current_state, id_shop) VALUES (1, 10, 1, 1), (2, 11, 2, 1), (3, 12, 3, 1)");
        $data = $this->hookData();
        $this->assertSame(1, $data['data_value']['pending_orders']);
    }

    public function testAbandonedCartUsesHours()
    {
        $pdo = $this->pdo();
        $pdo->execSql("INSERT INTO ps_cart (id_cart, date_upd, id_shop) VALUES
            (2, DATE_SUB(NOW(), INTERVAL 30 MINUTE), 1),
            (3, DATE_SUB(NOW(), INTERVAL 10 HOUR), 1),
            (4, DATE_SUB(NOW(), INTERVAL 60 HOUR), 1)");
        $this->assertSame(0, $this->hookData()['data_value']['abandoned_cart']);

        $pdo->execSql("INSERT INTO ps_cart (id_cart, date_upd, id_shop) VALUES
            (1, DATE_SUB(NOW(), INTERVAL 30 HOUR), 1)");
        $this->assertSame(1, $this->hookData()['data_value']['abandoned_cart']);

        $pdo->execSql("INSERT INTO ps_orders (id_order, id_cart, current_state, id_shop) VALUES (1, 1, 1, 1)");
        $this->assertSame(0, $this->hookData()['data_value']['abandoned_cart']);
    }

    public function testActiveCartUsesMinutes()
    {
        $pdo = $this->pdo();
        $pdo->execSql("INSERT INTO ps_cart (id_cart, date_upd, id_shop) VALUES
            (1, DATE_SUB(NOW(), INTERVAL 5 MINUTE), 1),
            (2, DATE_SUB(NOW(), INTERVAL 90 MINUTE), 1)");
        $data = $this->hookData();
        $this->assertSame(1, $data['data_value']['active_shopping_cart']);
    }

    public function testReturnsCustomersAndSubscribers()
    {
        $pdo = $this->pdo();
        $pdo->execSql("INSERT INTO ps_cart (id_cart, date_upd, id_shop) VALUES (1, NOW(), 1), (2, NOW(), 1)");
        $pdo->execSql("INSERT INTO ps_orders (id_order, id_cart, current_state, id_shop) VALUES (1, 1, 1, 1), (2, 2, 1, 1)");
        $pdo->execSql("INSERT INTO ps_order_return (id_order, date_add) VALUES (1, '2026-10-05 10:00:00'), (2, '2026-09-01 10:00:00')");
        $pdo->execSql("INSERT INTO ps_customer (date_add, newsletter, newsletter_date_add, id_shop) VALUES
            ('2026-10-05 10:00:00', 1, '2026-10-05 11:00:00', 1),
            ('2026-09-01 10:00:00', 1, '2026-09-02 10:00:00', 1),
            ('2026-10-06 10:00:00', 0, NULL, 1)");
        $data = $this->hookData();
        $this->assertSame(1, $data['data_value']['return_exchanges']);
        $this->assertSame(2, $data['data_value']['new_customers']);
        $this->assertSame(1, $data['data_value']['new_registrations']);
        $this->assertSame(2, $data['data_value']['total_suscribers']);
    }

    public function testNewMessagesPassesThroughAdminStats()
    {
        $data = $this->hookData();
        $this->assertSame(7, $data['data_value']['new_messages']);
    }

    public function testProductReviewsSkippedWhenModuleAbsent()
    {
        $data = $this->hookData();
        $this->assertSame(0, $data['data_value']['product_reviews']);
    }

    public function testOutOfStockCountsProductsOnce()
    {
        $pdo = $this->pdo();
        $pdo->execSql("INSERT INTO ps_product (id_product, active) VALUES (1, 1), (2, 1), (3, 0), (4, 1)");
        $pdo->execSql("INSERT INTO ps_product_shop (id_product, id_shop, active) VALUES (1, 1, 1), (2, 1, 1), (3, 1, 1), (4, 1, 1)");
        $pdo->execSql("INSERT INTO ps_stock_available (id_product, id_product_attribute, id_shop, quantity) VALUES
            (1, 0, 1, 0),
            (2, 0, 1, 5),
            (3, 0, 1, 0),
            (4, 0, 1, 0)");
        $pdo->execSql("INSERT INTO ps_product_attribute (id_product_attribute, id_product) VALUES (10, 4), (11, 4)");
        $pdo->execSql("INSERT INTO ps_stock_available (id_product, id_product_attribute, id_shop, quantity) VALUES
            (4, 10, 1, 0),
            (4, 11, 1, 3)");
        $data = $this->hookData();
        $this->assertSame(1, $data['data_value']['products_out_of_stock']);
    }

    public function testLivePayloadHasEmptyTrends()
    {
        $data = $this->hookData();
        $this->assertSame(array(), $data['data_trends']);
        $this->assertFalse(isset($data['data_trends']['orders_trends']));
    }
}
