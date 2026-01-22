<?php

use app\models\TariffChangeHistory;

/** @var $history TariffChangeHistory[] */
?>

<div class="modal fade" id="history-modal-content" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">История смен тарифов</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php if (empty($history)): ?>
                    <p>История отсутствует</p>
                <?php else: ?>
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Старый тариф</th>
                            <th>Новый тариф</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($history as $item): ?>
                            <tr>
                                <td>
                                    <?= (new DateTime($item->changed_at, new DateTimeZone('UTC')))
                                        ->setTimezone(new DateTimeZone('Europe/Moscow'))
                                        ->format('d.m.Y H:i') ?>
                                </td>
                                <td><?= $item->oldTariff->name ?? '-' ?></td>
                                <td><?= $item->newTariff->name ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
