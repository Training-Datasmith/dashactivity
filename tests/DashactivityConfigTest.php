<?php

class DashactivityConfigTest extends DashactivityTestCase
{
    protected function setUp()
    {
        parent::setUp();
        $this->module->install();
    }

    public function testGetConfigFieldsValuesUsesStoredConfig()
    {
        $values = $this->module->getConfigFieldsValues();
        $this->assertSame(30, $values['DASHACTIVITY_CART_ACTIVE']);
        $this->assertSame(24, $values['DASHACTIVITY_CART_ABANDONED_MIN']);
        $this->assertSame(48, $values['DASHACTIVITY_CART_ABANDONED_MAX']);
        $this->assertSame(30, $values['DASHACTIVITY_VISITOR_ONLINE']);
    }

    public function testGetConfigFieldsValuesPrefersRequest()
    {
        Tools::setRequest(array(
            'DASHACTIVITY_CART_ACTIVE' => 60,
            'DASHACTIVITY_CART_ABANDONED_MIN' => 12,
            'DASHACTIVITY_CART_ABANDONED_MAX' => 36,
            'DASHACTIVITY_VISITOR_ONLINE' => 45,
        ));
        $values = $this->module->getConfigFieldsValues();
        $this->assertSame(60, $values['DASHACTIVITY_CART_ACTIVE']);
        $this->assertSame(12, $values['DASHACTIVITY_CART_ABANDONED_MIN']);
        $this->assertSame(36, $values['DASHACTIVITY_CART_ABANDONED_MAX']);
        $this->assertSame(45, $values['DASHACTIVITY_VISITOR_ONLINE']);
    }

    public function testSaveDashConfigPersistsIntegersAndReportsNoError()
    {
        $this->assertFalse($this->module->saveDashConfig(array(
            'DASHACTIVITY_CART_ACTIVE' => '15',
            'DASHACTIVITY_CART_ABANDONED_MIN' => '12',
            'DASHACTIVITY_CART_ABANDONED_MAX' => '36',
            'DASHACTIVITY_VISITOR_ONLINE' => '60',
        )));
        $this->assertSame(15, Configuration::get('DASHACTIVITY_CART_ACTIVE'));
        $this->assertSame(12, Configuration::get('DASHACTIVITY_CART_ABANDONED_MIN'));
        $this->assertSame(36, Configuration::get('DASHACTIVITY_CART_ABANDONED_MAX'));
        $this->assertSame(60, Configuration::get('DASHACTIVITY_VISITOR_ONLINE'));
    }

    public function testSaveDashConfigDeniedDoesNotWrite()
    {
        Module::setPermissionConfigure(false);
        $this->assertTrue($this->module->saveDashConfig(array(
            'DASHACTIVITY_CART_ACTIVE' => 120,
            'DASHACTIVITY_CART_ABANDONED_MIN' => 1,
            'DASHACTIVITY_CART_ABANDONED_MAX' => 2,
            'DASHACTIVITY_VISITOR_ONLINE' => 15,
        )));
        $this->assertSame(30, Configuration::get('DASHACTIVITY_CART_ACTIVE'));
    }

    public function testRenderConfigFormShape()
    {
        $json = $this->module->renderConfigForm();
        $forms = json_decode($json, true);
        $inputs = $forms[0]['form']['input'];
        $this->assertSame('DASHACTIVITY_CART_ACTIVE', $inputs[0]['name']);
        $this->assertSame('select', $inputs[0]['type']);
        $this->assertSame('DASHACTIVITY_VISITOR_ONLINE', $inputs[1]['name']);
        $this->assertSame('DASHACTIVITY_CART_ABANDONED_MIN', $inputs[2]['name']);
        $this->assertSame('hrs', $inputs[2]['suffix']);
        $this->assertContains('default: 24 hrs', $inputs[2]['hint']);
        $this->assertSame('DASHACTIVITY_CART_ABANDONED_MAX', $inputs[3]['name']);
        $this->assertContains('default: 48 hrs', $inputs[3]['hint']);
        $this->assertSame('Save', $forms[0]['form']['submit']['title']);
    }
}
