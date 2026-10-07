<?php

class Configuration
{
    private static $values = array();

    public static function reset()
    {
        self::$values = array();
    }

    public static function set($key, $value)
    {
        self::$values[$key] = $value;
    }

    public static function get($key)
    {
        return array_key_exists($key, self::$values) ? self::$values[$key] : false;
    }

    public static function updateValue($key, $value)
    {
        self::$values[$key] = $value;

        return true;
    }
}

class Tools
{
    private static $request = array();

    public static function reset()
    {
        self::$request = array();
    }

    public static function setRequest(array $request)
    {
        self::$request = $request;
    }

    public static function getValue($key, $default = false)
    {
        return array_key_exists($key, self::$request) ? self::$request[$key] : $default;
    }

    public static function strlen($string)
    {
        return strlen($string);
    }
}

class Shop
{
    const SHARE_ORDER = 1;

    public static function addSqlRestriction($share = false, $alias = null)
    {
        $prefix = '';
        if ($alias) {
            $prefix = '`' . $alias . '`.';
        }

        return ' AND ' . $prefix . 'id_shop = 1';
    }

    public static function addSqlAssociation($entity, $alias)
    {
        if ($entity === 'product') {
            return ' INNER JOIN `' . _DB_PREFIX_ . 'product_shop` product_shop ON (product_shop.id_product = ' . $alias . '.id_product AND product_shop.id_shop = 1)';
        }

        return '';
    }
}

class Product
{
    public static function sqlStock($productAlias, $productAttributeAlias)
    {
        return ' LEFT JOIN `' . _DB_PREFIX_ . 'stock_available` stock ON (stock.id_product = ' . $productAlias . '.id_product'
            . ' AND IFNULL(' . $productAttributeAlias . '.id_product_attribute, 0) = stock.id_product_attribute'
            . ' AND stock.id_shop = 1)';
    }
}

class Module
{
    public $name;
    public $context;
    public $_path = '/modules/dashactivity/';
    public $table = 'module';
    public $identifier = 'id_module';

    private static $installed = array();
    private static $permissionConfigure = true;
    private static $parentInstallResult = true;
    private static $registerHookResults = array();
    private static $unregisterHookResults = array();
    public static $registeredHooks = array();
    public static $unregisteredHooks = array();

    public static function reset()
    {
        self::$installed = array();
        self::$permissionConfigure = true;
        self::$parentInstallResult = true;
        self::$registerHookResults = array();
        self::$unregisterHookResults = array();
        self::$registeredHooks = array();
        self::$unregisteredHooks = array();
    }

    public static function setUnregisterHookResult($hook, $result)
    {
        self::$unregisterHookResults[$hook] = $result;
    }

    public static function setInstalled($name, $installed)
    {
        self::$installed[$name] = $installed;
    }

    public static function setPermissionConfigure($allowed)
    {
        self::$permissionConfigure = $allowed;
    }

    public static function setParentInstallResult($result)
    {
        self::$parentInstallResult = $result;
    }

    public static function setRegisterHookResult($hook, $result)
    {
        self::$registerHookResults[$hook] = $result;
    }

    public function __construct()
    {
        $this->context = Context::getContext();
    }

    public function trans($string)
    {
        return $string;
    }

    public function install()
    {
        return self::$parentInstallResult;
    }

    public function registerHook($hook)
    {
        if (isset(self::$registerHookResults[$hook]) && !self::$registerHookResults[$hook]) {
            return false;
        }
        self::$registeredHooks[] = $hook;

        return true;
    }

    public function unregisterHook($hook)
    {
        if (isset(self::$unregisterHookResults[$hook]) && !self::$unregisterHookResults[$hook]) {
            return false;
        }
        self::$unregisteredHooks[] = $hook;

        return true;
    }

    public static function isInstalled($name)
    {
        return !empty(self::$installed[$name]);
    }

    public function getPermission($variable)
    {
        return self::$permissionConfigure;
    }

    public function display($file, $template)
    {
        $path = dirname(dirname(__DIR__)) . '/views/templates/hook/' . $template;

        return file_get_contents($path);
    }
}

class Context
{
    /** @var Context */
    private static $instance;

    public $controller;
    public $smarty;
    public $language;
    public $link;

    public static function getContext()
    {
        if (!self::$instance) {
            self::$instance = new self();
            self::$instance->smarty = new SmartyStub();
            self::$instance->language = new LanguageStub();
            self::$instance->link = new LinkStub();
            self::$instance->controller = new AdminDashboardController();
        }

        return self::$instance;
    }

    public static function reset()
    {
        self::$instance = null;
    }

