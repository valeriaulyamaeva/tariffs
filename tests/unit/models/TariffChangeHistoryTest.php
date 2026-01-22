<?php

namespace unit\models;

use app\models\TariffChangeHistory;
use Codeception\Test\Unit;

class TariffChangeHistoryTest extends Unit
{
    public function testRequiredFields()
    {
        $history = new TariffChangeHistory();
        $history->validate();

        $this->assertTrue($history->hasErrors('subscriber_id'));
        $this->assertTrue($history->hasErrors('new_tariff_id'));
    }

    public function testOldAndNewTariffCannotBeTheSame()
    {
        $history = new TariffChangeHistory([
            'subscriber_id' => 1,
            'old_tariff_id' => 5,
            'new_tariff_id' => 5,
        ]);

        $this->assertFalse($history->validate());
        $this->assertArrayHasKey('old_tariff_id', $history->getErrors());
    }

    public function testInitialTariffAssignmentAllowed()
    {
        $history = new TariffChangeHistory([
            'subscriber_id' => 1,
            'old_tariff_id' => null,
            'new_tariff_id' => 3,
        ]);

        $this->assertTrue($history->validate());
        $this->assertTrue($history->isInitialAssignment());
    }

    public function testOldTariffCanBeNull()
    {
        $history = new TariffChangeHistory([
            'subscriber_id' => 1,
            'old_tariff_id' => null,
            'new_tariff_id' => 7,
        ]);

        $this->assertTrue($history->validate());
    }
}