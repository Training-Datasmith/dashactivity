<?php

class DashactivityOnlineVisitorTest extends DashactivityTestCase
{
    protected function setUp()
    {
        parent::setUp();
        $this->module->install();
        Configuration::set('PS_DASHBOARD_SIMULATION', 0);
    }

    private function db()
    {
        return $GLOBALS['masterDb'];
    }

    public function testOnlineVisitorWindowAndGuests()
    {
        $db = $this->db();
        $db->execSql("INSERT INTO ps_guest (id_guest, id_customer) VALUES (1, NULL), (2, 0), (3, 5), (4, NULL)");
        $db->execSql("INSERT INTO ps_connections (id_guest, date_add, id_shop) VALUES
            (1, DATE_SUB(NOW(), INTERVAL 5 MINUTE), 1),
            (2, DATE_SUB(NOW(), INTERVAL 5 MINUTE), 1),
            (3, DATE_SUB(NOW(), INTERVAL 5 MINUTE), 1),
            (4, DATE_SUB(NOW(), INTERVAL 2 HOUR), 1)");
        $data = $this->hookData();
        $this->assertSame(2, $data['data_value']['online_visitor']);
    }

    public function testOnlineVisitorPageviewMode()
    {
        Configuration::set('PS_STATSDATA_CUSTOMER_PAGESVIEWS', 1);
        $db = $this->db();
        $db->execSql("INSERT INTO ps_page_type (id_page_type, name) VALUES (1, 'product')");
        $db->execSql("INSERT INTO ps_page (id_page, id_page_type) VALUES (1, 1)");
        $db->execSql("INSERT INTO ps_guest (id_guest, id_customer) VALUES (1, NULL), (2, NULL), (3, NULL)");
        $db->execSql("INSERT INTO ps_connections (id_connections, id_guest, date_add, id_shop) VALUES
            (1, 1, DATE_SUB(NOW(), INTERVAL 5 MINUTE), 1),
            (2, 2, DATE_SUB(NOW(), INTERVAL 5 MINUTE), 1),
            (3, 3, DATE_SUB(NOW(), INTERVAL 5 MINUTE), 1)");
        $db->execSql("INSERT INTO ps_connections_page (id_connections, id_page, time_start, time_end) VALUES
            (1, 1, DATE_SUB(NOW(), INTERVAL 5 MINUTE), NULL),
            (2, 1, DATE_SUB(NOW(), INTERVAL 5 MINUTE), NOW()),
            (3, 1, DATE_SUB(NOW(), INTERVAL 2 HOUR), NULL)");
        $data = $this->hookData();
        $this->assertSame(1, $data['data_value']['online_visitor']);

        Configuration::set('PS_STATSDATA_CUSTOMER_PAGESVIEWS', 0);
        $db->truncateAll();
        $this->module->install();
        $db->execSql("INSERT INTO ps_guest (id_guest, id_customer) VALUES (1, NULL)");
        $db->execSql("INSERT INTO ps_connections (id_guest, date_add, id_shop) VALUES (1, DATE_SUB(NOW(), INTERVAL 5 MINUTE), 1)");
        $data = $this->hookData();
        $this->assertSame(1, $data['data_value']['online_visitor']);
    }

    public function testOnlineVisitorCountMatchesQualifyingRows()
    {
        $db = $this->db();
        $db->execSql("INSERT INTO ps_guest (id_guest, id_customer) VALUES (1, NULL), (2, NULL)");
        $db->execSql("INSERT INTO ps_connections (id_guest, date_add, id_shop) VALUES
            (1, DATE_SUB(NOW(), INTERVAL 5 MINUTE), 1),
            (2, DATE_SUB(NOW(), INTERVAL 10 MINUTE), 1)");
        $data = $this->hookData();
        $this->assertSame(2, $data['data_value']['online_visitor']);
    }
}
