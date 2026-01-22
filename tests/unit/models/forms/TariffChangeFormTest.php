<?php

namespace unit\models\forms;

use app\models\forms\TariffChangeForm;
use Codeception\Test\Unit;

class TariffChangeFormTest extends Unit
{
    public function testRequiredFields()
    {
        $form = new TariffChangeForm();
        $this->assertFalse($form->validate());

        $this->assertTrue($form->hasErrors('subscriber_id'));
        $this->assertTrue($form->hasErrors('new_tariff_id'));
    }

    public function testIntegerValidation()
    {
        $form = new TariffChangeForm([
            'subscriber_id' => 'abc',
            'new_tariff_id' => '3.7',
        ]);

        $form = new TariffChangeForm();
        $form->setAttributes([
            'subscriber_id' => 'abc',
            'new_tariff_id' => '3.7',
        ], false);

        $this->assertFalse($form->validate());
        $this->assertTrue($form->hasErrors('subscriber_id'));
        $this->assertTrue($form->hasErrors('new_tariff_id'));
    }

    public function testValidData()
    {
        $form = new TariffChangeForm([
            'subscriber_id' => 42,
            'new_tariff_id' => 5,
        ]);

        $this->assertTrue($form->validate(), 'Форма должна валидироваться с целыми числами');
    }
}