<?php

namespace unit\models;

use app\models\Subscriber;
use Codeception\Test\Unit;

class SubscriberTest extends Unit
{
    protected Subscriber $model;

    protected function _before(): void
    {
        $this->model = new Subscriber();
    }

    public function testRequiredAttributes()
    {
        $this->model->validate();
        $this->assertTrue($this->model->hasErrors('full_name'));
        $this->assertTrue($this->model->hasErrors('contract_number'));
        $this->assertTrue($this->model->hasErrors('phone'));
        $this->assertTrue($this->model->hasErrors('address'));
        $this->assertTrue($this->model->hasErrors('locality_id'));
        $this->assertTrue($this->model->hasErrors('tariff_id'));
    }

    public function testContractNumberValidation()
    {
        $this->model->contract_number = '1234567';
        $this->assertFalse($this->model->validate(['contract_number']));
        $this->assertArrayHasKey('contract_number', $this->model->getErrors());

        $this->model->contract_number = '123abc45';
        $this->assertFalse($this->model->validate(['contract_number']));

        $this->model->contract_number = '12345678';
        $this->assertTrue($this->model->validate(['contract_number']));
    }

    public function testPhoneValidation()
    {
        $this->model->phone = '+375291234567';
        $this->assertTrue($this->model->validate(['phone']));

        $this->model->phone = '+37529123456';
        $this->assertFalse($this->model->validate(['phone']));

        $this->model->phone = '80291234567';
        $this->assertFalse($this->model->validate(['phone']));

        $this->model->phone = '+375 (29) 123-45-67';
        $this->assertFalse($this->model->validate(['phone']));
    }

    public function testIsBlockedDefaultValue()
    {
        $model = new Subscriber();
        $this->assertFalse($model->is_blocked);
        $this->assertFalse($model->isBlocked());

        $model->is_blocked = true;
        $this->assertTrue($model->isBlocked());
    }

    public function testTrimOnFullNameAndAddress()
    {
        $this->model->full_name = '  Иван Иванов   ';
        $this->model->address = '  ул. Ленина 5  ';
        $this->model->validate(['full_name', 'address']);

        $this->assertEquals('Иван Иванов', $this->model->full_name);
        $this->assertEquals('ул. Ленина 5', $this->model->address);
    }
}