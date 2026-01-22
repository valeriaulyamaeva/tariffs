<?php

namespace app\services;

use app\models\Locality;
use app\models\Subscriber;
use app\models\TariffChangeHistory;
use DomainException;
use Throwable;
use Yii;
use yii\db\Exception;
use yii\web\NotFoundHttpException;

class SubscriberService
{
    /**
     * @throws DomainException|Exception
     */
    public function create(
        string $fullName,
        int $localityId,
        string $contractTail,
        string $phone,
        string $address,
        int $tariffId
    ): Subscriber {
        $subscriber = new Subscriber();
        $subscriber->full_name   = $fullName;
        $subscriber->locality_id = $localityId;
        $subscriber->phone       = $phone;
        $subscriber->address     = $address;
        $subscriber->tariff_id   = $tariffId;
        $subscriber->is_blocked  = false;

        $subscriber->contract_number = $this->buildContractNumber($localityId, $contractTail);

        if (!$subscriber->save()) {
            Yii::error('Ошибка создания абонента: ' . json_encode($subscriber->errors), __METHOD__);
            throw new DomainException('Не удалось создать абонента. Проверьте введённые данные.');
        }

        $this->addToHistory($subscriber->id, null, $tariffId);

        return $subscriber;
    }

    /**
     * @throws NotFoundHttpException
     * @throws DomainException
     * @throws Throwable
     */
    public function changeTariff(int $subscriberId, int $newTariffId): void
    {
        $subscriber = Subscriber::findOne($subscriberId);
        if (!$subscriber) {
            throw new NotFoundHttpException('Абонент не найден');
        }

        if ($subscriber->tariff_id === $newTariffId) {
            throw new DomainException('Новый тариф совпадает с текущим');
        }

        if ($this->hasRecentTariffChange($subscriberId)) {
            throw new DomainException('Тариф можно менять не чаще одного раза в сутки');
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $oldTariffId = $subscriber->tariff_id;
            $subscriber->tariff_id = $newTariffId;

            if (!$subscriber->save()) {
                Yii::error('Ошибка обновления тарифа: ' . json_encode($subscriber->errors), __METHOD__);
                throw new DomainException('Не удалось обновить тариф');
            }

            $this->addToHistory($subscriber->id, $oldTariffId, $newTariffId);
            $transaction->commit();
        } catch (Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    private function hasRecentTariffChange(int $subscriberId): bool
    {
        $lastChange = TariffChangeHistory::find()
            ->where(['subscriber_id' => $subscriberId])
            ->andWhere(['>=', 'changed_at', date('Y-m-d H:i:s', strtotime('-24 hours'))])
            ->orderBy(['changed_at' => SORT_DESC])
            ->one();

        return $lastChange !== null;
    }

    /**
     * @throws DomainException|Exception
     */
    private function addToHistory(int $subscriberId, ?int $oldTariffId, int $newTariffId): void
    {
        $history = new TariffChangeHistory([
            'subscriber_id' => $subscriberId,
            'old_tariff_id' => $oldTariffId,
            'new_tariff_id' => $newTariffId,
        ]);

        if (!$history->save()) {
            Yii::error('Ошибка записи истории тарифа: ' . json_encode($history->errors), __METHOD__);
            throw new DomainException('Не удалось сохранить историю изменения тарифа');
        }
    }

    /**
     * @throws DomainException
     */
    private function buildContractNumber(int $localityId, string $contractTail): string
    {
        $locality = Locality::findOne($localityId);
        if (!$locality) {
            throw new DomainException('Населённый пункт не найден');
        }

        if (!preg_match('/^\d{6}$/', $contractTail)) {
            throw new DomainException('Хвост номера договора должен содержать ровно 6 цифр');
        }

        $fullNumber = $locality->code . $contractTail;

        if (Subscriber::find()->where(['contract_number' => $fullNumber])->exists()) {
            throw new DomainException('Номер договора уже используется');
        }

        return $fullNumber;
    }

    /**
     * @throws NotFoundHttpException|DomainException|Exception
     */
    public function toggleBlock(int $subscriberId): bool
    {
        $subscriber = Subscriber::findOne($subscriberId);
        if (!$subscriber) {
            throw new NotFoundHttpException('Абонент не найден');
        }

        $subscriber->is_blocked = !$subscriber->is_blocked;
        if (!$subscriber->save()) {
            Yii::error('Ошибка изменения статуса блокировки: ' . json_encode($subscriber->errors), __METHOD__);
            throw new DomainException('Не удалось изменить статус блокировки');
        }

        return $subscriber->is_blocked;
    }
}