    public static function setController($controller)
    {
        self::getContext()->controller = $controller;
    }
}

class SmartyStub
{
    public $assigned = array();

    public function assign($key, $value = null)
    {
        if (is_array($key)) {
            $this->assigned = array_merge($this->assigned, $key);
        } else {
            $this->assigned[$key] = $value;
        }
    }

    public function reset()
    {
        $this->assigned = array();
    }
}

class LanguageStub
{
    public $id = 1;
    public $date_format_lite = 'Y-m-d';
}

class LinkStub
{
    public function getAdminLink($controller)
    {
        return 'index.php?controller=' . $controller;
    }
}

class AdminDashboardController
{
    public $js = array();

    public function addJs($path)
    {
        if (is_array($path)) {
            foreach ($path as $item) {
                $this->js[] = $item;
            }
        } else {
            $this->js[] = $path;
        }
    }

    public function getLanguages()
    {
        return array(array('id_lang' => 1, 'name' => 'English'));
    }

    public function reset()
    {
        $this->js = array();
    }
}

class AdminOrdersController
{
    public $js = array();

    public function addJs($path)
    {
        $this->js[] = $path;
    }
}

class HelperForm
{
    public $tpl_vars = array();
    public $submit_action;

    public function generateForm($forms)
    {
        return json_encode($forms);
    }
}

class Language
{
    public $id;

    public function __construct($id)
    {
        $this->id = (int) $id;
    }
}

class AdminStatsController
{
    private static $pendingMessages = 0;

    public static function setPendingMessages($count)
    {
        self::$pendingMessages = (int) $count;
    }

    public static function getPendingMessages()
    {
        return self::$pendingMessages;
    }

    public static function reset()
    {
        self::$pendingMessages = 0;
    }
}

class TestDb extends Db
{
    /** @var PDO */
    private $pdo;

    /** @var array|false */
    private $lastResult = false;

    private static $forceGetRowFalse = false;

    private static $throwOnQuery = false;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public static function setForceGetRowFalse($value)
    {
        self::$forceGetRowFalse = (bool) $value;
    }

    public static function setThrowOnQuery($value)
    {
        self::$throwOnQuery = (bool) $value;
    }

    private function guard()
    {
        if (self::$throwOnQuery) {
            throw new RuntimeException('Database must not be queried in simulation mode');
        }
    }

    public function execSql($sql)
    {
        $this->guard();

        return $this->pdo->exec($sql);
    }

    public function executeS($sql, $array = true, $use_cache = true)
    {
        $this->guard();
        $stmt = $this->pdo->query($sql);
        $this->lastResult = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : false;

        return $this->lastResult;
    }

    public function getRow($sql, $use_cache = true)
    {
        $this->guard();
        if (self::$forceGetRowFalse) {
            return false;
        }
        $sql = rtrim($sql, " \t\n\r\0\x0B;") . ' LIMIT 1';
        $stmt = $this->pdo->query($sql);
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;

        return $row ? $row : false;
    }

    public function getValue($sql, $use_cache = true)
    {
        $this->guard();
        $row = $this->getRow($sql, $use_cache);
        if ($row === false) {
            return false;
        }

        return array_shift($row);
    }

    public function NumRows()
    {
        if (is_array($this->lastResult)) {
            return count($this->lastResult);
        }

        return 0;
    }

    public function truncateAll()
    {
        $tables = array(
            'ps_connections_page',
            'ps_connections',
            'ps_guest',
            'ps_page',
            'ps_page_type',
            'ps_cart',
            'ps_orders',
            'ps_order_state',
            'ps_order_return',
            'ps_customer',
            'ps_product_attribute',
            'ps_stock_available',
            'ps_product_shop',
            'ps_product',
            'ps_product_comment',
        );
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($tables as $table) {
            $this->pdo->exec('TRUNCATE TABLE `' . $table . '`');
        }
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        $this->lastResult = false;
    }
}

abstract class Db
{
    /** @var array */
    public static $instance = array();

    public static function getInstance($master = true)
    {
        $key = $master ? 'master' : 'slave';
        if (!isset(self::$instance[$key])) {
            throw new RuntimeException('Db instance not initialized for ' . $key);
        }

        return self::$instance[$key];
    }

    public static function setInstances(TestDb $master, TestDb $slave = null)
    {
        self::$instance = array(
            'master' => $master,
            'slave' => $slave ? $slave : $master,
        );
    }

    public static function resetInstances()
    {
        self::$instance = array();
    }
}

function pSQL($string)
{
    return str_replace(array('\\', "'"), array('\\\\', "\\'"), $string);
}
