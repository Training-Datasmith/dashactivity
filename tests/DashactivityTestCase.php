<?php

abstract class DashactivityTestCase extends PHPUnit_Framework_TestCase
{
    /** @var TestableDashactivity */
    protected $module;

    protected static $moduleLoaded = false;

    protected function ensureModuleLoaded()
    {
        if (self::$moduleLoaded) {
            return;
        }
        $root = dirname(__DIR__);
        require_once $root . '/dashactivity.php';
        require_once $root . '/upgrade/upgrade-2.1.0.php';
        require_once $root . '/tests/support/TestableDashactivity.php';
        self::$moduleLoaded = true;
    }

    protected function setUp()
    {
        $this->ensureModuleLoaded();
        Configuration::reset();
        Tools::reset();
        Module::reset();
        Context::reset();
        AdminStatsController::reset();
        Db::resetInstances();
        TestDb::setForceGetRowFalse(false);
        TestDb::setThrowOnQuery(false);

        if (!isset($GLOBALS['masterDb'], $GLOBALS['slaveDb'])) {
            $this->fail('Test database was not initialized in bootstrap');
        }
        $masterDb = $GLOBALS['masterDb'];
        $slaveDb = $GLOBALS['slaveDb'];
        Db::setInstances($masterDb, $slaveDb);
        $masterDb->truncateAll();

        $this->module = new TestableDashactivity();
    }

    protected function dashboardParams($from = '2026-10-01', $to = '2026-10-07')
    {
        return array(
            'date_from' => $from,
            'date_to' => $to,
        );
    }

    protected function hookData()
    {
        return $this->module->hookDashboardData($this->dashboardParams());
    }
}
