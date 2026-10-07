<?php

class DashactivityReferrerTest extends DashactivityTestCase
{
    protected function setUp()
    {
        parent::setUp();
        $this->module->install();
        Configuration::set('PS_DASHBOARD_SIMULATION', 0);
    }

    private function seedReferrers()
    {
        $db = $GLOBALS['masterDb'];
        $rows = array();
        for ($i = 0; $i < 6; ++$i) {
            $rows[] = "(1, '2026-10-05 10:00:00', 'http://google.com/x', 1)";
        }
        for ($i = 0; $i < 4; ++$i) {
            $rows[] = "(1, '2026-10-05 11:00:00', 'http://www.example.com/x', 1)";
        }
        $rows[] = "(1, '2026-10-05 12:00:00', '', 1)";
        $rows[] = "(1, '2026-10-05 12:00:00', NULL, 1)";
        $rows[] = "(1, '2026-10-05 13:00:00', 'http://bing.com/x', 1)";
        $rows[] = "(1, '2026-10-05 14:00:00', 'http://wwwXexample.com/x', 1)";
        $db->execSql('INSERT INTO ps_connections (id_guest, date_add, http_referer, id_shop) VALUES ' . implode(',', $rows));
    }

    public function testTopReferrersAggregateTheWholeRange()
    {
        $this->seedReferrers();
        $data = $this->hookData();
        $chart = $data['data_chart']['dash_trends_chart1']['data'];
        $this->assertCount(3, $chart);
        $this->assertSame('google.com', $chart[0]['key']);
        $this->assertSame(6, $chart[0]['y']);
        $this->assertSame('example.com', $chart[1]['key']);
        $this->assertSame(4, $chart[1]['y']);
        $this->assertSame('Direct link', $chart[2]['key']);
        $this->assertSame(2, $chart[2]['y']);
    }

    public function testDirectLinkDroppedWhenEveryVisitHasAHost()
    {
        $db = $GLOBALS['masterDb'];
        $db->execSql("INSERT INTO ps_connections (id_guest, date_add, http_referer, id_shop) VALUES
            (1, '2026-10-05 10:00:00', 'http://a.com', 1),
            (1, '2026-10-05 10:00:00', 'http://a.com', 1),
            (1, '2026-10-05 10:00:00', 'http://a.com', 1),
            (1, '2026-10-05 10:00:00', 'http://a.com', 1),
            (1, '2026-10-05 10:00:00', 'http://a.com', 1),
            (1, '2026-10-05 10:00:00', 'http://b.com', 1),
            (1, '2026-10-05 10:00:00', 'http://b.com', 1),
            (1, '2026-10-05 10:00:00', 'http://b.com', 1),
            (1, '2026-10-05 10:00:00', 'http://c.com', 1)");
        $referrers = $this->module->exposeGetReferer('2026-10-01 00:00:00', '2026-10-07 23:59:59', 3);
        $this->assertArrayNotHasKey('Direct link', $referrers);
        $this->assertSame(3, count($referrers));
        $this->assertArrayHasKey('c.com', $referrers);
    }

    public function testDirectLinkShownWhenOnlyHostsBelowTopThree()
    {
        $db = $GLOBALS['masterDb'];
        $db->execSql("INSERT INTO ps_connections (id_guest, date_add, http_referer, id_shop) VALUES
            (1, '2026-10-05 10:00:00', 'http://big.com', 1),
            (1, '2026-10-05 10:00:00', 'http://big.com', 1),
            (1, '2026-10-05 10:00:00', 'http://mid.com', 1),
            (1, '2026-10-05 10:00:00', '', 1)");
        $referrers = $this->module->exposeGetReferer('2026-10-01 00:00:00', '2026-10-07 23:59:59', 3);
        $this->assertArrayHasKey('Direct link', $referrers);
        $this->assertSame(1, $referrers['Direct link']);
    }

    public function testNonUrlReferrerCountsAsDirect()
    {
        $db = $GLOBALS['masterDb'];
        $db->execSql("INSERT INTO ps_connections (id_guest, date_add, http_referer, id_shop) VALUES (1, '2026-10-05 10:00:00', 'not a url', 1)");
        $referrers = $this->module->exposeGetReferer('2026-10-01 00:00:00', '2026-10-07 23:59:59', 3);
        $this->assertSame(1, $referrers['Direct link']);
    }
}
